<?php
use App\Core\Router;

$base = Router::getBasePath();
$secoes = [
    [
        'id' => 'acesso',
        'icone' => 'fa-right-to-bracket',
        'titulo' => 'Acesso e perfis',
        'passos' => [
            'Entre com o e-mail cadastrado e sua senha.',
            'As opções de cadastro e alteração variam de acordo com o perfil da conta.',
            'Para sair com segurança, use a opção Sair no menu lateral.'
        ]
    ],
    [
        'id' => 'inicio',
        'icone' => 'fa-house',
        'titulo' => 'Início e seleção do campeonato',
        'passos' => [
            'Na tela inicial, escolha um campeonato existente ou use Novo campeonato para iniciar outro evento.',
            'Depois de selecionar o campeonato, as etapas do menu lateral passam a abrir os dados daquele evento.',
            'Use o seletor Campeonato atual no menu para trocar de evento.'
        ]
    ],
    [
        'id' => 'campeonatos',
        'icone' => 'fa-trophy',
        'titulo' => 'Criar e configurar campeonatos',
        'passos' => [
            'Em Novo campeonato, preencha título, edição, local, cidade, datas, organizador, modalidades e data de referência de idade.',
            'Salve o cadastro e abra o campeonato para seguir pelas etapas do menu.',
            'Edite os dados ou o estado do evento apenas quando necessário; confira o status antes de operar inscrições, pesagem e lutas.'
        ]
    ],
    [
        'id' => 'categorias',
        'icone' => 'fa-layer-group',
        'titulo' => 'Categorias',
        'passos' => [
            'Abra Categorias pelo menu depois de selecionar o campeonato.',
            'Cadastre as divisões de competição conforme o regulamento: modalidade, nome, sexo, faixa etária, graduação e limites aplicáveis.',
            'Revise as categorias antes de receber inscrições; use o modelo padrão se estiver disponível e confira os dados importados.'
        ]
    ],
    [
        'id' => 'inscricoes',
        'icone' => 'fa-user-plus',
        'titulo' => 'Inscrição de atletas',
        'passos' => [
            'Abra Atletas inscritos e escolha a opção de nova inscrição.',
            'Pesquise o filiado pelo nome ou código, selecione a pessoa correta e escolha a categoria.',
            'Confira os dados e avisos de elegibilidade antes de confirmar.',
            'Consulte a lista de inscritos para acompanhar o status e use as ações disponíveis para atualizar uma inscrição quando autorizado.'
        ],
        'observacao' => 'Cadastros incompletos ou incompatíveis com os critérios da categoria podem impedir a inscrição.'
    ],
    [
        'id' => 'pesagem',
        'icone' => 'fa-weight-scale',
        'titulo' => 'Pesagem oficial',
        'passos' => [
            'Abra Pesagem e localize o atleta inscrito.',
            'Registre o peso aferido em quilogramas e confirme.',
            'Confira o resultado da pesagem e a situação de elegibilidade.',
            'Se a pesagem não for aprovada, use a opção de troca de categoria quando cabível e informe a justificativa solicitada.'
        ],
        'observacao' => 'Só avance para o sorteio depois de revisar as pendências e confirmar quem está apto.'
    ],
    [
        'id' => 'chaveamento',
        'icone' => 'fa-sitemap',
        'titulo' => 'Chaves e sorteios',
        'passos' => [
            'Abra Lutas/Chaves e escolha a categoria desejada.',
            'Confira o número de atletas liberados e use o comando de sorteio para gerar os confrontos.',
            'Abra a chave para conferir as rodadas e os resultados; use a opção de PDF para imprimir quando disponível.',
            'Refaça o sorteio somente se necessário, pois isso altera a distribuição dos confrontos.'
        ]
    ],
    [
        'id' => 'tatames',
        'icone' => 'fa-table-cells-large',
        'titulo' => 'Tatames, mesa e telão',
        'passos' => [
            'Abra Tatames e cadastre cada área de combate com número e nome.',
            'Na Mesa de Arbitragem, acompanhe a luta atual e a fila do tatame; abra a súmula da luta chamada para operá-la.',
            'Abra o Telão em uma segunda tela para exibir os atletas e as próximas lutas ao público.',
            'Use a ajuda disponível nessa tela caso precise rever as orientações do telão.'
        ]
    ],
    [
        'id' => 'kumite',
        'icone' => 'fa-hand-fist',
        'titulo' => 'Súmula de Kumite',
        'passos' => [
            'Abra a luta a partir da mesa do tatame e confira quem está nos lados Aka e Shiro.',
            'Inicie e controle o cronômetro pelos comandos da súmula.',
            'Registre os pontos e as ocorrências nos controles correspondentes e confira o placar após cada ação.',
            'Use os controles de penalidade, solo ou contagem protetora quando ocorrerem essas situações.',
            'Ao final, confira o vencedor e conclua a súmula para atualizar o andamento da chave.'
        ],
        'observacao' => 'Evite operar a mesma luta simultaneamente em mais de uma mesa.'
    ],
    [
        'id' => 'kata',
        'icone' => 'fa-user-ninja',
        'titulo' => 'Súmula de Kata',
        'passos' => [
            'Abra a categoria de Kata e selecione o atleta que será avaliado.',
            'Informe o nome do Kata e registre as notas nos campos dos árbitros.',
            'Salve e confira a média e a classificação exibidas.',
            'Se a categoria exigir desempate, registre a nova apresentação e suas notas pela ação própria.'
        ]
    ],
    [
        'id' => 'tameshiwari',
        'icone' => 'fa-hammer',
        'titulo' => 'Súmula de Tameshiwari',
        'passos' => [
            'Abra a categoria e selecione o atleta.',
            'Preencha os dados solicitados para cada técnica, incluindo quantidades declaradas e resultados.',
            'Registre falhas conforme as opções da tela e revise os valores antes de salvar.',
            'Confira o total e a classificação apresentados após o registro.'
        ]
    ],
    [
        'id' => 'resultados',
        'icone' => 'fa-medal',
        'titulo' => 'Resultados e homologação',
        'passos' => [
            'Abra Resultados após concluir as súmulas das categorias.',
            'Confira os pódios e as informações do quadro de medalhas.',
            'Um administrador deve homologar a categoria somente depois de validar o resultado oficial.',
            'Use a opção de retificação, se disponível, para corrigir um resultado e registre a justificativa pedida.'
        ]
    ],
    [
        'id' => 'mais-opcoes',
        'icone' => 'fa-ellipsis',
        'titulo' => 'Mais opções do campeonato',
        'passos' => [
            'Abra Mais opções no menu do campeonato para acessar ferramentas adicionais.',
            'Use Histórico de alterações para consultar os registros de auditoria.',
            'Use Certificados para consultar ou emitir documentos dos atletas.'
        ]
    ],
    [
        'id' => 'relatorios',
        'icone' => 'fa-file-pdf',
        'titulo' => 'Impressão de chaves e resultados',
        'passos' => [
            'Na visualização da chave, use Imprimir para gerar o PDF dos confrontos.',
            'Na página de resultados, use Imprimir medalhas para gerar o documento da classificação.',
            'Abra o arquivo gerado e confira o campeonato e os dados antes de imprimir ou compartilhar.'
        ]
    ],
    [
        'id' => 'certificados',
        'icone' => 'fa-certificate',
        'titulo' => 'Emissão de certificados',
        'passos' => [
            'Abra Certificados no campeonato encerrado.',
            'Gere o documento pela ação individual do atleta ou pela emissão em lote, quando disponível.',
            'Abra o PDF e confira os dados do titular antes de entregar.'
        ]
    ],
    [
        'id' => 'validacao-certificados',
        'icone' => 'fa-stamp',
        'titulo' => 'Validação de certificados',
        'passos' => [
            'Abra a página Validar Autenticidade de Certificado.',
            'Informe o código de autenticidade exibido no documento e envie a consulta.',
            'Confira se os dados retornados correspondem ao certificado apresentado.'
        ]
    ],
    [
        'id' => 'auditoria',
        'icone' => 'fa-clock-rotate-left',
        'titulo' => 'Histórico e auditoria',
        'passos' => [
            'Em Mais opções, acesse Histórico de alterações.',
            'Consulte os registros cronológicos do campeonato, incluindo operador, ação e detalhes disponíveis.',
            'Use o histórico para verificar alterações importantes e justificativas registradas.'
        ]
    ],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tutorial | Campeonatos Kenshydokan</title>
    <link rel="stylesheet" href="<?= $base ?>/assets/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="<?= $base ?>/assets/vendor/bootstrap/bootstrap.css">
    <link rel="stylesheet" href="<?= $base ?>/assets/css/app.css">
    <style>
        body.tutorial-page { background: #f4f6f9; color: #212529; }
        .tutorial-header { background: #161b22; color: #fff; border-bottom: 4px solid #dc2626; }
        .tutorial-section { scroll-margin-top: 1.5rem; }
        .tutorial-section .card-header { background: #fff; }
        .tutorial-nav { max-height: 60vh; overflow-y: auto; }
        @media (min-width: 992px) {
            .tutorial-nav { position: sticky; top: 1rem; max-height: calc(100vh - 2rem); }
        }
    </style>
</head>
<body class="tutorial-page">
<header class="tutorial-header py-4 mb-4">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <span class="badge bg-danger mb-2"><i class="fas fa-book-open me-1"></i> Guia do sistema</span>
            <h1 class="h2 fw-bold mb-1">Tutorial de Campeonatos</h1>
            <p class="mb-0 text-white-50">Orientações para organizar e operar cada etapa do evento.</p>
        </div>
        <a href="<?= htmlspecialchars($base . $returnPath, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-light"><i class="fas fa-arrow-left me-1"></i> Voltar ao sistema</a>
    </div>
</header>

<main class="container pb-5">
    <div class="row g-4">
        <aside class="col-lg-4 col-xl-3">
            <nav class="card shadow-sm tutorial-nav" aria-label="Seções do tutorial">
                <div class="card-header fw-bold"><i class="fas fa-list me-2 text-danger"></i>Neste tutorial</div>
                <div class="list-group list-group-flush">
                    <?php foreach ($secoes as $secao): ?>
                        <a class="list-group-item list-group-item-action" href="#<?= htmlspecialchars($secao['id'], ENT_QUOTES, 'UTF-8') ?>">
                            <i class="fas <?= htmlspecialchars($secao['icone'], ENT_QUOTES, 'UTF-8') ?> text-danger me-2" aria-hidden="true"></i>
                            <?= htmlspecialchars($secao['titulo'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </nav>
        </aside>

        <div class="col-lg-8 col-xl-9">
            <section class="card shadow-sm mb-4 tutorial-section" id="introducao">
                <div class="card-body p-4">
                    <h2 class="h4 fw-bold"><i class="fas fa-route text-danger me-2"></i>Fluxo recomendado</h2>
                    <p>Trabalhe o evento nesta ordem: crie o campeonato, configure as categorias, inscreva os atletas, conclua as pesagens, gere as chaves, opere as lutas nos tatames e, por fim, confira os resultados e emita os certificados.</p>
                    <p class="mb-0">Nas páginas do sistema, o ícone <i class="fas fa-circle-question text-danger" aria-hidden="true"></i> abre este tutorial no assunto relacionado à tela atual.</p>
                </div>
            </section>

            <?php foreach ($secoes as $secao): ?>
                <section class="card shadow-sm mb-3 tutorial-section" id="<?= htmlspecialchars($secao['id'], ENT_QUOTES, 'UTF-8') ?>">
                    <div class="card-header py-3">
                        <h2 class="h5 fw-bold mb-0">
                            <i class="fas <?= htmlspecialchars($secao['icone'], ENT_QUOTES, 'UTF-8') ?> text-danger me-2" aria-hidden="true"></i>
                            <?= htmlspecialchars($secao['titulo'], ENT_QUOTES, 'UTF-8') ?>
                        </h2>
                    </div>
                    <div class="card-body">
                        <ol class="mb-0">
                            <?php foreach ($secao['passos'] as $passo): ?>
                                <li class="mb-2"><?= htmlspecialchars($passo, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ol>
                        <?php if (!empty($secao['observacao'])): ?>
                            <p class="alert alert-info small mt-3 mb-0"><?= htmlspecialchars($secao['observacao'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<script src="<?= $base ?>/assets/vendor/bootstrap/jquery.js"></script>
<script src="<?= $base ?>/assets/vendor/bootstrap/bootstrap.js"></script>
</body>
</html>
