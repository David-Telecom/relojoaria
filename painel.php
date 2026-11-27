<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
session_start();

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$tabs = [
    'fluxo' => 'Textos do fluxo',
    'setores' => 'Setores e procedimentos',
    'geral' => 'Dados gerais',
];
$activeTab = (string) ($_GET['aba'] ?? $_POST['aba'] ?? 'fluxo');
if (!isset($tabs[$activeTab])) {
    $activeTab = 'fluxo';
}
$error = '';
$notice = (string) ($_SESSION['flash_notice'] ?? '');
unset($_SESSION['flash_notice']);
$spa = spa_load_data();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals((string) $_SESSION['csrf_token'], $token)) {
        http_response_code(400);
        exit('Solicitação inválida. Atualize a página e tente novamente.');
    }

    $action = (string) ($_POST['acao'] ?? '');
    if ($action === 'login') {
        $password = (string) ($_POST['senha'] ?? '');
        if (hash_equals((string) $spa['config_geral']['senha_admin'], $password)) {
            session_regenerate_id(true);
            $_SESSION['admin_autenticado'] = true;
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header('Location: painel.php?aba=fluxo');
            exit;
        }
        $error = 'Senha incorreta.';
    } elseif ($action === 'logout') {
        unset($_SESSION['admin_autenticado']);
        header('Location: painel.php');
        exit;
    } elseif (!empty($_SESSION['admin_autenticado']) && in_array($action, ['salvar_fluxo', 'salvar_setores', 'salvar_geral'], true)) {
        try {
            if ($action === 'salvar_fluxo') {
                $flow = $spa['textos_fluxo'];
                $textFields = [
                    'msg_boas_vindas',
                    'msg_escolha_procedimento',
                    'msg_apos_detalhes',
                    'msg_pede_nome',
                    'msg_pede_preferencia',
                    'msg_final_sucesso',
                    'msg_pede_duvida',
                    'msg_especialista_direto',
                    'opcao_endereco',
                    'opcao_recepcao',
                    'msg_digite_opcao',
                    'msg_comandos',
                    'msg_retorno_informacoes',
                    'msg_endereco',
                    'msg_final_recepcao',
                    'msg_erro_opcao',
                    'msg_erro_nome',
                    'msg_finalizado',
                    'msg_catalogo_atualizado',
                ];
                foreach ($textFields as $field) {
                    $value = trim((string) ($_POST['textos_fluxo'][$field] ?? ''));
                    if ($value === '') {
                        throw new InvalidArgumentException('Preencha todos os textos do fluxograma.');
                    }
                    $flow[$field] = $value;
                }

                $optionInputs = $_POST['opcoes_atendimento'] ?? [];
                if (!is_array($optionInputs)) {
                    throw new InvalidArgumentException('As opções do atendimento são inválidas.');
                }
                $actions = ['agendar', 'outro', 'duvida'];
                $options = [];
                foreach ($actions as $optionAction) {
                    $option = $optionInputs[$optionAction] ?? [];
                    if (!is_array($option)) {
                        throw new InvalidArgumentException('Preencha as três opções de atendimento.');
                    }
                    $number = trim((string) ($option['numero'] ?? ''));
                    $label = trim((string) ($option['texto'] ?? ''));
                    if (!preg_match('/^[1-9]$/', $number) || $label === '' || isset($options[$number])) {
                        throw new InvalidArgumentException('Use números únicos de 1 a 9 e informe o texto das três opções.');
                    }
                    $options[$number] = $label;
                }
                ksort($options, SORT_NUMERIC);
                $flow['opcoes_atendimento'] = $options;
                $optionRoutes = [];
                foreach ($actions as $optionAction) {
                    $number = (string) $optionInputs[$optionAction]['numero'];
                    $optionRoutes[$number] = $optionAction;
                }
                $flow['acoes_opcoes_atendimento'] = $optionRoutes;
                $spa['textos_fluxo'] = $flow;
            } elseif ($action === 'salvar_geral') {
                $general = $spa['config_geral'];
                $fields = [
                    'nome_spa' => 'Nome do Spa',
                    'tel_central' => 'Telefone da recepção',
                    'tel_central_exibicao' => 'Telefone de exibição',
                    'endereco' => 'Endereço',
                    'horario_funcionamento' => 'Horário de funcionamento',
                ];
                foreach ($fields as $field => $label) {
                    $value = trim((string) ($_POST['config_geral'][$field] ?? ''));
                    if ($value === '') {
                        throw new InvalidArgumentException("Preencha o campo {$label}.");
                    }
                    $general[$field] = $value;
                }
                if (spa_phone_digits($general['tel_central']) === '') {
                    throw new InvalidArgumentException('Informe um telefone válido para a recepção.');
                }
                $paymentInput = trim((string) ($_POST['formas_pagamento'] ?? ''));
                $payments = array_values(array_filter(
                    array_map('trim', preg_split('/\R/', $paymentInput) ?: []),
                    static fn(string $item): bool => $item !== ''
                ));
                if ($payments === []) {
                    throw new InvalidArgumentException('Informe pelo menos uma forma de pagamento.');
                }
                $general['formas_pagamento'] = $payments;
                $newPassword = (string) ($_POST['senha_admin'] ?? '');
                if ($newPassword !== '') {
                    $general['senha_admin'] = $newPassword;
                }
                $spa['config_geral'] = $general;
            } else {
                $sectorInputs = $_POST['setores'] ?? [];
                if (!is_array($sectorInputs)) {
                    throw new InvalidArgumentException('Os dados dos setores são inválidos.');
                }

                $sectors = [];
                foreach ($sectorInputs as $id => $sectorInput) {
                    if (!is_array($sectorInput) || ($sectorInput['ativo'] ?? '') !== '1') {
                        continue;
                    }
                    $id = (string) $id;
                    if (!ctype_digit($id) || (int) $id < 1) {
                        throw new InvalidArgumentException('O identificador de um setor é inválido.');
                    }

                    $sector = [
                        'nome' => trim((string) ($sectorInput['nome'] ?? '')),
                        'atendente' => trim((string) ($sectorInput['atendente'] ?? '')),
                        'whats' => trim((string) ($sectorInput['whats'] ?? '')),
                        'tel' => trim((string) ($sectorInput['tel'] ?? '')),
                    ];
                    if (in_array('', $sector, true)) {
                        throw new InvalidArgumentException('Preencha nome, atendente, WhatsApp e telefone em todos os setores ativos.');
                    }
                    if (spa_phone_digits($sector['whats']) === '' || spa_phone_digits($sector['tel']) === '') {
                        throw new InvalidArgumentException('Informe números válidos nos campos de WhatsApp e telefone dos setores.');
                    }

                    $procedureInputs = $sectorInput['procedimentos'] ?? [];
                    if (!is_array($procedureInputs)) {
                        throw new InvalidArgumentException('A lista de procedimentos de um setor é inválida.');
                    }
                    $procedures = [];
                    foreach ($procedureInputs as $procedureId => $procedureInput) {
                        if (!is_array($procedureInput) || ($procedureInput['ativo'] ?? '') !== '1') {
                            continue;
                        }
                        $procedureId = (string) $procedureId;
                        if (!ctype_digit($procedureId) || (int) $procedureId < 1) {
                            throw new InvalidArgumentException('O identificador de um procedimento é inválido.');
                        }
                        $procedure = [
                            'nome' => trim((string) ($procedureInput['nome'] ?? '')),
                            'descricao' => trim((string) ($procedureInput['descricao'] ?? '')),
                            'duracao' => trim((string) ($procedureInput['duracao'] ?? '')),
                            'valor' => trim((string) ($procedureInput['valor'] ?? '')),
                            'preparo' => trim((string) ($procedureInput['preparo'] ?? '')),
                        ];
                        if (in_array('', $procedure, true)) {
                            throw new InvalidArgumentException('Preencha nome, explicação, duração, valor e preparo em todos os procedimentos ativos.');
                        }
                        $procedures[$procedureId] = $procedure;
                    }

                    $newProcedureInput = $_POST['novo_procedimento'][$id] ?? [];
                    if (is_array($newProcedureInput)) {
                        $newProcedure = [
                            'nome' => trim((string) ($newProcedureInput['nome'] ?? '')),
                            'descricao' => trim((string) ($newProcedureInput['descricao'] ?? '')),
                            'duracao' => trim((string) ($newProcedureInput['duracao'] ?? '')),
                            'valor' => trim((string) ($newProcedureInput['valor'] ?? '')),
                            'preparo' => trim((string) ($newProcedureInput['preparo'] ?? '')),
                        ];
                        $hasNewProcedure = count(array_filter(
                            $newProcedure,
                            static fn(string $value): bool => $value !== ''
                        )) > 0;
                        if ($hasNewProcedure) {
                            if (in_array('', $newProcedure, true)) {
                                throw new InvalidArgumentException('Preencha todos os campos para adicionar um procedimento.');
                            }
                            $procedureIds = array_map('intval', array_keys($procedures));
                            $newProcedureId = (string) (empty($procedureIds) ? 1 : max($procedureIds) + 1);
                            $procedures[$newProcedureId] = $newProcedure;
                        }
                    }

                    if ($procedures === []) {
                        throw new InvalidArgumentException("Mantenha pelo menos um procedimento no setor {$sector['nome']}.");
                    }
                    ksort($procedures, SORT_NUMERIC);
                    $sector['procedimentos'] = $procedures;
                    $sectors[$id] = $sector;
                }

                $newSectorInput = $_POST['novo_setor'] ?? [];
                if (is_array($newSectorInput)) {
                    $newName = trim((string) ($newSectorInput['nome'] ?? ''));
                    if ($newName !== '') {
                        $newSector = [
                            'nome' => $newName,
                            'atendente' => trim((string) ($newSectorInput['atendente'] ?? '')),
                            'whats' => trim((string) ($newSectorInput['whats'] ?? '')),
                            'tel' => trim((string) ($newSectorInput['tel'] ?? '')),
                        ];
                        if (in_array('', $newSector, true)) {
                            throw new InvalidArgumentException('Preencha nome, atendente, WhatsApp e telefone para adicionar um setor.');
                        }
                        if (spa_phone_digits($newSector['whats']) === '' || spa_phone_digits($newSector['tel']) === '') {
                            throw new InvalidArgumentException('Informe números válidos de WhatsApp e telefone para o novo setor.');
                        }
                        $sectorIds = array_map('intval', array_keys($sectors));
                        $newSectorId = (string) (empty($sectorIds) ? 1 : max($sectorIds) + 1);
                        $newSector['procedimentos'] = spa_generic_procedures();
                        $sectors[$newSectorId] = $newSector;
                    }
                }

                if ($sectors === []) {
                    throw new InvalidArgumentException('Mantenha pelo menos um setor ativo.');
                }
                if (count($sectors) > 6) {
                    throw new InvalidArgumentException('O menu possui seis posições para setores; remova um setor antes de adicionar outro.');
                }
                ksort($sectors, SORT_NUMERIC);
                $spa['setores'] = $sectors;
            }

            spa_save_data($spa);
            $_SESSION['flash_notice'] = 'Alterações salvas em dados_spa.php.';
            header('Location: painel.php?aba=' . rawurlencode($activeTab));
            exit;
        } catch (InvalidArgumentException | RuntimeException $exception) {
            $error = $exception->getMessage();
        }
    }
}

$spa = spa_load_data();
$isAuthenticated = !empty($_SESSION['admin_autenticado']);
$general = $spa['config_geral'];
$flow = $spa['textos_fluxo'];
$optionActions = ['agendar', 'outro', 'duvida'];
$optionLabels = array_values($flow['opcoes_atendimento']);
$optionNumbers = array_keys($flow['opcoes_atendimento']);
$optionSort = array_map('intval', $optionNumbers);
array_multisort($optionSort, SORT_ASC, $optionNumbers, $optionLabels);
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel | <?= spa_escape($general['nome_spa']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
<header class="bg-[#075e54] text-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
        <div>
            <p class="text-sm text-emerald-100">Administração do atendimento</p>
            <h1 class="text-xl font-semibold"><?= spa_escape($general['nome_spa']) ?></h1>
        </div>
        <a class="rounded-lg border border-white/40 px-3 py-2 text-sm hover:bg-white/10" href="index.php?reiniciar=1">💬 Testar Fluxograma Atualizado</a>
    </div>
</header>
<main class="mx-auto max-w-6xl space-y-6 px-4 py-8">
    <?php if ($error !== ''): ?>
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800"><?= spa_escape($error) ?></div>
    <?php endif; ?>
    <?php if ($notice !== ''): ?>
        <div role="status" class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800"><?= spa_escape($notice) ?></div>
    <?php endif; ?>

    <?php if (!$isAuthenticated): ?>
        <section class="mx-auto max-w-md rounded-xl bg-white p-6 shadow">
            <h2 class="mb-2 text-xl font-semibold">Acesso ao painel</h2>
            <p class="mb-5 text-sm text-slate-600">Informe a senha administrativa para editar o fluxograma e os dados do spa.</p>
            <form method="post" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= spa_escape($_SESSION['csrf_token']) ?>">
                <label class="block text-sm font-medium" for="senha">Senha do painel</label>
                <input id="senha" name="senha" type="password" required autocomplete="current-password" class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                <button name="acao" value="login" class="w-full rounded-lg bg-[#075e54] px-4 py-2 font-semibold text-white hover:bg-emerald-800">Entrar</button>
            </form>
        </section>
    <?php else: ?>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <nav aria-label="Seções do painel" class="flex flex-wrap gap-2">
                <?php foreach ($tabs as $tabId => $tabName): ?>
                    <a href="painel.php?aba=<?= spa_escape($tabId) ?>" class="rounded-lg px-4 py-2 text-sm font-medium <?= $activeTab === $tabId ? 'bg-[#075e54] text-white' : 'bg-white text-slate-700 hover:bg-slate-200' ?>"><?= spa_escape($tabName) ?></a>
                <?php endforeach; ?>
            </nav>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?= spa_escape($_SESSION['csrf_token']) ?>">
                <button name="acao" value="logout" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm hover:bg-slate-50">Sair do painel</button>
            </form>
        </div>

        <?php if ($activeTab === 'fluxo'): ?>
            <form method="post" class="space-y-6">
                <input type="hidden" name="csrf_token" value="<?= spa_escape($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="aba" value="fluxo">
                <input type="hidden" name="acao" value="salvar_fluxo">
                <section class="rounded-xl bg-white p-6 shadow">
                    <h2 class="mb-1 text-xl font-semibold">Editor de textos e perguntas</h2>
                    <p class="mb-5 text-sm text-slate-600">Os textos são usados diretamente pelo chat. Variáveis disponíveis: {nome_spa}, {setor}, {atendente}, {nome}, {procedimento}, {valor}, {dia_turno}, {protocolo}, {endereco}, {horario_funcionamento}, {formas_pagamento} e {telefone}.</p>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <?php
                        $flowFields = [
                            'msg_boas_vindas' => 'Boas-vindas antes de listar os setores',
                            'msg_escolha_procedimento' => 'Mensagem após escolher o setor',
                            'msg_apos_detalhes' => 'Pergunta após os detalhes do procedimento',
                            'msg_pede_nome' => 'Solicitação do nome completo',
                            'msg_pede_preferencia' => 'Pergunta sobre dia e período',
                            'msg_final_sucesso' => 'Mensagem de sucesso junto ao protocolo',
                            'msg_pede_duvida' => 'Pergunta para coletar dúvida específica',
                            'msg_especialista_direto' => 'Opção para falar diretamente com especialista',
                            'opcao_endereco' => 'Opção do menu para endereço, horários e pagamentos',
                            'opcao_recepcao' => 'Opção do menu para ligar à recepção',
                            'msg_digite_opcao' => 'Instrução para escolher uma opção do menu',
                            'msg_comandos' => 'Instrução dos comandos 0 e #',
                            'msg_retorno_informacoes' => 'Resposta na etapa de informações',
                            'msg_endereco' => 'Card de endereço, horários e formas de pagamento',
                            'msg_final_recepcao' => 'Mensagem final da recepção',
                            'msg_erro_opcao' => 'Resposta para opção inválida',
                            'msg_erro_nome' => 'Resposta para nome incompleto',
                            'msg_finalizado' => 'Resposta após concluir o atendimento',
                            'msg_catalogo_atualizado' => 'Resposta se o catálogo mudar durante o atendimento',
                        ];
                        foreach ($flowFields as $field => $label):
                        ?>
                            <label class="text-sm font-medium"><?= spa_escape($label) ?>
                                <textarea name="textos_fluxo[<?= spa_escape($field) ?>]" rows="3" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-normal"><?= spa_escape($flow[$field]) ?></textarea>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="rounded-xl bg-white p-6 shadow">
                    <h2 class="mb-2 text-lg font-semibold">Opções após os detalhes</h2>
                    <p class="mb-4 text-sm text-slate-600">Edite o número e o rótulo de cada ação. A ordem das ações define o comportamento: agendar, ver outro procedimento e tirar dúvida.</p>
                    <div class="space-y-3">
                        <?php foreach ($optionActions as $position => $optionAction): ?>
                            <?php
                            $currentOptionNumber = array_search($optionAction, $flow['acoes_opcoes_atendimento'], true);
                            $currentOptionNumber = $currentOptionNumber === false ? (string) ($position + 1) : (string) $currentOptionNumber;
                            $currentOptionLabel = (string) ($flow['opcoes_atendimento'][$currentOptionNumber] ?? '');
                            ?>
                            <div class="grid gap-3 sm:grid-cols-[8rem_1fr]">
                                <label class="text-sm">Número
                                    <input type="number" min="1" max="9" required name="opcoes_atendimento[<?= spa_escape($optionAction) ?>][numero]" value="<?= spa_escape($currentOptionNumber) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                                </label>
                                <label class="text-sm">Texto exibido
                                    <input required name="opcoes_atendimento[<?= spa_escape($optionAction) ?>][texto]" value="<?= spa_escape($currentOptionLabel) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="rounded-xl bg-white p-6 shadow">
                    <h2 class="mb-3 text-lg font-semibold">Pré-visualização da ordem do fluxograma</h2>
                    <ol class="list-inside list-decimal space-y-2 text-sm">
                        <li><strong>Menu:</strong> <?= spa_escape($flow['msg_boas_vindas']) ?> → setores, endereço e recepção.</li>
                        <li><strong>Procedimentos:</strong> <?= spa_escape($flow['msg_escolha_procedimento']) ?> → catálogo do setor e opção de especialista.</li>
                        <li><strong>Detalhes:</strong> card do procedimento → <?= spa_escape($flow['msg_apos_detalhes']) ?> → <?= spa_escape(implode(' / ', $optionLabels)) ?>.</li>
                        <li><strong>Nome:</strong> <?= spa_escape($flow['msg_pede_nome']) ?>.</li>
                        <li><strong>Preferência:</strong> <?= spa_escape($flow['msg_pede_preferencia']) ?>.</li>
                        <li><strong>Final:</strong> <?= spa_escape($flow['msg_final_sucesso']) ?> → resumo e botões para WhatsApp e ligação.</li>
                    </ol>
                </section>
                <button class="rounded-lg bg-[#075e54] px-6 py-3 font-semibold text-white hover:bg-emerald-800">Salvar textos do fluxograma</button>
            </form>
        <?php elseif ($activeTab === 'setores'): ?>
            <form method="post" class="space-y-6">
                <input type="hidden" name="csrf_token" value="<?= spa_escape($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="aba" value="setores">
                <input type="hidden" name="acao" value="salvar_setores">
                <section class="rounded-xl bg-white p-6 shadow">
                    <h2 class="mb-2 text-xl font-semibold">Setores, especialistas e procedimentos</h2>
                    <p class="mb-5 text-sm text-slate-600">O menu reserva as opções 7 e 8 para informações e recepção; mantenha até seis setores ativos.</p>
                    <div class="space-y-6">
                        <?php foreach ($spa['setores'] as $sectorId => $sector): ?>
                            <fieldset class="rounded-xl border border-slate-200 p-4">
                                <legend class="px-1 text-base font-semibold">Setor <?= spa_escape((string) $sectorId) ?></legend>
                                <input type="hidden" name="setores[<?= spa_escape((string) $sectorId) ?>][ativo]" value="1">
                                <div class="grid gap-3 sm:grid-cols-2">
                                    <label class="text-sm">Nome do setor
                                        <input required name="setores[<?= spa_escape((string) $sectorId) ?>][nome]" value="<?= spa_escape($sector['nome']) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                                    </label>
                                    <label class="text-sm">Especialista / atendente
                                        <input required name="setores[<?= spa_escape((string) $sectorId) ?>][atendente]" value="<?= spa_escape($sector['atendente']) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                                    </label>
                                    <label class="text-sm">WhatsApp com código do país
                                        <input required name="setores[<?= spa_escape((string) $sectorId) ?>][whats]" value="<?= spa_escape($sector['whats']) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                                    </label>
                                    <label class="text-sm">Telefone com código do país
                                        <input required name="setores[<?= spa_escape((string) $sectorId) ?>][tel]" value="<?= spa_escape($sector['tel']) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                                    </label>
                                    <label class="inline-flex items-center gap-2 text-sm text-red-700 sm:col-span-2">
                                        <input type="checkbox" name="setores[<?= spa_escape((string) $sectorId) ?>][ativo]" value="0" class="h-4 w-4 rounded border-slate-300">
                                        Remover este setor
                                    </label>
                                </div>
                                <div class="mt-5 space-y-4 border-t border-slate-200 pt-4">
                                    <h3 class="font-semibold">Procedimentos</h3>
                                    <?php foreach ($sector['procedimentos'] as $procedureId => $procedure): ?>
                                        <div class="rounded-lg bg-slate-50 p-4">
                                            <input type="hidden" name="setores[<?= spa_escape((string) $sectorId) ?>][procedimentos][<?= spa_escape((string) $procedureId) ?>][ativo]" value="1">
                                            <div class="grid gap-3 sm:grid-cols-2">
                                                <label class="text-sm font-medium sm:col-span-2">Nome
                                                    <input required name="setores[<?= spa_escape((string) $sectorId) ?>][procedimentos][<?= spa_escape((string) $procedureId) ?>][nome]" value="<?= spa_escape($procedure['nome']) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                                                </label>
                                                <label class="text-sm sm:col-span-2">Explicação detalhada e benefícios
                                                    <textarea required rows="3" name="setores[<?= spa_escape((string) $sectorId) ?>][procedimentos][<?= spa_escape((string) $procedureId) ?>][descricao]" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"><?= spa_escape($procedure['descricao']) ?></textarea>
                                                </label>
                                                <label class="text-sm">Duração
                                                    <input required name="setores[<?= spa_escape((string) $sectorId) ?>][procedimentos][<?= spa_escape((string) $procedureId) ?>][duracao]" value="<?= spa_escape($procedure['duracao']) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                                                </label>
                                                <label class="text-sm">Valor
                                                    <input required name="setores[<?= spa_escape((string) $sectorId) ?>][procedimentos][<?= spa_escape((string) $procedureId) ?>][valor]" value="<?= spa_escape($procedure['valor']) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                                                </label>
                                                <label class="text-sm sm:col-span-2">Preparo e cuidados
                                                    <textarea required rows="3" name="setores[<?= spa_escape((string) $sectorId) ?>][procedimentos][<?= spa_escape((string) $procedureId) ?>][preparo]" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"><?= spa_escape($procedure['preparo']) ?></textarea>
                                                </label>
                                                <label class="inline-flex items-center gap-2 text-sm text-red-700 sm:col-span-2">
                                                    <input type="checkbox" name="setores[<?= spa_escape((string) $sectorId) ?>][procedimentos][<?= spa_escape((string) $procedureId) ?>][ativo]" value="0" class="h-4 w-4 rounded border-slate-300">
                                                    Remover este procedimento
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    <details class="rounded-lg border border-dashed border-slate-300 p-4">
                                        <summary class="cursor-pointer font-medium">Adicionar procedimento</summary>
                                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                            <label class="text-sm sm:col-span-2">Nome
                                                <input name="novo_procedimento[<?= spa_escape((string) $sectorId) ?>][nome]" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                                            </label>
                                            <label class="text-sm sm:col-span-2">Explicação detalhada e benefícios
                                                <textarea rows="3" name="novo_procedimento[<?= spa_escape((string) $sectorId) ?>][descricao]" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></textarea>
                                            </label>
                                            <label class="text-sm">Duração
                                                <input name="novo_procedimento[<?= spa_escape((string) $sectorId) ?>][duracao]" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                                            </label>
                                            <label class="text-sm">Valor
                                                <input name="novo_procedimento[<?= spa_escape((string) $sectorId) ?>][valor]" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                                            </label>
                                            <label class="text-sm sm:col-span-2">Preparo e cuidados
                                                <textarea rows="3" name="novo_procedimento[<?= spa_escape((string) $sectorId) ?>][preparo]" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></textarea>
                                            </label>
                                        </div>
                                    </details>
                                </div>
                            </fieldset>
                        <?php endforeach; ?>
                    </div>
                </section>
                <section class="rounded-xl bg-white p-6 shadow">
                    <h2 class="mb-1 text-lg font-semibold">Adicionar setor</h2>
                    <p class="mb-4 text-sm text-slate-600">Um novo setor recebe três procedimentos de exemplo que poderão ser editados depois. O máximo de setores ativos é seis.</p>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="text-sm">Nome
                            <input name="novo_setor[nome]" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                        </label>
                        <label class="text-sm">Especialista / atendente
                            <input name="novo_setor[atendente]" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                        </label>
                        <label class="text-sm">WhatsApp
                            <input name="novo_setor[whats]" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                        </label>
                        <label class="text-sm">Telefone
                            <input name="novo_setor[tel]" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                        </label>
                    </div>
                </section>
                <button class="rounded-lg bg-[#075e54] px-6 py-3 font-semibold text-white hover:bg-emerald-800">Salvar setores e procedimentos</button>
            </form>
        <?php else: ?>
            <form method="post" class="space-y-6">
                <input type="hidden" name="csrf_token" value="<?= spa_escape($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="aba" value="geral">
                <input type="hidden" name="acao" value="salvar_geral">
                <section class="rounded-xl bg-white p-6 shadow">
                    <h2 class="mb-5 text-xl font-semibold">Dados gerais do spa</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <?php
                        $generalFields = [
                            'nome_spa' => 'Nome do Spa',
                            'tel_central' => 'Telefone central com código do país',
                            'tel_central_exibicao' => 'Telefone central para exibição',
                            'endereco' => 'Endereço',
                            'horario_funcionamento' => 'Horário de funcionamento',
                        ];
                        foreach ($generalFields as $field => $label):
                            $isLong = in_array($field, ['endereco', 'horario_funcionamento'], true);
                        ?>
                            <label class="text-sm font-medium <?= $isLong ? 'sm:col-span-2' : '' ?>"><?= spa_escape($label) ?>
                                <?php if ($field === 'horario_funcionamento'): ?>
                                    <textarea required name="config_geral[<?= spa_escape($field) ?>]" rows="2" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-normal"><?= spa_escape($general[$field]) ?></textarea>
                                <?php else: ?>
                                    <input required name="config_geral[<?= spa_escape($field) ?>]" value="<?= spa_escape($general[$field]) ?>" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-normal">
                                <?php endif; ?>
                            </label>
                        <?php endforeach; ?>
                        <label class="text-sm font-medium sm:col-span-2">Formas de pagamento <span class="font-normal text-slate-500">(uma por linha)</span>
                            <textarea required name="formas_pagamento" rows="4" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-normal"><?= spa_escape(implode("\n", $general['formas_pagamento'])) ?></textarea>
                        </label>
                        <label class="text-sm font-medium sm:col-span-2">Nova senha do painel <span class="font-normal text-slate-500">(deixe em branco para manter a atual)</span>
                            <input name="senha_admin" type="password" autocomplete="new-password" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-normal">
                        </label>
                    </div>
                </section>
                <button class="rounded-lg bg-[#075e54] px-6 py-3 font-semibold text-white hover:bg-emerald-800">Salvar dados gerais</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</main>
</body>
</html>
