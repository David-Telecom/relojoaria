<?php
declare(strict_types=1);

const SPA_DATA_FILE = __DIR__ . '/dados_spa.php';

function spa_procedure(
    string $name,
    string $description,
    string $duration,
    string $value,
    string $preparation
): array {
    return [
        'nome' => $name,
        'descricao' => $description,
        'duracao' => $duration,
        'valor' => $value,
        'preparo' => $preparation,
    ];
}

function spa_generic_procedures(): array
{
    return [
        '1' => spa_procedure(
            'Atendimento personalizado',
            'Conversa individual com a especialista para conhecer seus objetivos, avaliar suas preferências e indicar opções adequadas. A recomendação final depende de uma avaliação presencial.',
            '45min',
            'R$ 90,00',
            'Venha com suas dúvidas anotadas e informe alergias, sensibilidades ou cuidados já realizados. A especialista explicará os cuidados recomendados antes de qualquer procedimento.'
        ),
        '2' => spa_procedure(
            'Ritual de cuidado',
            'Sessão personalizada que combina técnicas e produtos selecionados pela profissional após uma breve avaliação. O objetivo é proporcionar cuidado e bem-estar, sem substituir orientação médica.',
            '1h',
            'R$ 160,00',
            'Avise previamente sobre alergias, sensibilidades e produtos em uso. Após a sessão, siga as orientações específicas fornecidas pela profissional.'
        ),
        '3' => spa_procedure(
            'Experiência completa',
            'Atendimento ampliado com avaliação inicial, preparação da área e aplicação de cuidados adequados ao serviço escolhido. A especialista ajusta a experiência às necessidades e ao conforto de cada cliente.',
            '1h30min',
            'R$ 220,00',
            'Confirme as orientações com a equipe ao agendar e informe qualquer condição relevante. Evite iniciar produtos novos na área antes da sessão sem orientação profissional.'
        ),
    ];
}

function spa_default_data(): array
{
    $sectors = [
        '1' => [
            'nome' => 'Cabelos & Coloração',
            'atendente' => 'Mariana',
            'whats' => '+5521991101001',
            'tel' => '+5521991101001',
            'procedimentos' => [
                '1' => spa_procedure(
                    'Corte e tratamento reconstrutor',
                    'A sessão começa com uma conversa sobre o resultado desejado e a avaliação dos fios. O corte é personalizado para o caimento e a rotina da cliente; em seguida, um tratamento reconstrutor é aplicado conforme a necessidade percebida pela profissional. Pode ajudar a melhorar a aparência, a maciez e a resistência dos fios.',
                    '1h30min',
                    'R$ 180,00',
                    'Se possível, venha com os cabelos secos e sem excesso de finalizadores. Informe químicas recentes, sensibilidades e alergias. Use os produtos indicados pela profissional nos dias seguintes e evite combinar químicas sem avaliação.'
                ),
                '2' => spa_procedure(
                    'Coloração personalizada',
                    'A especialista conversa sobre o tom desejado, avalia o histórico químico e analisa a condição dos fios antes de definir a técnica. A cor é aplicada por etapas e finalizada com lavagem e cuidado compatível. A avaliação e, quando indicada, a prova de mecha ajudam a planejar o serviço com mais segurança.',
                    '3h',
                    'R$ 480,00',
                    'Informe todas as colorações e químicas anteriores. Não lave o couro cabeludo imediatamente antes da sessão e avise sobre irritações ou alergias. Siga a recomendação profissional sobre teste de mecha e manutenção da cor.'
                ),
                '3' => spa_procedure(
                    'Mechas iluminadas',
                    'Após avaliação do tom, do comprimento e do histórico dos fios, a profissional planeja a distribuição das mechas para um resultado harmonioso. A técnica pode incluir clareamento gradual e tratamento de finalização; o resultado depende da base e da condição do cabelo.',
                    '4h',
                    'R$ 750,00',
                    'Leve referências de resultado e informe qualquer química anterior. A prova de mecha pode ser recomendada. Evite fazer outros procedimentos químicos antes da avaliação e mantenha os cuidados de hidratação indicados após a sessão.'
                ),
            ],
        ],
        '2' => [
            'nome' => 'Spa Day & Massagens',
            'atendente' => 'Camila',
            'whats' => '+5521991101002',
            'tel' => '+5521991101002',
            'procedimentos' => [
                '1' => spa_procedure(
                    'Massagem relaxante',
                    'Em ambiente tranquilo, a profissional utiliza manobras confortáveis e pressão ajustada à preferência da cliente. A sessão é pensada para promover relaxamento e uma pausa de bem-estar; não substitui avaliação ou tratamento de saúde.',
                    '1h',
                    'R$ 180,00',
                    'Avise antes da sessão sobre gestação, lesões, dores, alergias a óleos ou qualquer condição de saúde. Use roupa confortável, faça uma refeição leve e informe à profissional se desejar ajustar a pressão.'
                ),
                '2' => spa_procedure(
                    'Drenagem manual',
                    'A profissional realiza movimentos manuais suaves e ritmados, adaptados à região e ao conforto da cliente. A sessão é voltada ao bem-estar e à sensação de leveza; os efeitos variam e não representam promessa de emagrecimento ou tratamento médico.',
                    '1h',
                    'R$ 210,00',
                    'Converse previamente com a equipe se estiver gestante, no pós-operatório ou se tiver condição circulatória ou clínica. Traga eventual liberação médica quando pertinente e mantenha hidratação habitual após a sessão.'
                ),
                '3' => spa_procedure(
                    'Ritual Spa Day',
                    'Uma experiência de autocuidado que pode reunir escalda-pés, esfoliação suave, hidratação corporal e massagem relaxante, com etapas ajustadas pela equipe. Os produtos são escolhidos após conversa sobre preferências e sensibilidades.',
                    '3h',
                    'R$ 520,00',
                    'Informe alergias, sensibilidades, gestação e preferências de fragrância ao agendar. Evite depilação ou esfoliação intensa imediatamente antes. A equipe confirma as etapas e recomendações adequadas para sua sessão.'
                ),
            ],
        ],
        '3' => [
            'nome' => 'Estética Corporal',
            'atendente' => 'Isabela',
            'whats' => '+5521991101003',
            'tel' => '+5521991101003',
            'procedimentos' => [
                '1' => spa_procedure(
                    'Massagem corporal modeladora',
                    'A especialista avalia as áreas desejadas e aplica manobras corporais com intensidade ajustada ao conforto da cliente. O atendimento pode contribuir para uma sensação de cuidado corporal, mas não garante redução de medidas nem substitui hábitos saudáveis ou orientação clínica.',
                    '1h',
                    'R$ 190,00',
                    'Informe varizes, hematomas, sensibilidade, lesões, gestação ou qualquer condição de saúde. A profissional ajustará ou poderá recomendar não realizar a sessão em áreas sensíveis.'
                ),
                '2' => spa_procedure(
                    'Drenagem corporal',
                    'Técnica manual com movimentos leves e ritmados, realizada após conversa sobre objetivos e avaliação de conforto. É uma experiência de bem-estar; resultados variam conforme cada pessoa e não substituem acompanhamento médico.',
                    '1h',
                    'R$ 180,00',
                    'Converse previamente com a equipe sobre gestação, pós-operatório, condição circulatória ou orientação médica. Use roupas confortáveis e siga as recomendações individualizadas da profissional.'
                ),
                '3' => spa_procedure(
                    'Esfoliação e hidratação corporal',
                    'A sessão combina esfoliação suave para remover células superficiais e aplicação de hidratante escolhido conforme a preferência e a avaliação da pele. Pode deixar a pele com sensação de maciez e cuidado.',
                    '1h15min',
                    'R$ 220,00',
                    'Não faça esfoliação em pele irritada, lesionada ou recém-exposta ao sol. Informe alergias e sensibilidades. Após a sessão, hidrate a pele e use proteção solar nas áreas expostas conforme orientação profissional.'
                ),
            ],
        ],
        '4' => [
            'nome' => 'Estética Facial & Sobrancelhas',
            'atendente' => 'Beatriz',
            'whats' => '+5521991101004',
            'tel' => '+5521991101004',
            'procedimentos' => [
                '1' => spa_procedure(
                    'Limpeza de pele',
                    'A profissional conversa sobre a rotina de cuidados e avalia a pele. O atendimento pode incluir higienização, esfoliação adequada, extrações quando indicadas e máscara calmante. As etapas são ajustadas para priorizar conforto e cuidado individual.',
                    '1h30min',
                    'R$ 240,00',
                    'Informe uso de ácidos, medicamentos, alergias, procedimentos recentes e sensibilidades. Evite exposição solar intensa e esfoliação caseira nos dias próximos; a especialista fornecerá orientações após avaliar sua pele.'
                ),
                '2' => spa_procedure(
                    'Hidratação facial personalizada',
                    'Após identificar preferências e necessidades da pele, a especialista faz higienização e aplica produtos hidratantes compatíveis, com massagem facial suave quando apropriado. Pode proporcionar conforto e sensação de pele hidratada.',
                    '1h',
                    'R$ 180,00',
                    'Venha sem maquiagem pesada, se possível, e informe alergias ou produtos ativos em uso. Evite testar um cosmético novo imediatamente antes da sessão e siga as recomendações recebidas para sua rotina.'
                ),
                '3' => spa_procedure(
                    'Design de sobrancelhas',
                    'A especialista observa o formato natural e conversa sobre o resultado desejado antes de alinhar e remover pelos de forma cuidadosa. O desenho respeita as características individuais; tonalização pode ser avaliada separadamente.',
                    '45min',
                    'R$ 90,00',
                    'Se desejar preservar o formato atual, evite retirar pelos em casa antes da sessão. Informe sensibilidades, alergias e uso recente de produtos ou procedimentos na região. Evite atrito e maquiagem na área logo após.'
                ),
            ],
        ],
        '5' => [
            'nome' => 'Unhas & Nail Design',
            'atendente' => 'Letícia',
            'whats' => '+5521991101005',
            'tel' => '+5521991101005',
            'procedimentos' => [
                '1' => spa_procedure(
                    'Manicure com spa das mãos',
                    'Inclui avaliação das unhas, modelagem, cuidado das cutículas conforme preferência, esmaltação e hidratação das mãos. O ritual de cuidado pode incluir esfoliação suave para uma experiência mais completa.',
                    '1h',
                    'R$ 100,00',
                    'Avise sobre alergias a esmaltes ou produtos e qualquer desconforto nas unhas. Não compartilhe instrumentos pessoais; a equipe utiliza materiais higienizados e descartáveis quando aplicável.'
                ),
                '2' => spa_procedure(
                    'Alongamento em gel',
                    'A profissional avalia as unhas naturais e o formato desejado, prepara a superfície e constrói o alongamento com gel curado em cabine apropriada. O acabamento é personalizado; manutenção periódica ajuda a preservar a estrutura.',
                    '2h30min',
                    'R$ 220,00',
                    'Informe sensibilidades e procedimentos anteriores. Não tente remover o gel em casa; agende manutenção ou remoção profissional e comunique qualquer descolamento ou desconforto.'
                ),
                '3' => spa_procedure(
                    'Pedicure spa',
                    'Cuidado dos pés que pode incluir higienização, modelagem das unhas, cuidado das cutículas, esfoliação suave e hidratação. A equipe adapta as etapas ao conforto e às condições observadas.',
                    '1h15min',
                    'R$ 130,00',
                    'Informe diabetes, alterações de sensibilidade, alergias, lesões ou condições nos pés antes do atendimento. Não é feita intervenção sobre lesões; nesses casos, a equipe pode recomendar avaliação de profissional de saúde.'
                ),
            ],
        ],
        '6' => [
            'nome' => 'Dia da Noiva & Eventos',
            'atendente' => 'Fernanda',
            'whats' => '+5521991101006',
            'tel' => '+5521991101006',
            'procedimentos' => [
                '1' => spa_procedure(
                    'Prova de cabelo e maquiagem',
                    'Encontro de planejamento para conversar sobre o evento, testar referências de penteado e maquiagem e ajustar detalhes de acabamento. A prova ajuda a alinhar expectativas e registrar preferências para o dia, respeitando o estilo e o conforto da cliente.',
                    '2h30min',
                    'R$ 350,00',
                    'Traga referências visuais e informe horário, local e estilo do evento. Venha com a pele limpa e cabelos secos, salvo orientação diferente. Avise sobre alergias a cosméticos e produtos que costuma usar.'
                ),
                '2' => spa_procedure(
                    'Maquiagem para noiva ou evento',
                    'A profissional prepara a pele e cria uma maquiagem personalizada após conversar sobre estilo, horário e duração do evento. Os produtos e acabamentos são escolhidos considerando conforto, preferências e referências apresentadas.',
                    '1h30min',
                    'R$ 400,00',
                    'Compareça com a pele limpa e informe alergias, sensibilidades ou produtos em uso. Compartilhe referências e avise com antecedência sobre lentes de contato ou necessidades específicas.'
                ),
                '3' => spa_procedure(
                    'Penteado para evento',
                    'Após avaliar comprimento, textura e acessórios, a especialista prepara os fios e executa o penteado escolhido, ajustando fixação e acabamento ao evento. A prova pode ser recomendada para produções especiais.',
                    '1h30min',
                    'R$ 350,00',
                    'Traga o acessório que pretende usar e referências do penteado. Siga a orientação da equipe sobre lavagem e finalizadores; informe químicas recentes, sensibilidades e o horário em que precisa estar pronta.'
                ),
            ],
        ],
    ];

    return [
        'config_geral' => [
            'nome_spa' => 'Lumière Spa & Beleza',
            'tel_central' => '+552133330000',
            'tel_central_exibicao' => '(21) 3333-0000',
            'endereco' => 'Rua das Flores, 250 - Ipanema, Rio de Janeiro - RJ',
            'horario_funcionamento' => 'Segunda a sábado, das 9h às 20h. Domingos e feriados, mediante agendamento.',
            'formas_pagamento' => ['Pix', 'Dinheiro', 'Cartões de crédito e débito'],
            'senha_admin' => '123456',
        ],
        'textos_fluxo' => [
            'msg_boas_vindas' => "Olá! Seja bem-vinda ao {nome_spa} 💜\nSou sua assistente virtual. Escolha um setor para conhecer nossos cuidados:",
            'msg_escolha_procedimento' => "Você escolheu {setor}. Nossa especialista {atendente} pode ajudar você.\nConheça os procedimentos disponíveis (duração e valor):",
            'msg_apos_detalhes' => 'Como gostaria de continuar?',
            'msg_pede_nome' => 'Para encaminhar seu atendimento a {atendente}, qual é o seu nome completo?',
            'msg_pede_preferencia' => 'Qual é sua preferência de dia e período para o atendimento? (ex.: sexta à tarde ou sábado pela manhã)',
            'msg_final_sucesso' => "Obrigada, {nome}! 💜 Seu atendimento foi registrado.\nProtocolo: {protocolo}",
            'msg_pede_duvida' => 'Qual é a sua dúvida específica sobre este procedimento? Escreva com suas palavras.',
            'msg_especialista_direto' => 'Não sei qual escolher — falar direto com a especialista',
            'opcao_endereco' => 'Ver endereço, horários e formas de pagamento',
            'opcao_recepcao' => 'Ligar para a Recepção Central',
            'msg_digite_opcao' => 'Digite o número da opção desejada.',
            'msg_comandos' => 'Digite 0 para voltar ou # para reiniciar.',
            'msg_retorno_informacoes' => 'Digite 0 para voltar ao menu ou # para reiniciar o atendimento.',
            'msg_endereco' => "📍 Endereço\n{endereco}\n\n🕒 Horários\n{horario_funcionamento}\n\n💳 Formas de pagamento\n{formas_pagamento}\n\nDigite 0 para voltar ao menu.",
            'msg_final_recepcao' => "A Recepção Central está pronta para atender você.\nProtocolo: {protocolo}\nTelefone: {telefone}",
            'msg_erro_opcao' => 'Não reconheci essa opção. Escolha um número da lista. Digite 0 para voltar ou # para reiniciar.',
            'msg_erro_nome' => 'Por favor, informe seu nome e sobrenome para registrarmos o atendimento.',
            'msg_finalizado' => 'Este atendimento já foi concluído. Digite 0 para voltar ou # para iniciar novamente.',
            'msg_catalogo_atualizado' => 'O catálogo foi atualizado durante a conversa. Vamos começar novamente para mostrar as informações atuais.',
            'opcoes_atendimento' => [
                '1' => 'Agendar este procedimento agora',
                '2' => 'Ver outro procedimento deste setor',
                '3' => 'Tirar dúvida específica com a especialista',
            ],
            'acoes_opcoes_atendimento' => [
                '1' => 'agendar',
                '2' => 'outro',
                '3' => 'duvida',
            ],
        ],
        'setores' => $sectors,
    ];
}

function spa_save_data(array $data): void
{
    $contents = "<?php\nreturn " . var_export($data, true) . ";\n";
    $temporaryFile = SPA_DATA_FILE . '.' . bin2hex(random_bytes(6)) . '.tmp';

    if (file_put_contents($temporaryFile, $contents, LOCK_EX) === false) {
        throw new RuntimeException('Não foi possível gravar as configurações do spa.');
    }
    if (!chmod($temporaryFile, 0600)) {
        unlink($temporaryFile);
        throw new RuntimeException('Não foi possível proteger o arquivo de configurações do spa.');
    }
    if (!rename($temporaryFile, SPA_DATA_FILE)) {
        unlink($temporaryFile);
        throw new RuntimeException('Não foi possível atualizar o arquivo de configurações.');
    }
}

if (!is_file(SPA_DATA_FILE)) {
    spa_save_data(spa_default_data());
}

function spa_load_data(): array
{
    $raw = require SPA_DATA_FILE;
    if (!is_array($raw)) {
        throw new RuntimeException('O arquivo de configurações do spa está inválido.');
    }

    $defaults = spa_default_data();
    $genericProcedures = spa_generic_procedures();
    $legacy = !isset($raw['config_geral']);
    $general = $legacy ? $raw : ($raw['config_geral'] ?? []);
    $flow = $raw['textos_fluxo'] ?? [];
    $needsSave = $legacy || !is_array($flow) || array_diff_key($defaults['textos_fluxo'], $flow) !== [];
    $sectorsInput = $raw['setores'] ?? $defaults['setores'];
    if (!is_array($general) || !is_array($flow) || !is_array($sectorsInput)) {
        throw new RuntimeException('A estrutura de configurações do spa está inválida.');
    }

    $spa = [
        'config_geral' => array_replace($defaults['config_geral'], $general),
        'textos_fluxo' => array_replace($defaults['textos_fluxo'], $flow),
        'setores' => [],
    ];
    foreach (['opcao_endereco' => '7 - ', 'opcao_recepcao' => '8 - '] as $field => $prefix) {
        if (str_starts_with($spa['textos_fluxo'][$field], $prefix)) {
            $spa['textos_fluxo'][$field] = substr($spa['textos_fluxo'][$field], strlen($prefix));
            $needsSave = true;
        }
    }
    $spa['textos_fluxo']['opcoes_atendimento'] = array_replace(
        $defaults['textos_fluxo']['opcoes_atendimento'],
        is_array($flow['opcoes_atendimento'] ?? null) ? $flow['opcoes_atendimento'] : []
    );
    $spa['textos_fluxo']['acoes_opcoes_atendimento'] = array_replace(
        $defaults['textos_fluxo']['acoes_opcoes_atendimento'],
        is_array($flow['acoes_opcoes_atendimento'] ?? null) ? $flow['acoes_opcoes_atendimento'] : []
    );

    if (is_string($spa['config_geral']['formas_pagamento'])) {
        $spa['config_geral']['formas_pagamento'] = array_values(array_filter(
            array_map('trim', preg_split('/\R/', $spa['config_geral']['formas_pagamento']) ?: [])
        ));
    }
    if (!is_array($spa['config_geral']['formas_pagamento'])) {
        throw new RuntimeException('As formas de pagamento estão inválidas.');
    }

    foreach ($sectorsInput as $id => $sectorInput) {
        if (!is_array($sectorInput)) {
            throw new RuntimeException('Os dados de um setor estão inválidos.');
        }
        $id = (string) $id;
        $defaultSector = $defaults['setores'][$id] ?? [
            'nome' => '',
            'atendente' => '',
            'whats' => '',
            'tel' => '',
            'procedimentos' => $genericProcedures,
        ];
        $sector = array_replace($defaultSector, $sectorInput);
        if ($legacy && $id === '6' && ($sector['nome'] ?? '') === 'Dia da Noiva') {
            $sector['nome'] = $defaults['setores']['6']['nome'];
        }
        if (!is_array($sector['procedimentos'])) {
            throw new RuntimeException('A lista de procedimentos de um setor está inválida.');
        }
        $procedures = [];
        foreach ($sector['procedimentos'] as $procedureId => $procedureInput) {
            if (!is_array($procedureInput)) {
                throw new RuntimeException('Os dados de um procedimento estão inválidos.');
            }
            $procedureId = (string) $procedureId;
            $defaultProcedure = $defaultSector['procedimentos'][$procedureId]
                ?? spa_generic_procedures()['1'];
            $procedures[$procedureId] = array_replace($defaultProcedure, $procedureInput);
        }
        $sector['procedimentos'] = $procedures;
        $spa['setores'][$id] = $sector;
    }

    if ($needsSave) {
        spa_save_data($spa);
    }

    return $spa;
}

function spa_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function spa_phone_digits(string $phone): string
{
    return preg_replace('/\D+/', '', $phone) ?? '';
}

function spa_text(string $template, array $values = []): string
{
    $replacements = [];
    foreach ($values as $key => $value) {
        $replacements['{' . $key . '}'] = (string) $value;
    }

    return strtr($template, $replacements);
}
