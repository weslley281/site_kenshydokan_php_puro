<?php
// views/gerenciamento_dojo/dashboard.php
$total_entradas = $resumo_financeiro['entradas'];
$total_saidas = $resumo_financeiro['saidas'];
$saldo = $resumo_financeiro['saldo'];

$total_filiados_confirmados = $counts_alunos['adimplente'] + $counts_alunos['inadimplente'] + $counts_alunos['pausado'];
$taxa_adimplencia = ($total_filiados_confirmados > 0) ? round(($counts_alunos['adimplente'] / $total_filiados_confirmados) * 100, 1) : 100;
?>

<!-- Cartões Financeiros da Instituição -->
<div class="row">
  <div class="col-lg-4 col-md-6 mb-4">
    <div class="card border-0 shadow-sm rounded-lg bg-white h-100 border-left border-success" style="border-left-width: 4px !important;">
      <div class="card-body p-4 d-flex align-items-center">
        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center mr-3 shadow-sm" style="width: 55px; height: 55px; font-size: 1.5rem;">
          <i class="fa-solid fa-arrow-trend-up"></i>
        </div>
        <div>
          <p class="text-secondary small font-weight-bold text-uppercase mb-1">Receitas da Instituição</p>
          <h3 class="font-weight-bold text-success mb-0">R$ <?php echo number_format($total_entradas, 2, ',', '.'); ?></h3>
          <small class="text-muted">Entradas em <?php echo date("m/Y", strtotime($referencia . '-01')); ?></small>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4 col-md-6 mb-4">
    <div class="card border-0 shadow-sm rounded-lg bg-white h-100 border-left border-danger" style="border-left-width: 4px !important;">
      <div class="card-body p-4 d-flex align-items-center">
        <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center mr-3 shadow-sm" style="width: 55px; height: 55px; font-size: 1.5rem;">
          <i class="fa-solid fa-arrow-trend-down"></i>
        </div>
        <div>
          <p class="text-secondary small font-weight-bold text-uppercase mb-1">Despesas Operacionais</p>
          <h3 class="font-weight-bold text-danger mb-0">R$ <?php echo number_format($total_saidas, 2, ',', '.'); ?></h3>
          <small class="text-muted">Saídas em <?php echo date("m/Y", strtotime($referencia . '-01')); ?></small>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4 col-md-12 mb-4">
    <div class="card border-0 shadow-sm rounded-lg bg-white h-100 border-left border-<?php echo $saldo >= 0 ? 'primary' : 'danger'; ?>" style="border-left-width: 4px !important;">
      <div class="card-body p-4 d-flex align-items-center">
        <div class="rounded-circle bg-<?php echo $saldo >= 0 ? 'primary' : 'danger'; ?> text-white d-flex align-items-center justify-content-center mr-3 shadow-sm" style="width: 55px; height: 55px; font-size: 1.5rem;">
          <i class="fa-solid fa-scale-balanced"></i>
        </div>
        <div>
          <p class="text-secondary small font-weight-bold text-uppercase mb-1">Saldo Líquido em Caixa</p>
          <h3 class="font-weight-bold text-<?php echo $saldo >= 0 ? 'primary' : 'danger'; ?> mb-0">R$ <?php echo number_format($saldo, 2, ',', '.'); ?></h3>
          <small class="text-muted">Resultado financeiro do período</small>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Cartões de Adimplência e Cursos Presenciais -->
<div class="row">
  <div class="col-lg-3 col-md-6 mb-4">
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
  </div>

  <div class="col-lg-3 col-md-6 mb-4">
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
  </div>

  <div class="col-lg-3 col-md-6 mb-4">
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
  </div>

  <div class="col-lg-3 col-md-6 mb-4">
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
        <a href="index.php?pagina=cobrancas_stripe" class="btn btn-outline-danger btn-block rounded-pill font-weight-bold py-2 shadow-sm text-left">
          <i class="fa-solid fa-credit-card mr-2 text-danger"></i> Emitir Cobrança Stripe
        </a>
      </div>
      <div class="col-md-3 mb-2">
        <a href="index.php?pagina=chamada" class="btn btn-outline-dark btn-block rounded-pill font-weight-bold py-2 shadow-sm text-left">
          <i class="fa-solid fa-clipboard-user mr-2 text-primary"></i> Fazer Chamada de Curso
        </a>
      </div>
      <div class="col-md-3 mb-2">
        <a href="index.php?pagina=mensalidades&referencia=<?php echo $referencia; ?>" class="btn btn-outline-success btn-block rounded-pill font-weight-bold py-2 shadow-sm text-left">
          <i class="fa-solid fa-file-invoice-dollar mr-2 text-success"></i> Gerar Faturas do Mês
        </a>
      </div>
      <div class="col-md-3 mb-2">
        <a href="index.php?pagina=financeiro&referencia=<?php echo $referencia; ?>" class="btn btn-outline-secondary btn-block rounded-pill font-weight-bold py-2 shadow-sm text-left">
          <i class="fa-solid fa-plus-circle mr-2 text-warning"></i> Lançar Movimentação Caixa
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Guia dos Módulos Institucionais -->
<div class="card border-0 shadow-sm rounded-lg mb-4">
  <div class="card-body p-4">
    <h5 class="text-dark font-weight-bold mb-3 border-bottom pb-2">
      <i class="fa-solid fa-sitemap mr-2 text-danger"></i>Módulos de Gestão Kenshydokan / WKKA
    </h5>
    <div class="row mt-3">
      <div class="col-md-4 mb-3">
        <h6 class="font-weight-bold text-dark"><i class="fa-solid fa-chalkboard-teacher text-danger mr-2"></i>1. Cursos Presenciais da Instituição</h6>
        <p class="text-muted small">Crie workshops, cursos técnicos e de arbitragem com definição de carga horária e total de aulas. Somente o administrador inscreve filiados. O encerramento do curso gera automaticamente o certificado via FPDF para todos os inscritos que atingirem 70% ou mais de presença.</p>
      </div>
      <div class="col-md-4 mb-3">
        <h6 class="font-weight-bold text-dark"><i class="fa-solid fa-id-badge text-danger mr-2"></i>2. Adimplência & Cobrança de Filiados</h6>
        <p class="text-muted small">Acompanhe a situação de cada atleta filiado, dojo de origem, graduação e contatos. Gere faturas mensais/anuais em lote e emita cobranças diretas por link do Stripe com envio no WhatsApp com 1 clique.</p>
      </div>
      <div class="col-md-4 mb-3">
        <h6 class="font-weight-bold text-dark"><i class="fa-solid fa-wallet text-danger mr-2"></i>3. Livro Caixa Institucional</h6>
        <p class="text-muted small">Gerencie as receitas de cursos, exames, anuidades e eventos, bem como despesas da sede, tatames e material para acompanhamento do saldo líquido em tempo real.</p>
      </div>
    </div>
  </div>
</div>
