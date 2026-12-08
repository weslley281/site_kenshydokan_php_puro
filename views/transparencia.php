<?php
// views/transparencia.php
$pageTitle = "Portal da Transparência | Prestação de Contas Kenshydokan";
$pageDescription = "Acompanhe publicamente os demonstrativos operacionais, receitas, despesas, comprovantes e projetos do Instituto Kenshydokan.";
include_once __DIR__ . "/menu.php";
include_once __DIR__ . "/../models/dojoFinanceiroModel.php";

$financeiroModel = new DojoFinanceiroModel();

// Validação e sanitização dos filtros
$ano_atual = (int)date("Y");
$ano_selecionado = isset($_GET['ano']) ? (int)$_GET['ano'] : $ano_atual;
if ($ano_selecionado < 2020 || $ano_selecionado > $ano_atual + 1) {
    $ano_selecionado = $ano_atual;
}

$mes_raw = $_GET['mes'] ?? date("Y-m");
$mes_selecionado = preg_match('/^\d{4}-\d{2}$/', $mes_raw) ? $mes_raw : date("Y-m");
if ((int)substr($mes_selecionado, 0, 4) !== $ano_selecionado) {
    $mes_selecionado = $ano_selecionado . '-' . date("m");
}

$abas_permitidas = ['mensal', 'anual', 'dre'];
$aba_ativa = (isset($_GET['aba']) && in_array($_GET['aba'], $abas_permitidas, true)) ? $_GET['aba'] : 'mensal';

// Dados públicos (excluindo mensalidades individuais de alunos para privacidade)
$resumo_mes = $financeiroModel->buscarResumoFinanceiroMes($mes_selecionado, true);
$movimentacoes = $financeiroModel->buscarMovimentacoesMes($mes_selecionado, true);
$resumo_anual = $financeiroModel->buscarResumoAnual($ano_selecionado, true);
$dre_anual_raw = $financeiroModel->buscarResumoPorCategoriaAno($ano_selecionado, true);
$centros_custo = $financeiroModel->buscarResumoPorCentroCusto($ano_selecionado, true);

// Tradução amigável de categorias
$cat_labels = [
    'mensalidade' => 'Anuidade / Filiação',
    'curso_presencial' => 'Curso Presencial',
    'exame_faixa' => 'Exame de Faixa',
    'campeonato' => 'Campeonato',
    'aluguel' => 'Sede / Aluguel',
    'luz' => 'Água / Luz / Internet',
    'equipamentos' => 'Tatames / Materiais',
    'honorarios' => 'Professores / Diárias',
    'doacao' => 'Doação / Patrocínio',
    'outros' => 'Outras Movimentações'
];

$nomes_meses = [
    '01' => 'Jan', '02' => 'Fev', '03' => 'Mar', '04' => 'Abr',
    '05' => 'Mai', '06' => 'Jun', '07' => 'Jul', '08' => 'Ago',
    '09' => 'Set', '10' => 'Out', '11' => 'Nov', '12' => 'Dez'
];
$nomes_meses_full = [
    '01' => 'Janeiro', '02' => 'Fevereiro', '03' => 'Março', '04' => 'Abril',
    '05' => 'Maio', '06' => 'Junho', '07' => 'Julho', '08' => 'Agosto',
    '09' => 'Setembro', '10' => 'Outubro', '11' => 'Novembro', '12' => 'Dezembro'
];

$total_entradas_ano = 0.0;
$total_saidas_ano = 0.0;
$dados_meses = [];
$chart_labels = [];
$chart_entradas = [];
$chart_saidas = [];

for ($m = 1; $m <= 12; $m++) {
    $mp = str_pad((string)$m, 2, '0', STR_PAD_LEFT);
    $chave = $ano_selecionado . '-' . $mp;
    $dados_meses[$chave] = [
        'nome' => $nomes_meses_full[$mp],
        'sigla' => $nomes_meses[$mp],
        'entradas' => 0.0,
        'saidas' => 0.0,
        'saldo' => 0.0
    ];
}

foreach ($resumo_anual as $r) {
    $c = $r['mes_ref'];
    if (isset($dados_meses[$c])) {
        $e = (float)$r['entradas'];
        $s = (float)$r['saidas'];
        $dados_meses[$c]['entradas'] = $e;
        $dados_meses[$c]['saidas'] = $s;
        $dados_meses[$c]['saldo'] = $e - $s;
        $total_entradas_ano += $e;
        $total_saidas_ano += $s;
    }
}
$saldo_ano = $total_entradas_ano - $total_saidas_ano;

foreach ($dados_meses as $dm) {
    $chart_labels[] = $dm['sigla'];
    $chart_entradas[] = round($dm['entradas'], 2);
    $chart_saidas[] = round($dm['saidas'], 2);
}

// Agrupa DRE Anual
$dre_rec = [];
$dre_desp = [];
foreach ($dre_anual_raw as $row) {
    $nome = $cat_labels[$row['categoria']] ?? ucfirst($row['categoria']);
    $val = (float)$row['total'];
    if (strtolower($row['tipo']) === 'entrada') {
        $dre_rec[$nome] = ($dre_rec[$nome] ?? 0) + $val;
    } else {
        $dre_desp[$nome] = ($dre_desp[$nome] ?? 0) + $val;
    }
}

$mes_url = urlencode($mes_selecionado);
?>

<style>
.transp-nav-pills {
    border-radius: 50rem;
}
@media (max-width: 767.98px) {
    .transp-nav-pills {
        border-radius: 14px !important;
        flex-direction: column;
    }
    .transp-nav-pills .nav-link {
        border-radius: 10px !important;
    }
}
</style>

<!-- Hero Banner Padronizado -->
<section class="blog-hero text-center text-white">
    <div class="container position-relative">
        <span class="blog-hero-badge">Instituto Kenshydokan • Prestação de Contas</span>
        <div>
            <h1 class="display-4 font-weight-bold mb-3 hero-title">Portal da Transparência</h1>
        </div>
        <p class="lead hero-subtitle mb-0">
            Acompanhe publicamente as receitas, despesas, comprovantes e resultados por projeto do Instituto Kenshydokan.
        </p>
    </div>
</section>

<div class="container my-5">
    <!-- Navegação por Abas -->
    <ul class="nav nav-pills nav-fill mb-4 p-1 bg-white shadow-sm border transp-nav-pills" style="gap: 6px;">
        <li class="nav-item">
            <a class="nav-link rounded-pill font-weight-bold text-nowrap <?php echo ($aba_ativa === 'mensal') ? 'active bg-danger text-white' : 'text-secondary'; ?>" href="?aba=mensal&mes=<?php echo $mes_url; ?>&ano=<?php echo $ano_selecionado; ?>">
                <i class="fa-solid fa-calendar-days mr-1"></i> Demonstrativo Mensal
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill font-weight-bold text-nowrap <?php echo ($aba_ativa === 'anual') ? 'active bg-danger text-white' : 'text-secondary'; ?>" href="?aba=anual&mes=<?php echo $mes_url; ?>&ano=<?php echo $ano_selecionado; ?>">
                <i class="fa-solid fa-chart-column mr-1"></i> Demonstrativo Anual
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill font-weight-bold text-nowrap <?php echo ($aba_ativa === 'dre') ? 'active bg-danger text-white' : 'text-secondary'; ?>" href="?aba=dre&mes=<?php echo $mes_url; ?>&ano=<?php echo $ano_selecionado; ?>">
                <i class="fa-solid fa-diagram-project mr-1"></i> DRE & Projetos (<?php echo $ano_selecionado; ?>)
            </a>
        </li>
    </ul>

    <?php if ($aba_ativa === 'mensal'): ?>
        <!-- Cartões de Resumo Mensal -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm rounded-lg bg-white h-100 border-left border-success" style="border-left-width: 5px !important;">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-secondary small font-weight-bold text-uppercase mb-1 d-block">Receitas (Entradas)</span>
                            <h3 class="font-weight-bold text-success mb-0">R$ <?php echo number_format($resumo_mes['entradas'], 2, ',', '.'); ?></h3>
                            <small class="text-muted">Período: <?php echo date("m/Y", strtotime($mes_selecionado . '-01')); ?></small>
                        </div>
                        <i class="fa-solid fa-arrow-trend-up text-success" style="font-size: 2rem; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm rounded-lg bg-white h-100 border-left border-danger" style="border-left-width: 5px !important;">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-secondary small font-weight-bold text-uppercase mb-1 d-block">Despesas (Saídas)</span>
                            <h3 class="font-weight-bold text-danger mb-0">R$ <?php echo number_format($resumo_mes['saidas'], 2, ',', '.'); ?></h3>
                            <small class="text-muted">Período: <?php echo date("m/Y", strtotime($mes_selecionado . '-01')); ?></small>
                        </div>
                        <i class="fa-solid fa-arrow-trend-down text-danger" style="font-size: 2rem; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <?php $saldo_pos = $resumo_mes['saldo'] >= 0; ?>
                <div class="card border-0 shadow-sm rounded-lg bg-white h-100 border-left border-<?php echo $saldo_pos ? 'primary' : 'warning'; ?>" style="border-left-width: 5px !important;">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-secondary small font-weight-bold text-uppercase mb-1 d-block">Saldo Líquido</span>
                            <h3 class="font-weight-bold text-<?php echo $saldo_pos ? 'primary' : 'warning'; ?> mb-0">R$ <?php echo number_format($resumo_mes['saldo'], 2, ',', '.'); ?></h3>
                            <small class="text-muted">Período: <?php echo date("m/Y", strtotime($mes_selecionado . '-01')); ?></small>
                        </div>
                        <i class="fa-solid fa-scale-balanced text-<?php echo $saldo_pos ? 'primary' : 'warning'; ?>" style="font-size: 2rem; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Proporção Operacional -->
        <?php
        $total_fluxo = $resumo_mes['entradas'] + $resumo_mes['saidas'];
        $perc_entradas = $total_fluxo > 0 ? ($resumo_mes['entradas'] / $total_fluxo) * 100 : 0;
        $perc_saidas = $total_fluxo > 0 ? ($resumo_mes['saidas'] / $total_fluxo) * 100 : 0;
        ?>
        <div class="card border-0 shadow-sm rounded-lg bg-white mb-4">
            <div class="card-body p-4">
                <h6 class="font-weight-bold text-dark mb-3"><i class="fa-solid fa-chart-pie mr-2 text-danger"></i>Proporção Operacional (Entradas vs Saídas)</h6>
                <?php if ($total_fluxo > 0): ?>
                    <div class="progress rounded-pill" style="height: 24px;">
                        <div class="progress-bar bg-success font-weight-bold small" role="progressbar" style="width: <?php echo $perc_entradas; ?>%;">
                            <?php echo number_format($perc_entradas, 1); ?>% Receitas
                        </div>
                        <div class="progress-bar bg-danger font-weight-bold small" role="progressbar" style="width: <?php echo $perc_saidas; ?>%;">
                            <?php echo number_format($perc_saidas, 1); ?>% Despesas
                        </div>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0 small"><i class="fa-solid fa-circle-info mr-2"></i>Nenhuma movimentação registrada no mês selecionado.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tabela Detalhada do Livro Caixa -->
        <div class="card border-0 shadow-sm rounded-lg bg-white">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap mb-4" style="gap: 15px;">
                    <h5 class="text-danger font-weight-bold mb-0">
                        <i class="fa-solid fa-list-check mr-2"></i>Detalhamento do Livro Caixa
                    </h5>
                    <form method="get" action="" class="form-inline bg-light p-2 rounded-pill border">
                        <input type="hidden" name="aba" value="mensal">
                        <label for="mes" class="mr-2 ml-1 text-secondary small font-weight-bold text-uppercase">Mês:</label>
                        <input type="month" id="mes" name="mes" value="<?php echo htmlspecialchars($mes_selecionado); ?>" class="form-control form-control-sm bg-white border-0 rounded-pill px-3" onchange="this.form.submit()">
                    </form>
                </div>

                <div class="table-responsive">
                    <table id="tabelaTransparencia" class="table table-hover align-middle" width="100%" cellspacing="0">
                        <thead>
                            <tr class="text-secondary small font-weight-bold border-bottom">
                                <th>Data</th>
                                <th>Descrição</th>
                                <th>Categoria</th>
                                <th>Projeto / Centro</th>
                                <th class="text-center">Tipo</th>
                                <th class="text-right">Valor</th>
                                <th class="text-center">Comprovante</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($movimentacoes)): ?>
                                <?php foreach ($movimentacoes as $mov):
                                    $cat_nome = $cat_labels[$mov['categoria'] ?? 'outros'] ?? ucfirst($mov['categoria'] ?? 'Outros');
                                    $centro = !empty($mov['centro_custo']) ? $mov['centro_custo'] : 'Institucional Geral';
                                ?>
                                    <tr>
                                        <td class="align-middle small font-weight-bold text-secondary text-nowrap">
                                            <?php echo date("d/m/Y", strtotime($mov['data_movimentacao'])); ?>
                                        </td>
                                        <td class="align-middle font-weight-bold text-dark">
                                            <?php echo htmlspecialchars($mov['descricao']); ?>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge badge-light text-secondary border px-2 py-1 small">
                                                <?php echo htmlspecialchars($cat_nome); ?>
                                            </span>
                                        </td>
                                        <td class="align-middle small text-muted">
                                            <?php echo htmlspecialchars($centro); ?>
                                        </td>
                                        <td class="align-middle text-center">
                                            <?php if ($mov['tipo'] === 'entrada'): ?>
                                                <span class="badge badge-success text-uppercase px-2 py-1" style="font-size: 0.7rem;">Receita</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger text-uppercase px-2 py-1" style="font-size: 0.7rem;">Despesa</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="align-middle text-right font-weight-bold text-nowrap <?php echo $mov['tipo'] === 'entrada' ? 'text-success' : 'text-danger'; ?>">
                                            <?php echo ($mov['tipo'] === 'entrada' ? '+ ' : '- ') . 'R$ ' . number_format((float)$mov['valor'], 2, ',', '.'); ?>
                                        </td>
                                        <td class="align-middle text-center">
                                            <?php if (!empty($mov['comprovante'])): ?>
                                                <a href="../<?php echo htmlspecialchars($mov['comprovante']); ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0" title="Visualizar Comprovante">
                                                    <i class="fa-solid fa-paperclip mr-1"></i>Ver
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">--</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Nenhuma movimentação pública registrada neste mês.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php elseif ($aba_ativa === 'anual'): ?>
        <!-- Filtro de Ano -->
        <div class="d-flex justify-content-end mb-3">
            <form method="get" action="" class="form-inline bg-white p-2 rounded-pill shadow-sm border">
                <input type="hidden" name="aba" value="anual">
                <label for="anoSelect" class="mr-2 ml-2 text-secondary small font-weight-bold text-uppercase">Ano-Base:</label>
                <select id="anoSelect" name="ano" class="form-control form-control-sm bg-light border-0 rounded-pill px-3 font-weight-bold" onchange="this.form.submit()">
                    <?php for ($a = $ano_atual; $a >= 2023; $a--): ?>
                        <option value="<?php echo $a; ?>" <?php echo ($a === $ano_selecionado) ? 'selected' : ''; ?>><?php echo $a; ?></option>
                    <?php endfor; ?>
                </select>
            </form>
        </div>

        <!-- Cartões Anuais -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm rounded-lg bg-white h-100 border-left border-success" style="border-left-width: 5px !important;">
                    <div class="card-body p-4">
                        <span class="text-secondary small font-weight-bold text-uppercase d-block mb-1">Receitas em <?php echo $ano_selecionado; ?></span>
                        <h3 class="font-weight-bold text-success mb-0">R$ <?php echo number_format($total_entradas_ano, 2, ',', '.'); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm rounded-lg bg-white h-100 border-left border-danger" style="border-left-width: 5px !important;">
                    <div class="card-body p-4">
                        <span class="text-secondary small font-weight-bold text-uppercase d-block mb-1">Despesas em <?php echo $ano_selecionado; ?></span>
                        <h3 class="font-weight-bold text-danger mb-0">R$ <?php echo number_format($total_saidas_ano, 2, ',', '.'); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm rounded-lg bg-white h-100 border-left border-<?php echo $saldo_ano >= 0 ? 'primary' : 'warning'; ?>" style="border-left-width: 5px !important;">
                    <div class="card-body p-4">
                        <span class="text-secondary small font-weight-bold text-uppercase d-block mb-1">Saldo Acumulado <?php echo $ano_selecionado; ?></span>
                        <h3 class="font-weight-bold text-<?php echo $saldo_ano >= 0 ? 'primary' : 'warning'; ?> mb-0">R$ <?php echo number_format($saldo_ano, 2, ',', '.'); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfico Anual Chart.js -->
        <div class="card border-0 shadow-sm rounded-lg bg-white mb-4">
            <div class="card-body p-4">
                <h5 class="text-dark font-weight-bold mb-3">
                    <i class="fa-solid fa-chart-column mr-2 text-danger"></i>Evolução Mensal (<?php echo $ano_selecionado; ?>)
                </h5>
                <div style="position: relative; height: 290px; width: 100%;">
                    <canvas id="graficoTransparenciaAnual"></canvas>
                </div>
            </div>
        </div>

        <!-- Tabela Mês a Mês -->
        <div class="card border-0 shadow-sm rounded-lg bg-white">
            <div class="card-body p-4">
                <h5 class="text-danger font-weight-bold mb-3"><i class="fa-solid fa-table mr-2"></i>Resumo Mês a Mês (<?php echo $ano_selecionado; ?>)</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="text-secondary small font-weight-bold border-bottom">
                                <th>Mês</th>
                                <th class="text-right">Receitas</th>
                                <th class="text-right">Despesas</th>
                                <th class="text-right">Saldo</th>
                                <th class="text-center">Detalhes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dados_meses as $chave => $dm): ?>
                                <tr>
                                    <td class="font-weight-bold text-dark"><?php echo $dm['nome']; ?></td>
                                    <td class="text-right text-success font-weight-bold">R$ <?php echo number_format($dm['entradas'], 2, ',', '.'); ?></td>
                                    <td class="text-right text-danger font-weight-bold">R$ <?php echo number_format($dm['saidas'], 2, ',', '.'); ?></td>
                                    <td class="text-right font-weight-bold <?php echo $dm['saldo'] >= 0 ? 'text-primary' : 'text-danger'; ?>">
                                        R$ <?php echo number_format($dm['saldo'], 2, ',', '.'); ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="?aba=mensal&mes=<?php echo urlencode($chave); ?>&ano=<?php echo $ano_selecionado; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                            Ver Mês
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script src="../libs/chartjs/chart.umd.js"></script>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var ctx = document.getElementById('graficoTransparenciaAnual');
            if (!ctx || typeof Chart === 'undefined') return;
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($chart_labels); ?>,
                    datasets: [
                        {
                            label: 'Receitas (R$)',
                            data: <?php echo json_encode($chart_entradas); ?>,
                            backgroundColor: 'rgba(40, 167, 69, 0.82)',
                            borderRadius: 6
                        },
                        {
                            label: 'Despesas (R$)',
                            data: <?php echo json_encode($chart_saidas); ?>,
                            backgroundColor: 'rgba(217, 35, 45, 0.82)',
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(v) { return 'R$ ' + v.toLocaleString('pt-BR'); }
                            }
                        }
                    }
                }
            });
        });
        </script>

    <?php else: ?>
        <!-- Aba DRE & Centros de Custo -->
        <div class="d-flex justify-content-end mb-3">
            <form method="get" action="" class="form-inline bg-white p-2 rounded-pill shadow-sm border">
                <input type="hidden" name="aba" value="dre">
                <label for="anoDre" class="mr-2 ml-2 text-secondary small font-weight-bold text-uppercase">Ano-Base:</label>
                <select id="anoDre" name="ano" class="form-control form-control-sm bg-light border-0 rounded-pill px-3 font-weight-bold" onchange="this.form.submit()">
                    <?php for ($a = $ano_atual; $a >= 2023; $a--): ?>
                        <option value="<?php echo $a; ?>" <?php echo ($a === $ano_selecionado) ? 'selected' : ''; ?>><?php echo $a; ?></option>
                    <?php endfor; ?>
                </select>
            </form>
        </div>

        <div class="row mb-4">
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm rounded-lg h-100">
                    <div class="card-body p-4">
                        <h5 class="text-success font-weight-bold mb-3 border-bottom pb-2">
                            <i class="fa-solid fa-arrow-trend-up mr-2"></i>Receitas por Categoria (<?php echo $ano_selecionado; ?>)
                        </h5>
                        <ul class="list-group list-group-flush">
                            <?php if (!empty($dre_rec)): foreach ($dre_rec as $cat => $val): ?>
                                <li class="list-group-item d-flex justify-content-between px-0 border-0 py-2">
                                    <span class="font-weight-bold text-dark"><?php echo htmlspecialchars($cat); ?></span>
                                    <strong class="text-success">+ R$ <?php echo number_format($val, 2, ',', '.'); ?></strong>
                                </li>
                            <?php endforeach; else: ?>
                                <li class="list-group-item px-0 border-0 text-muted small">Sem receitas registradas neste ano.</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm rounded-lg h-100">
                    <div class="card-body p-4">
                        <h5 class="text-danger font-weight-bold mb-3 border-bottom pb-2">
                            <i class="fa-solid fa-arrow-trend-down mr-2"></i>Despesas por Categoria (<?php echo $ano_selecionado; ?>)
                        </h5>
                        <ul class="list-group list-group-flush">
                            <?php if (!empty($dre_desp)): foreach ($dre_desp as $cat => $val): ?>
                                <li class="list-group-item d-flex justify-content-between px-0 border-0 py-2">
                                    <span class="font-weight-bold text-dark"><?php echo htmlspecialchars($cat); ?></span>
                                    <strong class="text-danger">- R$ <?php echo number_format($val, 2, ',', '.'); ?></strong>
                                </li>
                            <?php endforeach; else: ?>
                                <li class="list-group-item px-0 border-0 text-muted small">Sem despesas registradas neste ano.</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resultado por Projeto / Centro de Custo -->
        <div class="card border-0 shadow-sm rounded-lg bg-white">
            <div class="card-body p-4">
                <h5 class="text-dark font-weight-bold mb-1">
                    <i class="fa-solid fa-diagram-project mr-2 text-danger"></i>Prestação de Contas por Projeto / Evento (<?php echo $ano_selecionado; ?>)
                </h5>
                <p class="text-muted small mb-3">Acompanhe o saldo isolado de campeonatos, cursos, exames e manutenção da sede.</p>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="text-secondary small font-weight-bold border-bottom">
                                <th>Projeto / Centro de Custo</th>
                                <th class="text-center">Lançamentos</th>
                                <th class="text-right">Receitas</th>
                                <th class="text-right">Despesas</th>
                                <th class="text-right">Resultado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($centros_custo)): foreach ($centros_custo as $cc):
                                $res_cc = (float)$cc['entradas'] - (float)$cc['saidas'];
                            ?>
                                <tr>
                                    <td class="font-weight-bold text-dark"><?php echo htmlspecialchars($cc['centro_custo']); ?></td>
                                    <td class="text-center text-muted small"><?php echo (int)$cc['qtd_lancamentos']; ?></td>
                                    <td class="text-right text-success font-weight-bold">R$ <?php echo number_format((float)$cc['entradas'], 2, ',', '.'); ?></td>
                                    <td class="text-right text-danger font-weight-bold">R$ <?php echo number_format((float)$cc['saidas'], 2, ',', '.'); ?></td>
                                    <td class="text-right font-weight-bold <?php echo $res_cc >= 0 ? 'text-primary' : 'text-danger'; ?>">
                                        R$ <?php echo number_format($res_cc, 2, ',', '.'); ?>
                                    </td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="5" class="text-center text-muted py-4">Nenhum lançamento registrado neste ano.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
include_once __DIR__ . "/rodape.php";
?>
