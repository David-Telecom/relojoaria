<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
session_start();

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$spa = spa_load_data();
$general = $spa['config_geral'];
$flow = $spa['textos_fluxo'];
$sectors = $spa['setores'];

function chat_add(string $kind, string $text, array $extra = []): void
{
    $_SESSION['historico'][] = array_merge(['kind' => $kind, 'text' => $text], $extra);
}

function chat_menu_text(array $spa): string
{
    $general = $spa['config_geral'];
    $flow = $spa['textos_fluxo'];
    $lines = [spa_text($flow['msg_boas_vindas'], ['nome_spa' => $general['nome_spa']])];
    $number = 1;
    foreach ($spa['setores'] as $sector) {
        $lines[] = $number . ' - ' . $sector['nome'];
        $number++;
    }
    $lines[] = '7 - ' . $flow['opcao_endereco'];
    $lines[] = '8 - ' . $flow['opcao_recepcao'];
    $lines[] = '';
    $lines[] = $flow['msg_digite_opcao'];

    return implode("\n", $lines);
}

function chat_procedures_text(array $sector, array $flow): string
{
    $lines = [
        spa_text($flow['msg_escolha_procedimento'], [
            'setor' => $sector['nome'],
            'atendente' => $sector['atendente'],
        ]),
    ];
    $number = 1;
    foreach ($sector['procedimentos'] as $procedure) {
        $lines[] = "{$number} - {$procedure['nome']} | {$procedure['duracao']} | {$procedure['valor']}";
        $number++;
    }
    $lines[] = $number . ' - ' . $flow['msg_especialista_direto'];
    $lines[] = $flow['msg_comandos'];

    return implode("\n", $lines);
}

function chat_details_prompt(array $flow): string
{
    $lines = [$flow['msg_apos_detalhes']];
    foreach ($flow['opcoes_atendimento'] as $number => $label) {
        $lines[] = $number . ' - ' . $label;
    }
    $lines[] = $flow['msg_comandos'];

    return implode("\n", $lines);
}

function chat_prompt(string $stage, array $spa): string
{
    $general = $spa['config_geral'];
    $flow = $spa['textos_fluxo'];
    $data = $_SESSION['dados'] ?? [];
    $sector = $spa['setores'][(string) ($data['setor'] ?? '')] ?? [];

    return match ($stage) {
        'menu' => chat_menu_text($spa),
        'procedimentos' => $sector !== []
            ? chat_procedures_text($sector, $flow)
            : chat_menu_text($spa),
        'detalhes_procedimento' => chat_details_prompt($flow),
        'informacoes' => spa_text($flow['msg_endereco'], [
            'endereco' => $general['endereco'],
            'horario_funcionamento' => $general['horario_funcionamento'],
            'formas_pagamento' => implode("\n", $general['formas_pagamento']),
        ]),
        'nome' => spa_text($flow['msg_pede_nome'], [
            'setor' => $sector['nome'] ?? '',
            'atendente' => $sector['atendente'] ?? '',
        ]),
        'duvida' => $flow['msg_pede_duvida'],
        'preferencia' => $flow['msg_pede_preferencia'],
        'final' => $flow['msg_finalizado'],
        default => chat_menu_text($spa),
    };
}

function chat_transition(string $nextStage, array $snapshot, int $historyCount): void
{
    $_SESSION['pilha_etapas'][] = [
        'etapa' => $snapshot['etapa'],
        'dados' => $snapshot['dados'],
        'history_count' => $historyCount,
    ];
    $_SESSION['etapa'] = $nextStage;
}

function chat_reset(array $spa, bool $includeRestartMessage = false): void
{
    $_SESSION['historico'] = [];
    $_SESSION['pilha_etapas'] = [];
    $_SESSION['dados'] = [];
    $_SESSION['etapa'] = 'menu';
    if ($includeRestartMessage) {
        chat_add('cliente', '#');
    }
    chat_add('bot', chat_menu_text($spa));
}

function chat_add_final(array $spa, bool $reception = false): void
{
    $general = $spa['config_geral'];
    $flow = $spa['textos_fluxo'];
    $data = $_SESSION['dados'];
    $protocol = '#SPA-' . strtoupper(bin2hex(random_bytes(2)));

    if ($reception) {
        $message = spa_text($flow['msg_final_recepcao'], [
            'protocolo' => $protocol,
            'telefone' => $general['tel_central_exibicao'],
            'nome_spa' => $general['nome_spa'],
        ]);
        $_SESSION['historico'][] = [
            'kind' => 'final',
            'text' => $message,
            'protocol' => $protocol,
            'reception' => true,
            'whats' => $general['tel_central'],
            'tel' => $general['tel_central'],
            'atendente' => 'Recepção Central',
            'message' => "Olá! Gostaria de falar com a Recepção Central do {$general['nome_spa']}. Protocolo: {$protocol}.",
        ];
        $_SESSION['dados']['protocolo'] = $protocol;
        $_SESSION['dados']['reception'] = true;
        $_SESSION['etapa'] = 'final';
        return;
    }

    $sector = $spa['setores'][(string) ($data['setor'] ?? '')] ?? null;
    if ($sector === null) {
        $_SESSION['historico'] = [];
        $_SESSION['pilha_etapas'] = [];
        $_SESSION['dados'] = [];
        $_SESSION['etapa'] = 'menu';
        chat_add('bot', $flow['msg_catalogo_atualizado']);
        chat_add('bot', chat_menu_text($spa));
        return;
    }

    $procedureName = (string) ($data['procedimento_nome'] ?? 'Orientação personalizada com especialista');
    $duration = (string) ($data['duracao'] ?? 'A combinar');
    $value = (string) ($data['valor'] ?? 'A consultar');
    if (isset($data['procedimento_id'])) {
        $procedure = $sector['procedimentos'][(string) $data['procedimento_id']] ?? null;
        if ($procedure !== null) {
            $procedureName = $procedure['nome'];
            $duration = $procedure['duracao'];
            $value = $procedure['valor'];
        }
    }

    $name = (string) ($data['nome'] ?? '');
    $preference = (string) ($data['preferencia'] ?? '');
    $summary = [
        "Cliente: {$name}",
        "Setor: {$sector['nome']}",
        "Procedimento: {$procedureName}",
        "Duração: {$duration}",
        "Valor: {$value}",
        "Dia/turno: {$preference}",
        "Especialista: {$sector['atendente']}",
    ];
    if (!empty($data['duvida'])) {
        $summary[] = 'Dúvida: ' . $data['duvida'];
    }
    $success = spa_text($flow['msg_final_sucesso'], [
        'nome' => $name,
        'setor' => $sector['nome'],
        'atendente' => $sector['atendente'],
        'procedimento' => $procedureName,
        'valor' => $value,
        'dia_turno' => $preference,
        'protocolo' => $protocol,
    ]);

    $_SESSION['historico'][] = [
        'kind' => 'final',
        'text' => $success . "\n\n" . implode("\n", $summary),
        'protocol' => $protocol,
        'reception' => false,
        'whats' => $sector['whats'],
        'tel' => $sector['tel'],
        'atendente' => $sector['atendente'],
        'message' => "Olá, {$sector['atendente']}! Segue meu resumo de atendimento:\n"
            . implode("\n", $summary)
            . "\nProtocolo: {$protocol}",
    ];
    $_SESSION['dados']['protocolo'] = $protocol;
    $_SESSION['etapa'] = 'final';
}

if (!isset($_SESSION['historico'], $_SESSION['etapa'], $_SESSION['dados'], $_SESSION['pilha_etapas'])) {
    $_SESSION['historico'] = [];
    $_SESSION['pilha_etapas'] = [];
    $_SESSION['dados'] = [];
    $_SESSION['etapa'] = 'menu';
    chat_add('bot', chat_menu_text($spa));
}

if (isset($_GET['reiniciar']) && $_GET['reiniciar'] === '1') {
    chat_reset($spa);
    header('Location: index.php#ultima-mensagem');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals((string) $_SESSION['csrf_token'], $token)) {
        http_response_code(400);
        exit('Solicitação inválida. Atualize a página e tente novamente.');
    }

    $action = (string) ($_POST['acao'] ?? 'enviar');
    if ($action === 'reiniciar') {
        chat_reset($spa);
    } elseif ($action === 'enviar') {
        $message = trim((string) ($_POST['mensagem'] ?? ''));
        if ($message !== '') {
            if ($message === '#') {
                chat_reset($spa, true);
            } elseif ($message === '0') {
                $previous = array_pop($_SESSION['pilha_etapas']);
                if (is_array($previous)) {
                    $_SESSION['historico'] = array_slice(
                        $_SESSION['historico'],
                        0,
                        max(0, (int) $previous['history_count'])
                    );
                    $_SESSION['etapa'] = (string) $previous['etapa'];
                    $_SESSION['dados'] = $previous['dados'];
                }
                chat_add('cliente', '0');
                chat_add('bot', chat_prompt((string) $_SESSION['etapa'], $spa));
            } else {
                $historyCount = count($_SESSION['historico']);
                $snapshot = [
                    'etapa' => (string) $_SESSION['etapa'],
                    'dados' => $_SESSION['dados'],
                ];
                chat_add('cliente', $message);
                $stage = $snapshot['etapa'];

                if ($stage === 'menu') {
                    $sectorIds = array_keys($sectors);
                    $selection = ctype_digit($message) ? (int) $message : 0;
                    if ($selection === 7) {
                        chat_transition('informacoes', $snapshot, $historyCount);
                        chat_add('bot', chat_prompt('informacoes', $spa));
                    } elseif ($selection === 8) {
                        chat_transition('final', $snapshot, $historyCount);
                        chat_add_final($spa, true);
                    } elseif ($selection >= 1 && isset($sectorIds[$selection - 1])) {
                        $_SESSION['dados'] = ['setor' => (string) $sectorIds[$selection - 1]];
                        chat_transition('procedimentos', $snapshot, $historyCount);
                        chat_add('bot', chat_prompt('procedimentos', $spa));
                    } else {
                        chat_add('bot', $flow['msg_erro_opcao'] . "\n" . chat_menu_text($spa));
                    }
                } elseif ($stage === 'procedimentos') {
                    $sectorId = (string) ($_SESSION['dados']['setor'] ?? '');
                    $sector = $sectors[$sectorId] ?? null;
                    if ($sector === null) {
                        chat_reset($spa);
                    } else {
                        $procedureIds = array_keys($sector['procedimentos']);
                        $selection = ctype_digit($message) ? (int) $message : 0;
                        $specialistOption = count($procedureIds) + 1;
                        if ($selection === $specialistOption) {
                            $_SESSION['dados']['modo'] = 'especialista';
                            $_SESSION['dados']['procedimento_nome'] = 'Orientação personalizada com especialista';
                            $_SESSION['dados']['duracao'] = 'A combinar';
                            $_SESSION['dados']['valor'] = 'A consultar';
                            chat_transition('nome', $snapshot, $historyCount);
                            chat_add('bot', chat_prompt('nome', $spa));
                        } elseif ($selection >= 1 && isset($procedureIds[$selection - 1])) {
                            $procedureId = (string) $procedureIds[$selection - 1];
                            $_SESSION['dados']['procedimento_id'] = $procedureId;
                            chat_transition('detalhes_procedimento', $snapshot, $historyCount);
                            chat_add('procedimento', '', [
                                'procedure' => $sector['procedimentos'][$procedureId],
                            ]);
                            chat_add('bot', chat_details_prompt($flow));
                        } else {
                            chat_add('bot', $flow['msg_erro_opcao'] . "\n" . chat_procedures_text($sector, $flow));
                        }
                    }
                } elseif ($stage === 'detalhes_procedimento') {
                    $selectedAction = $flow['acoes_opcoes_atendimento'][$message] ?? '';
                    if ($selectedAction === 'agendar') {
                        $_SESSION['dados']['modo'] = 'agendamento';
                        chat_transition('nome', $snapshot, $historyCount);
                        chat_add('bot', chat_prompt('nome', $spa));
                    } elseif ($selectedAction === 'outro') {
                        unset($_SESSION['dados']['procedimento_id'], $_SESSION['dados']['procedimento_nome']);
                        chat_transition('procedimentos', $snapshot, $historyCount);
                        chat_add('bot', chat_prompt('procedimentos', $spa));
                    } elseif ($selectedAction === 'duvida') {
                        $_SESSION['dados']['modo'] = 'duvida';
                        chat_transition('duvida', $snapshot, $historyCount);
                        chat_add('bot', chat_prompt('duvida', $spa));
                    } else {
                        chat_add('bot', $flow['msg_erro_opcao'] . "\n" . chat_details_prompt($flow));
                    }
                } elseif ($stage === 'duvida') {
                    $_SESSION['dados']['duvida'] = $message;
                    chat_transition('nome', $snapshot, $historyCount);
                    chat_add('bot', chat_prompt('nome', $spa));
                } elseif ($stage === 'nome') {
                    if (count(preg_split('/\s+/', $message, -1, PREG_SPLIT_NO_EMPTY) ?: []) < 2) {
                        chat_add('bot', $flow['msg_erro_nome']);
                    } else {
                        $_SESSION['dados']['nome'] = $message;
                        chat_transition('preferencia', $snapshot, $historyCount);
                        chat_add('bot', chat_prompt('preferencia', $spa));
                    }
                } elseif ($stage === 'preferencia') {
                    $_SESSION['dados']['preferencia'] = $message;
                    chat_transition('final', $snapshot, $historyCount);
                    chat_add_final($spa);
                } elseif ($stage === 'informacoes') {
                    chat_add('bot', $flow['msg_retorno_informacoes']);
                } else {
                    chat_add('bot', spa_text($flow['msg_finalizado'], ['nome_spa' => $general['nome_spa']]));
                }
            }
        }
    }

    header('Location: index.php#ultima-mensagem');
    exit;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= spa_escape($general['nome_spa']) ?> | Atendimento</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <style>
        .chat-bg { background-color: #efeae2; }
        .spa-bg { background-color: #075e54; }
        .client-bubble { background-color: #d9fdd3; }
        .spa-text { color: #075e54; }
        .whatsapp-bg { background-color: #25d366; }
        .inputbar-bg { background-color: #f0f2f5; }
        .avatar-bg { background-color: rgba(255, 255, 255, .15); }
        .border-white-half { border-color: rgba(255, 255, 255, .5); }
        .hover-bg-white-10:hover { background-color: rgba(255, 255, 255, .1); }
        .chat-app { height: 100vh; }
        .bubble-client { max-width: 85%; }
        .bubble-bot { max-width: 90%; }
        .bubble-final { max-width: 92%; }
        @media (min-width: 640px) {
            .chat-app { height: 90vh; }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center chat-bg p-0 sm:p-5">
<main class="chat-app w-full max-w-3xl bg-white sm:rounded-xl shadow-xl overflow-hidden flex flex-col">
    <header class="spa-bg text-white px-4 py-3 flex items-center justify-between shadow">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-full avatar-bg flex items-center justify-center text-xl">💆🏻‍♀️</div>
            <div>
                <h1 class="font-semibold"><?= spa_escape($general['nome_spa']) ?></h1>
                <p class="text-xs text-green-100">online</p>
            </div>
        </div>
        <nav class="flex items-center gap-4">
            <a class="text-2xl leading-none hover:text-green-200" href="painel.php" aria-label="Painel administrativo" title="Painel">⚙</a>
            <a class="text-sm border border-white-half rounded-lg px-3 py-2 hover-bg-white-10" href="index.php?reiniciar=1#ultima-mensagem">↻ Reiniciar</a>
        </nav>
    </header>
    <section id="chat-box" class="chat-bg flex flex-col-reverse flex-1 overflow-y-auto p-4 sm:p-6" aria-label="Histórico da conversa">
        <div class="space-y-3">
            <?php foreach ($_SESSION['historico'] as $entry): ?>
                <?php if ($entry['kind'] === 'cliente'): ?>
                    <div class="flex justify-end">
                        <div class="bubble-client whitespace-pre-line rounded-lg rounded-tr-none client-bubble px-3 py-2 shadow-sm text-sm text-gray-800"><?= spa_escape((string) $entry['text']) ?></div>
                    </div>
                <?php elseif ($entry['kind'] === 'procedimento'): ?>
                    <?php $procedure = $entry['procedure']; ?>
                    <div class="flex justify-start">
                        <article class="bubble-bot rounded-lg rounded-tl-none bg-white px-4 py-3 shadow-sm text-sm text-gray-800">
                            <h2 class="mb-2 text-base font-semibold spa-text"><?= spa_escape($procedure['nome']) ?></h2>
                            <p class="mb-2 whitespace-pre-line"><?= spa_escape($procedure['descricao']) ?></p>
                            <dl class="space-y-1">
                                <div><dt class="inline font-semibold">Duração: </dt><dd class="inline"><?= spa_escape($procedure['duracao']) ?></dd></div>
                                <div><dt class="inline font-semibold">Valor: </dt><dd class="inline"><?= spa_escape($procedure['valor']) ?></dd></div>
                            </dl>
                            <p class="mt-2 whitespace-pre-line"><strong>Cuidados e preparo:</strong> <?= spa_escape($procedure['preparo']) ?></p>
                        </article>
                    </div>
                <?php elseif ($entry['kind'] === 'final'): ?>
                    <?php
                    $waDigits = spa_phone_digits((string) $entry['whats']);
                    $telDigits = spa_phone_digits((string) $entry['tel']);
                    $waUrl = 'https://wa.me/' . rawurlencode($waDigits) . '?text=' . rawurlencode((string) $entry['message']);
                    ?>
                    <div class="flex justify-start">
                        <article class="bubble-final rounded-lg rounded-tl-none bg-white px-4 py-3 shadow-sm text-sm text-gray-800">
                            <h2 class="mb-2 font-semibold spa-text"><?= $entry['reception'] ? 'Recepção Central' : 'Ficha completa do atendimento' ?></h2>
                            <p class="whitespace-pre-line"><?= spa_escape((string) $entry['text']) ?></p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <a class="rounded-md whatsapp-bg px-3 py-2 font-medium text-white hover:bg-green-600" href="<?= spa_escape($waUrl) ?>" target="_blank" rel="noopener noreferrer">💬 Enviar resumo no WhatsApp de <?= spa_escape((string) $entry['atendente']) ?></a>
                                <a class="rounded-md spa-bg px-3 py-2 font-medium text-white hover:bg-emerald-800" href="tel:+<?= spa_escape($telDigits) ?>">📞 Ligar direto para <?= $entry['reception'] ? 'a Recepção Central' : 'o Setor' ?></a>
                            </div>
                        </article>
                    </div>
                <?php else: ?>
                    <div class="flex justify-start">
                        <div class="bubble-bot whitespace-pre-line rounded-lg rounded-tl-none bg-white px-3 py-2 shadow-sm text-sm text-gray-800"><?= spa_escape((string) $entry['text']) ?></div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
            <div id="ultima-mensagem"></div>
        </div>
    </section>
    <form method="post" action="index.php#ultima-mensagem" class="inputbar-bg p-3 flex items-center gap-2">
        <input type="hidden" name="csrf_token" value="<?= spa_escape($_SESSION['csrf_token']) ?>">
        <label class="sr-only" for="mensagem">Mensagem</label>
        <input id="mensagem" name="mensagem" type="text" autocomplete="off" placeholder="Digite sua mensagem" class="min-w-0 flex-1 rounded-full border-0 px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600" autofocus>
        <button type="submit" name="acao" value="enviar" aria-label="Enviar mensagem" class="w-11 h-11 flex-shrink-0 rounded-full spa-bg text-white text-xl hover:bg-emerald-800">➤</button>
    </form>
</main>
</body>
</html>
