<?php
return array (
  'config_geral' => 
  array (
    'nome_spa' => 'Lumière Spa & Beleza',
    'tel_central' => '+552133330000',
    'tel_central_exibicao' => '(21) 3333-0000',
    'endereco' => 'Rua das Flores, 250 - Ipanema, Rio de Janeiro - RJ',
    'horario_funcionamento' => 'Segunda a sábado, das 9h às 20h. Domingos e feriados, mediante agendamento.',
    'formas_pagamento' => 
    array (
      0 => 'Pix',
      1 => 'Dinheiro',
      2 => 'Cartões de crédito e débito',
    ),
    'senha_admin' => '123456',
  ),
  'textos_fluxo' => 
  array (
    'msg_boas_vindas' => 'Olá! Seja bem-vinda ao {nome_spa} 💜
Sou sua assistente virtual. Escolha um setor para conhecer nossos cuidados:',
    'msg_escolha_procedimento' => 'Você escolheu {setor}. Nossa especialista {atendente} pode ajudar você.
Conheça os procedimentos disponíveis (duração e valor):',
    'msg_apos_detalhes' => 'Como gostaria de continuar?',
    'msg_pede_nome' => 'Para encaminhar seu atendimento a {atendente}, qual é o seu nome completo?',
    'msg_pede_preferencia' => 'Qual é sua preferência de dia e período para o atendimento? (ex.: sexta à tarde ou sábado pela manhã)',
    'msg_final_sucesso' => 'Obrigada, {nome}! 💜 Seu atendimento foi registrado.
Protocolo: {protocolo}',
    'msg_pede_duvida' => 'Qual é a sua dúvida específica sobre este procedimento? Escreva com suas palavras.',
    'msg_especialista_direto' => 'Não sei qual escolher — falar direto com a especialista',
    'opcao_endereco' => 'Ver endereço, horários e formas de pagamento',
    'opcao_recepcao' => 'Ligar para a Recepção Central',
    'msg_digite_opcao' => 'Digite o número da opção desejada.',
    'msg_comandos' => 'Digite 0 para voltar ou # para reiniciar.',
    'msg_retorno_informacoes' => 'Digite 0 para voltar ao menu ou # para reiniciar o atendimento.',
    'msg_endereco' => '📍 Endereço
{endereco}

🕒 Horários
{horario_funcionamento}

💳 Formas de pagamento
{formas_pagamento}

Digite 0 para voltar ao menu.',
    'msg_final_recepcao' => 'A Recepção Central está pronta para atender você.
Protocolo: {protocolo}
Telefone: {telefone}',
    'msg_erro_opcao' => 'Não reconheci essa opção. Escolha um número da lista. Digite 0 para voltar ou # para reiniciar.',
    'msg_erro_nome' => 'Por favor, informe seu nome e sobrenome para registrarmos o atendimento.',
    'msg_finalizado' => 'Este atendimento já foi concluído. Digite 0 para voltar ou # para iniciar novamente.',
    'msg_catalogo_atualizado' => 'O catálogo foi atualizado durante a conversa. Vamos começar novamente para mostrar as informações atuais.',
    'opcoes_atendimento' => 
    array (
      1 => 'Agendar este procedimento agora',
      2 => 'Ver outro procedimento deste setor',
      3 => 'Tirar dúvida específica com a especialista',
    ),
    'acoes_opcoes_atendimento' => 
    array (
      1 => 'agendar',
      2 => 'outro',
      3 => 'duvida',
    ),
  ),
  'setores' => 
  array (
    1 => 
    array (
      'nome' => 'Cabelos & Coloração',
      'atendente' => 'Mariana',
      'whats' => '+5521991101001',
      'tel' => '+5521991101001',
      'procedimentos' => 
      array (
        1 => 
        array (
          'nome' => 'Corte e tratamento reconstrutor',
          'descricao' => 'A sessão começa com uma conversa sobre o resultado desejado e a avaliação dos fios. O corte é personalizado para o caimento e a rotina da cliente; em seguida, um tratamento reconstrutor é aplicado conforme a necessidade percebida pela profissional. Pode ajudar a melhorar a aparência, a maciez e a resistência dos fios.',
          'duracao' => '1h30min',
          'valor' => 'R$ 180,00',
          'preparo' => 'Se possível, venha com os cabelos secos e sem excesso de finalizadores. Informe químicas recentes, sensibilidades e alergias. Use os produtos indicados pela profissional nos dias seguintes e evite combinar químicas sem avaliação.',
        ),
        2 => 
        array (
          'nome' => 'Coloração personalizada',
          'descricao' => 'A especialista conversa sobre o tom desejado, avalia o histórico químico e analisa a condição dos fios antes de definir a técnica. A cor é aplicada por etapas e finalizada com lavagem e cuidado compatível. A avaliação e, quando indicada, a prova de mecha ajudam a planejar o serviço com mais segurança.',
          'duracao' => '3h',
          'valor' => 'R$ 480,00',
          'preparo' => 'Informe todas as colorações e químicas anteriores. Não lave o couro cabeludo imediatamente antes da sessão e avise sobre irritações ou alergias. Siga a recomendação profissional sobre teste de mecha e manutenção da cor.',
        ),
        3 => 
        array (
          'nome' => 'Mechas iluminadas',
          'descricao' => 'Após avaliação do tom, do comprimento e do histórico dos fios, a profissional planeja a distribuição das mechas para um resultado harmonioso. A técnica pode incluir clareamento gradual e tratamento de finalização; o resultado depende da base e da condição do cabelo.',
          'duracao' => '4h',
          'valor' => 'R$ 750,00',
          'preparo' => 'Leve referências de resultado e informe qualquer química anterior. A prova de mecha pode ser recomendada. Evite fazer outros procedimentos químicos antes da avaliação e mantenha os cuidados de hidratação indicados após a sessão.',
        ),
      ),
    ),
    2 => 
    array (
      'nome' => 'Spa Day & Massagens',
      'atendente' => 'Camila',
      'whats' => '+5521991101002',
      'tel' => '+5521991101002',
      'procedimentos' => 
      array (
        1 => 
        array (
          'nome' => 'Massagem relaxante',
          'descricao' => 'Em ambiente tranquilo, a profissional utiliza manobras confortáveis e pressão ajustada à preferência da cliente. A sessão é pensada para promover relaxamento e uma pausa de bem-estar; não substitui avaliação ou tratamento de saúde.',
          'duracao' => '1h',
          'valor' => 'R$ 180,00',
          'preparo' => 'Avise antes da sessão sobre gestação, lesões, dores, alergias a óleos ou qualquer condição de saúde. Use roupa confortável, faça uma refeição leve e informe à profissional se desejar ajustar a pressão.',
        ),
        2 => 
        array (
          'nome' => 'Drenagem manual',
          'descricao' => 'A profissional realiza movimentos manuais suaves e ritmados, adaptados à região e ao conforto da cliente. A sessão é voltada ao bem-estar e à sensação de leveza; os efeitos variam e não representam promessa de emagrecimento ou tratamento médico.',
          'duracao' => '1h',
          'valor' => 'R$ 210,00',
          'preparo' => 'Converse previamente com a equipe se estiver gestante, no pós-operatório ou se tiver condição circulatória ou clínica. Traga eventual liberação médica quando pertinente e mantenha hidratação habitual após a sessão.',
        ),
        3 => 
        array (
          'nome' => 'Ritual Spa Day',
          'descricao' => 'Uma experiência de autocuidado que pode reunir escalda-pés, esfoliação suave, hidratação corporal e massagem relaxante, com etapas ajustadas pela equipe. Os produtos são escolhidos após conversa sobre preferências e sensibilidades.',
          'duracao' => '3h',
          'valor' => 'R$ 520,00',
          'preparo' => 'Informe alergias, sensibilidades, gestação e preferências de fragrância ao agendar. Evite depilação ou esfoliação intensa imediatamente antes. A equipe confirma as etapas e recomendações adequadas para sua sessão.',
        ),
      ),
    ),
    3 => 
    array (
      'nome' => 'Estética Corporal',
      'atendente' => 'Isabela',
      'whats' => '+5521991101003',
      'tel' => '+5521991101003',
      'procedimentos' => 
      array (
        1 => 
        array (
          'nome' => 'Massagem corporal modeladora',
          'descricao' => 'A especialista avalia as áreas desejadas e aplica manobras corporais com intensidade ajustada ao conforto da cliente. O atendimento pode contribuir para uma sensação de cuidado corporal, mas não garante redução de medidas nem substitui hábitos saudáveis ou orientação clínica.',
          'duracao' => '1h',
          'valor' => 'R$ 190,00',
          'preparo' => 'Informe varizes, hematomas, sensibilidade, lesões, gestação ou qualquer condição de saúde. A profissional ajustará ou poderá recomendar não realizar a sessão em áreas sensíveis.',
        ),
        2 => 
        array (
          'nome' => 'Drenagem corporal',
          'descricao' => 'Técnica manual com movimentos leves e ritmados, realizada após conversa sobre objetivos e avaliação de conforto. É uma experiência de bem-estar; resultados variam conforme cada pessoa e não substituem acompanhamento médico.',
          'duracao' => '1h',
          'valor' => 'R$ 180,00',
          'preparo' => 'Converse previamente com a equipe sobre gestação, pós-operatório, condição circulatória ou orientação médica. Use roupas confortáveis e siga as recomendações individualizadas da profissional.',
        ),
        3 => 
        array (
          'nome' => 'Esfoliação e hidratação corporal',
          'descricao' => 'A sessão combina esfoliação suave para remover células superficiais e aplicação de hidratante escolhido conforme a preferência e a avaliação da pele. Pode deixar a pele com sensação de maciez e cuidado.',
          'duracao' => '1h15min',
          'valor' => 'R$ 220,00',
          'preparo' => 'Não faça esfoliação em pele irritada, lesionada ou recém-exposta ao sol. Informe alergias e sensibilidades. Após a sessão, hidrate a pele e use proteção solar nas áreas expostas conforme orientação profissional.',
        ),
      ),
    ),
    4 => 
    array (
      'nome' => 'Estética Facial & Sobrancelhas',
      'atendente' => 'Beatriz',
      'whats' => '+5521991101004',
      'tel' => '+5521991101004',
      'procedimentos' => 
      array (
        1 => 
        array (
          'nome' => 'Limpeza de pele',
          'descricao' => 'A profissional conversa sobre a rotina de cuidados e avalia a pele. O atendimento pode incluir higienização, esfoliação adequada, extrações quando indicadas e máscara calmante. As etapas são ajustadas para priorizar conforto e cuidado individual.',
          'duracao' => '1h30min',
          'valor' => 'R$ 240,00',
          'preparo' => 'Informe uso de ácidos, medicamentos, alergias, procedimentos recentes e sensibilidades. Evite exposição solar intensa e esfoliação caseira nos dias próximos; a especialista fornecerá orientações após avaliar sua pele.',
        ),
        2 => 
        array (
          'nome' => 'Hidratação facial personalizada',
          'descricao' => 'Após identificar preferências e necessidades da pele, a especialista faz higienização e aplica produtos hidratantes compatíveis, com massagem facial suave quando apropriado. Pode proporcionar conforto e sensação de pele hidratada.',
          'duracao' => '1h',
          'valor' => 'R$ 180,00',
          'preparo' => 'Venha sem maquiagem pesada, se possível, e informe alergias ou produtos ativos em uso. Evite testar um cosmético novo imediatamente antes da sessão e siga as recomendações recebidas para sua rotina.',
        ),
        3 => 
        array (
          'nome' => 'Design de sobrancelhas',
          'descricao' => 'A especialista observa o formato natural e conversa sobre o resultado desejado antes de alinhar e remover pelos de forma cuidadosa. O desenho respeita as características individuais; tonalização pode ser avaliada separadamente.',
          'duracao' => '45min',
          'valor' => 'R$ 90,00',
          'preparo' => 'Se desejar preservar o formato atual, evite retirar pelos em casa antes da sessão. Informe sensibilidades, alergias e uso recente de produtos ou procedimentos na região. Evite atrito e maquiagem na área logo após.',
        ),
      ),
    ),
    5 => 
    array (
      'nome' => 'Unhas & Nail Design',
      'atendente' => 'Letícia',
      'whats' => '+5521991101005',
      'tel' => '+5521991101005',
      'procedimentos' => 
      array (
        1 => 
        array (
          'nome' => 'Manicure com spa das mãos',
          'descricao' => 'Inclui avaliação das unhas, modelagem, cuidado das cutículas conforme preferência, esmaltação e hidratação das mãos. O ritual de cuidado pode incluir esfoliação suave para uma experiência mais completa.',
          'duracao' => '1h',
          'valor' => 'R$ 100,00',
          'preparo' => 'Avise sobre alergias a esmaltes ou produtos e qualquer desconforto nas unhas. Não compartilhe instrumentos pessoais; a equipe utiliza materiais higienizados e descartáveis quando aplicável.',
        ),
        2 => 
        array (
          'nome' => 'Alongamento em gel',
          'descricao' => 'A profissional avalia as unhas naturais e o formato desejado, prepara a superfície e constrói o alongamento com gel curado em cabine apropriada. O acabamento é personalizado; manutenção periódica ajuda a preservar a estrutura.',
          'duracao' => '2h30min',
          'valor' => 'R$ 220,00',
          'preparo' => 'Informe sensibilidades e procedimentos anteriores. Não tente remover o gel em casa; agende manutenção ou remoção profissional e comunique qualquer descolamento ou desconforto.',
        ),
        3 => 
        array (
          'nome' => 'Pedicure spa',
          'descricao' => 'Cuidado dos pés que pode incluir higienização, modelagem das unhas, cuidado das cutículas, esfoliação suave e hidratação. A equipe adapta as etapas ao conforto e às condições observadas.',
          'duracao' => '1h15min',
          'valor' => 'R$ 130,00',
          'preparo' => 'Informe diabetes, alterações de sensibilidade, alergias, lesões ou condições nos pés antes do atendimento. Não é feita intervenção sobre lesões; nesses casos, a equipe pode recomendar avaliação de profissional de saúde.',
        ),
      ),
    ),
    6 => 
    array (
      'nome' => 'Dia da Noiva & Eventos',
      'atendente' => 'Fernanda',
      'whats' => '+5521991101006',
      'tel' => '+5521991101006',
      'procedimentos' => 
      array (
        1 => 
        array (
          'nome' => 'Prova de cabelo e maquiagem',
          'descricao' => 'Encontro de planejamento para conversar sobre o evento, testar referências de penteado e maquiagem e ajustar detalhes de acabamento. A prova ajuda a alinhar expectativas e registrar preferências para o dia, respeitando o estilo e o conforto da cliente.',
          'duracao' => '2h30min',
          'valor' => 'R$ 350,00',
          'preparo' => 'Traga referências visuais e informe horário, local e estilo do evento. Venha com a pele limpa e cabelos secos, salvo orientação diferente. Avise sobre alergias a cosméticos e produtos que costuma usar.',
        ),
        2 => 
        array (
          'nome' => 'Maquiagem para noiva ou evento',
          'descricao' => 'A profissional prepara a pele e cria uma maquiagem personalizada após conversar sobre estilo, horário e duração do evento. Os produtos e acabamentos são escolhidos considerando conforto, preferências e referências apresentadas.',
          'duracao' => '1h30min',
          'valor' => 'R$ 400,00',
          'preparo' => 'Compareça com a pele limpa e informe alergias, sensibilidades ou produtos em uso. Compartilhe referências e avise com antecedência sobre lentes de contato ou necessidades específicas.',
        ),
        3 => 
        array (
          'nome' => 'Penteado para evento',
          'descricao' => 'Após avaliar comprimento, textura e acessórios, a especialista prepara os fios e executa o penteado escolhido, ajustando fixação e acabamento ao evento. A prova pode ser recomendada para produções especiais.',
          'duracao' => '1h30min',
          'valor' => 'R$ 350,00',
          'preparo' => 'Traga o acessório que pretende usar e referências do penteado. Siga a orientação da equipe sobre lavagem e finalizadores; informe químicas recentes, sensibilidades e o horário em que precisa estar pronta.',
        ),
      ),
    ),
  ),
);
