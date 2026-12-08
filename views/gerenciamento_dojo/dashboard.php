<?php
// views/gerenciamento_dojo/dashboard.php
$total_entradas = $resumo_financeiro['entradas'];
$total_saidas = $resumo_financeiro['saidas'];
$saldo = $resumo_financeiro['saldo'];

// Comparativo com mês anterior
$mes_anterior = date("Y-m", strtotime($referencia . "-01 -1 month"));
$resumo_anterior = $financeiroModel->buscarResumoFinanceiroMes($mes_anterior);

$calcVariacao = function ($atual, $anterior) {
    if ($anterior == 0) {
        return $atual > 0 ? 100 : 0;
    }
    return round((($atual - $anterior) / abs($anterior)) * 100, 1);
};

$var_entradas = $calcVariacao($total_entradas, $resumo_anterior['entradas']);
$var_saidas = $calcVariacao($total_saidas, $resumo_anterior['saidas']);
$var_saldo = $calcVariacao($saldo, $resumo_anterior['saldo']);

// Série histórica dos últimos 6 meses para o gráfico
$chart_labels = [];
$chart_entradas = [];
$chart_saidas = [];
for ($i = 5; $i >= 0; $i--) {
    $ts = strtotime($referencia . "-01 -{$i} months");
    $ref_i = date("Y-m", $ts);
    $res_i = ($ref_i === $referencia) ? $resumo_financeiro : $financeiroModel->buscarResumoFinanceiroMes($ref_i);
    $chart_labels[] = date("m/Y", $ts);
    $chart_entradas[] = round((float)$res_i['entradas'], 2);
    $chart_saidas[] = round((float)$res_i['saidas'], 2);
}

$total_filiados_confirmados = $counts_alunos['adimplente'] + $counts_alunos['inadimplente'] + $counts_alunos['pausado'];
$taxa_adimplencia = ($total_filiados_confirmados > 0) ? round(($counts_alunos['adimplente'] / $total_filiados_confirmados) * 100, 1) : 100;
?>

<style>
  .dojo-kpi-link {
    text-decoration: none !important;
    color: inherit;
    display: block;
    height: 100%;
  }
  .dojo-kpi-link .card {
    cursor: pointer;
  }
</style>

<!-- Alerta de Contas a Pagar Vencidas / Próximas (7 dias) -->
<?php if (!empty($contas_vencendo)): ?>
  <div class="alert alert-warning border-0 shadow-sm rounded-lg mb-4 d-flex align-items-center justify-content-between flex-wrap">
    <div>
      <i class="fa-solid fa-bell text-warning mr-2"></i>
      <strong>Atenção aos Vencimentos:</strong> existem <strong><?php echo count($contas_vencendo); ?> conta(s)</strong> vencida(s) ou vencendo nos próximos 7 dias.
    </div>
    <a href="index.php?pagina=contas_pagar&referencia=<?php echo $referencia_url; ?>" class="btn btn-sm btn-warning font-weight-bold rounded-pill px-3 mt-2 mt-md-0">
      Ver Contas a Pagar
    </a>
  </div>
<?php endif; ?>

<!-- Cartões Financeiros da Instituição -->
<div class="row">
  <div class="col-lg-4 col-md-6 mb-4">
    <a href="index.php?pagina=financeiro&referencia=<?php echo $referencia_url; ?>" class="dojo-kpi-link">
      <div class="card border-0 shadow-sm rounded-lg bg-white h-100 border-left border-success" style="border-left-width: 4px !important;">
        <div class="card-body p-4 d-flex align-items-center">
          <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center mr-3 shadow-sm flex-shrink-0" style="width: 55px; height: 55px; font-size: 1.5rem;">
            <i class="fa-solid fa-arrow-trend-up"></i>
          </div>
          <div>
            <p class="text-secondary small font-weight-bold text-uppercase mb-1">Receitas da Instituição</p>
            <h3 class="font-weight-bold text-success mb-0">R$ <?php echo number_format($total_entradas, 2, ',', '.'); ?></h3>
            <small class="text-muted">
              <?php echo date("m/Y", strtotime($referencia . '-01')); ?>
              <span class="ml-1 font-weight-bold <?php echo $var_entradas >= 0 ? 'text-success' : 'text-danger'; ?>">
                (<?php echo ($var_entradas >= 0 ? '+' : '') . $var_entradas; ?>% vs mês ant.)
              </span>
            </small>
          </div>
        </div>
      </div>
    </a>
  </div>

  <div class="col-lg-4 col-md-6 mb-4">
    <a href="index.php?pagina=financeiro&referencia=<?php echo $referencia_url; ?>" class="dojo-kpi-link">
      <div class="card border-0 shadow-sm rounded-lg bg-white h-100 border-left border-danger" style="border-left-width: 4px !important;">
        <div class="card-body p-4 d-flex align-items-center">
          <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center mr-3 shadow-sm flex-shrink-0" style="width: 55px; height: 55px; font-size: 1.5rem;">
            <i class="fa-solid fa-arrow-trend-down"></i>
          </div>
          <div>
            <p class="text-secondary small font-weight-bold text-uppercase mb-1">Despesas Operacionais</p>
            <h3 class="font-weight-bold text-danger mb-0">R$ <?php echo number_format($total_saidas, 2, ',', '.'); ?></h3>
            <small class="text-muted">
              <?php echo date("m/Y", strtotime($referencia . '-01')); ?>
              <span class="ml-1 font-weight-bold <?php echo $var_saidas <= 0 ? 'text-success' : 'text-danger'; ?>">
                (<?php echo ($var_saidas >= 0 ? '+' : '') . $var_saidas; ?>% vs mês ant.)
              </span>
            </small>
          </div>
        </div>
      </div>
    </a>
  </div>

  <div class="col-lg-4 col-md-12 mb-4">
    <a href="index.php?pagina=financeiro&referencia=<?php echo $referencia_url; ?>" class="dojo-kpi-link">
      <div class="card border-0 shadow-sm rounded-lg bg-white h-100 border-left border-<?php echo $saldo >= 0 ? 'primary' : 'danger'; ?>" style="border-left-width: 4px !important;">
        <div class="card-body p-4 d-flex align-items-center">
          <div class="rounded-circle bg-<?php echo $saldo >= 0 ? 'primary' : 'danger'; ?> text-white d-flex align-items-center justify-content-center mr-3 shadow-sm flex-shrink-0" style="width: 55px; height: 55px; font-size: 1.5rem;">
            <i class="fa-solid fa-scale-balanced"></i>
          </div>
          <div>
            <p class="text-secondary small font-weight-bold text-uppercase mb-1">Saldo Líquido em Caixa</p>
            <h3 class="font-weight-bold text-<?php echo $saldo >= 0 ? 'primary' : 'danger'; ?> mb-0">R$ <?php echo number_format($saldo, 2, ',', '.'); ?></h3>
            <small class="text-muted">
              Resultado do período
              <span class="ml-1 font-weight-bold <?php echo $var_saldo >= 0 ? 'text-success' : 'text-danger'; ?>">
                (<?php echo ($var_saldo >= 0 ? '+' : '') . $var_saldo; ?>%)
              </span>
            </small>
          </div>
        </div>
      </div>
    </a>
  </div>
</div>

<!-- Previsão de Caixa do Mês (A Receber x A Pagar) -->
<?php $saldo_previsto = $saldo + $total_a_receber_mes - $total_a_pagar_mes; ?>
<div class="row mb-2">
  <div class="col-md-4 mb-3">
    <a href="index.php?pagina=mensalidades&referencia=<?php echo $referencia_url; ?>&filtro_pag=pendente" class="dojo-kpi-link">
      <div class="card border-0 shadow-sm rounded-lg bg-white h-100">
        <div class="card-body py-3 px-4 d-flex justify-content-between align-items-center">
          <div>
            <small class="text-secondary font-weight-bold text-uppercase d-block">A Receber no Mês (Previsto)</small>
            <h5 class="font-weight-bold text-info mb-0">R$ <?php echo number_format($total_a_receber_mes, 2, ',', '.'); ?></h5>
          </div>
          <i class="fa-solid fa-hand-holding-dollar text-info" style="font-size: 1.6rem; opacity: 0.35;"></i>
        </div>
      </div>
    </a>
  </div>
  <div class="col-md-4 mb-3">
    <a href="index.php?pagina=contas_pagar&referencia=<?php echo $referencia_url; ?>" class="dojo-kpi-link">
      <div class="card border-0 shadow-sm rounded-lg bg-white h-100">
        <div class="card-body py-3 px-4 d-flex justify-content-between align-items-center">
          <div>
            <small class="text-secondary font-weight-bold text-uppercase d-block">A Pagar no Mês (Pendente)</small>
            <h5 class="font-weight-bold text-warning mb-0">R$ <?php echo number_format($total_a_pagar_mes, 2, ',', '.'); ?></h5>
          </div>
          <i class="fa-solid fa-file-invoice text-warning" style="font-size: 1.6rem; opacity: 0.35;"></i>
        </div>
      </div>
    </a>
  </div>
  <div class="col-md-4 mb-3">
    <a href="index.php?pagina=relatorios&referencia=<?php echo $referencia_url; ?>" class="dojo-kpi-link">
      <div class="card border-0 shadow-sm rounded-lg bg-white h-100">
        <div class="card-body py-3 px-4 d-flex justify-content-between align-items-center">
          <div>
            <small class="text-secondary font-weight-bold text-uppercase d-block">Saldo Projetado do Mês</small>
            <h5 class="font-weight-bold <?php echo $saldo_previsto >= 0 ? 'text-primary' : 'text-danger'; ?> mb-0">R$ <?php echo number_format($saldo_previsto, 2, ',', '.'); ?></h5>
          </div>
          <i class="fa-solid fa-chart-line text-primary" style="font-size: 1.6rem; opacity: 0.35;"></i>
        </div>
      </div>
    </a>
  </div>
</div>

<!-- Cartões de Adimplência e Cursos Presenciais (Clicáveis) -->
<div class="row">
  <div class="col-lg-3 col-md-6 mb-4">
    <a href="index.php?pagina=alunos&referencia=<?php echo $referencia_url; ?>&filtro_status=adimplente" class="dojo-kpi-link">
      <div class="card border-0 shadow-sm rounded-lg bg-white h-100">
        <div class="card-body p-4 d-flex align-items-center justify-content-between">
          <div>
            <p class="text-secondary small font-weight-bold text-uppercase mb-1">Atletas Adimplentes</p>
            <h2 class="font-weight-bold text-success mb-0"><?php echo $counts_alunos['adimplente']; ?></h2>
            <small class="text-success font-weight-bold"><i class="fa-solid fa-circle-check mr-1"></i><?php echo $taxa_adimplencia; ?>% em dia</small>
          </div>
          <i class="fa-solid fa-user-check text-success" style="font-size: 2.3rem; opacity: 0.2;"></i>
        </div>
      </div>
    </a>
  </div>

  <div class="col-lg-3 col-md-6 mb-4">
    <a href="index.php?pagina=alunos&referencia=<?php echo $referencia_url; ?>&filtro_status=inadimplente" class="dojo-kpi-link">
      <div class="card border-0 shadow-sm rounded-lg bg-white h-100">
        <div class="card-body p-4 d-flex align-items-center justify-content-between">
          <div>
            <p class="text-secondary small font-weight-bold text-uppercase mb-1">Atletas Inadimplentes</p>
            <h2 class="font-weight-bold text-danger mb-0"><?php echo $counts_alunos['inadimplente']; ?></h2>
            <small class="text-danger font-weight-bold"><i class="fa-solid fa-circle-exclamation mr-1"></i>Com fatura atrasada</small>
          </div>
          <i class="fa-solid fa-user-xmark text-danger" style="font-size: 2.3rem; opacity: 0.2;"></i>
        </div>
      </div>
    </a>
  </div>

  <div class="col-lg-3 col-md-6 mb-4">
    <a href="index.php?pagina=alunos&referencia=<?php echo $referencia_url; ?>&filtro_status=pausado" class="dojo-kpi-link">
      <div class="card border-0 shadow-sm rounded-lg bg-white h-100">
        <div class="card-body p-4 d-flex align-items-center justify-content-between">
          <div>
            <p class="text-secondary small font-weight-bold text-uppercase mb-1">Filiados Pausados</p>
            <h2 class="font-weight-bold text-warning mb-0"><?php echo $counts_alunos['pausado']; ?></h2>
            <small class="text-muted">Isentos temporariamente</small>
          </div>
          <i class="fa-solid fa-user-slash text-warning" style="font-size: 2.3rem; opacity: 0.2;"></i>
        </div>
      </div>
    </a>
  </div>

  <div class="col-lg-3 col-md-6 mb-4">
    <a href="index.php?pagina=chamada&referencia=<?php echo $referencia_url; ?>" class="dojo-kpi-link">
      <div class="card border-0 shadow-sm rounded-lg bg-white h-100">
        <div class="card-body p-4 d-flex align-items-center justify-content-between">
          <div>
            <p class="text-secondary small font-weight-bold text-uppercase mb-1">Cursos Presenciais</p>
            <h2 class="font-weight-bold text-dark mb-0"><?php echo count($cursos_presenciais); ?></h2>
            <small class="text-muted"><i class="fa-solid fa-certificate mr-1 text-danger"></i>Certificação oficial</small>
          </div>
          <i class="fa-solid fa-chalkboard-user text-dark" style="font-size: 2.3rem; opacity: 0.2;"></i>
        </div>
      </div>
    </a>
  </div>
</div>

<!-- Bloco de Ações e Atalhos Rápidos da Instituição -->
<div class="card border-0 shadow-sm rounded-lg mb-4">
  <div class="card-body p-4">
    <h5 class="text-danger font-weight-bold mb-3">
      <i class="fa-solid fa-bolt mr-2"></i>Ações Rápidas de Gestão Institucional
    </h5>
    <div class="row">
      <div class="col-md-3 mb-2">
        <a href="index.php?pagina=cobrancas_stripe&referencia=<?php echo $referencia_url; ?>" class="btn btn-outline-danger btn-block rounded-pill font-weight-bold py-2 shadow-sm text-left">
          <i class="fa-solid fa-credit-card mr-2 text-danger"></i> Emitir Cobrança Stripe
        </a>
      </div>
      <div class="col-md-3 mb-2">
        <a href="index.php?pagina=chamada&referencia=<?php echo $referencia_url; ?>" class="btn btn-outline-dark btn-block rounded-pill font-weight-bold py-2 shadow-sm text-left">
          <i class="fa-solid fa-clipboard-user mr-2 text-primary"></i> Fazer Chamada de Curso
        </a>
      </div>
      <div class="col-md-3 mb-2">
        <a href="index.php?pagina=mensalidades&referencia=<?php echo $referencia_url; ?>" class="btn btn-outline-success btn-block rounded-pill font-weight-bold py-2 shadow-sm text-left">
          <i class="fa-solid fa-file-invoice-dollar mr-2 text-success"></i> Gerar Faturas do Mês
        </a>
      </div>
      <div class="col-md-3 mb-2">
        <a href="index.php?pagina=financeiro&referencia=<?php echo $referencia_url; ?>" class="btn btn-outline-secondary btn-block rounded-pill font-weight-bold py-2 shadow-sm text-left">
          <i class="fa-solid fa-plus-circle mr-2 text-warning"></i> Lançar Movimentação Caixa
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Gráfico Financeiro dos Últimos 6 Meses -->
<div class="card border-0 shadow-sm rounded-lg mb-4">
  <div class="card-body p-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap mb-3 border-bottom pb-2">
      <h5 class="text-dark font-weight-bold mb-0">
        <i class="fa-solid fa-chart-column mr-2 text-danger"></i>Evolução Financeira (Últimos 6 Meses)
      </h5>
      <a href="ajuda.php" class="small text-muted font-weight-bold">
        <i class="fa-solid fa-circle-question mr-1 text-danger"></i>Ver Manual dos Módulos
      </a>
    </div>
    <div style="position: relative; height: 280px; width: 100%;">
      <canvas id="graficoFinanceiroDojo"></canvas>
    </div>
  </div>
</div>

<script src="../../libs/chartjs/chart.umd.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var ctx = document.getElementById('graficoFinanceiroDojo');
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
          borderColor: '#28a745',
          borderWidth: 1,
          borderRadius: 6
        },
        {
          label: 'Despesas (R$)',
          data: <?php echo json_encode($chart_saidas); ?>,
          backgroundColor: 'rgba(217, 35, 45, 0.82)',
          borderColor: '#d9232d',
          borderWidth: 1,
          borderRadius: 6
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'top'
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              var val = context.parsed.y || 0;
              return context.dataset.label + ': R$ ' + val.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function(value) {
              return 'R$ ' + value.toLocaleString('pt-BR');
            }
          }
        }
      }
    }
  });
});
</script>
