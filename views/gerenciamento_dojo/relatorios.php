<?php
// views/gerenciamento_dojo/relatorios.php
$ano_ref = (int)substr($referencia, 0, 4);
$dre_mes = $financeiroModel->buscarResumoPorCategoriaMes($referencia);
$dre_ano = $financeiroModel->buscarResumoPorCategoriaAno($ano_ref);
$centros_custo = $financeiroModel->buscarResumoPorCentroCusto($ano_ref);
$resumo_dojos = $financeiroModel->buscarResumoPorDojo($ano_ref);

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

$agruparDRE = function ($rows) use ($cat_labels) {
    $rec = [];
    $desp = [];
    $tot_rec = 0;
    $tot_desp = 0;
    foreach ($rows as $r) {
        $nome = $cat_labels[$r['categoria']] ?? ucfirst($r['categoria']);
        $val = (float)$r['total'];
        if (strtolower($r['tipo']) === 'entrada') {
            $rec[$nome] = ($rec[$nome] ?? 0) + $val;
            $tot_rec += $val;
        } else {
            $desp[$nome] = ($desp[$nome] ?? 0) + $val;
            $tot_desp += $val;
        }
    }
    return ['receitas' => $rec, 'despesas' => $desp, 'tot_rec' => $tot_rec, 'tot_desp' => $tot_desp, 'saldo' => $tot_rec - $tot_desp];
};

$dre_m = $agruparDRE($dre_mes);
$dre_a = $agruparDRE($dre_ano);
?>

<!-- DRE Simplificado (Mensal e Anual) -->
<div class="row">
  <div class="col-lg-6 mb-4">
    <div class="card border-0 shadow-sm rounded-lg h-100">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
          <h5 class="text-danger font-weight-bold mb-0"><i class="fa-solid fa-file-contract mr-2"></i>DRE Mensal (<?php echo date("m/Y", strtotime($referencia . '-01')); ?>)</h5>
          <a href="../../controllers/exportar_financeiro.php?formato=pdf&referencia=<?php echo urlencode($referencia); ?>" target="_blank" class="btn btn-sm btn-outline-danger rounded-pill font-weight-bold">
            <i class="fa-solid fa-file-pdf mr-1"></i> PDF
          </a>
        </div>

        <h6 class="text-success font-weight-bold small text-uppercase">Receitas por Categoria</h6>
        <ul class="list-group list-group-flush mb-3">
          <?php if (!empty($dre_m['receitas'])): foreach ($dre_m['receitas'] as $cat => $val): ?>
            <li class="list-group-item d-flex justify-content-between px-0 py-1 border-0 small">
              <span><?php echo htmlspecialchars($cat); ?></span>
              <strong class="text-success">+ R$ <?php echo number_format($val, 2, ',', '.'); ?></strong>
            </li>
          <?php endforeach; else: ?>
            <li class="list-group-item px-0 py-1 border-0 small text-muted">Sem receitas no período.</li>
          <?php endif; ?>
        </ul>

        <h6 class="text-danger font-weight-bold small text-uppercase">Despesas por Categoria</h6>
        <ul class="list-group list-group-flush mb-3">
          <?php if (!empty($dre_m['despesas'])): foreach ($dre_m['despesas'] as $cat => $val): ?>
            <li class="list-group-item d-flex justify-content-between px-0 py-1 border-0 small">
              <span><?php echo htmlspecialchars($cat); ?></span>
              <strong class="text-danger">- R$ <?php echo number_format($val, 2, ',', '.'); ?></strong>
            </li>
          <?php endforeach; else: ?>
            <li class="list-group-item px-0 py-1 border-0 small text-muted">Sem despesas no período.</li>
          <?php endif; ?>
        </ul>

        <div class="p-3 rounded bg-light d-flex justify-content-between align-items-center">
          <span class="font-weight-bold text-dark">Superávit / Déficit do Mês:</span>
          <h5 class="mb-0 font-weight-bold <?php echo $dre_m['saldo'] >= 0 ? 'text-primary' : 'text-danger'; ?>">
            R$ <?php echo number_format($dre_m['saldo'], 2, ',', '.'); ?>
          </h5>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-6 mb-4">
    <div class="card border-0 shadow-sm rounded-lg h-100">
      <div class="card-body p-4">
        <h5 class="text-dark font-weight-bold mb-3 border-bottom pb-2">
          <i class="fa-solid fa-landmark mr-2 text-danger"></i>DRE Acumulado (Ano <?php echo $ano_ref; ?>)
        </h5>

        <h6 class="text-success font-weight-bold small text-uppercase">Receitas no Ano (R$ <?php echo number_format($dre_a['tot_rec'], 2, ',', '.'); ?>)</h6>
        <ul class="list-group list-group-flush mb-3">
          <?php if (!empty($dre_a['receitas'])): foreach ($dre_a['receitas'] as $cat => $val): ?>
            <li class="list-group-item d-flex justify-content-between px-0 py-1 border-0 small">
              <span><?php echo htmlspecialchars($cat); ?></span>
              <strong class="text-success">+ R$ <?php echo number_format($val, 2, ',', '.'); ?></strong>
            </li>
          <?php endforeach; else: ?>
            <li class="list-group-item px-0 py-1 border-0 small text-muted">Sem receitas registradas em <?php echo $ano_ref; ?>.</li>
          <?php endif; ?>
        </ul>

        <h6 class="text-danger font-weight-bold small text-uppercase">Despesas no Ano (R$ <?php echo number_format($dre_a['tot_desp'], 2, ',', '.'); ?>)</h6>
        <ul class="list-group list-group-flush mb-3">
          <?php if (!empty($dre_a['despesas'])): foreach ($dre_a['despesas'] as $cat => $val): ?>
            <li class="list-group-item d-flex justify-content-between px-0 py-1 border-0 small">
              <span><?php echo htmlspecialchars($cat); ?></span>
              <strong class="text-danger">- R$ <?php echo number_format($val, 2, ',', '.'); ?></strong>
            </li>
          <?php endforeach; else: ?>
            <li class="list-group-item px-0 py-1 border-0 small text-muted">Sem despesas registradas em <?php echo $ano_ref; ?>.</li>
          <?php endif; ?>
        </ul>

        <div class="p-3 rounded bg-light d-flex justify-content-between align-items-center">
          <span class="font-weight-bold text-dark">Resultado Acumulado <?php echo $ano_ref; ?>:</span>
          <h5 class="mb-0 font-weight-bold <?php echo $dre_a['saldo'] >= 0 ? 'text-primary' : 'text-danger'; ?>">
            R$ <?php echo number_format($dre_a['saldo'], 2, ',', '.'); ?>
          </h5>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Centros de Custo (Eventos / Projetos) -->
<div class="card border-0 shadow-sm rounded-lg mb-4">
  <div class="card-body p-4">
    <h5 class="text-danger font-weight-bold mb-1"><i class="fa-solid fa-diagram-project mr-2"></i>Resultado por Centro de Custo / Evento (<?php echo $ano_ref; ?>)</h5>
    <p class="text-muted small mb-3">Acompanhe o saldo isolado de campeonatos, exames de faixa, seminários e sede.</p>
    <div class="table-responsive">
      <table class="table table-hover table-sm align-middle mb-0">
        <thead>
          <tr class="text-secondary small font-weight-bold border-bottom">
            <th>Centro de Custo / Projeto</th>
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
            <tr><td colspan="5" class="text-center text-muted py-3">Nenhuma movimentação registrada em <?php echo $ano_ref; ?>.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Controle por Dojo Filiado -->
<div class="card border-0 shadow-sm rounded-lg mb-4">
  <div class="card-body p-4">
    <h5 class="text-dark font-weight-bold mb-1"><i class="fa-solid fa-torii-gate mr-2 text-danger"></i>Repasses e Adimplência por Dojô Filiado (<?php echo $ano_ref; ?>)</h5>
    <p class="text-muted small mb-3">Visão consolidada de atletas ativos, valores pagos e em aberto por dojô de origem.</p>
    <div class="table-responsive">
      <table class="table table-hover table-sm align-middle mb-0">
        <thead>
          <tr class="text-secondary small font-weight-bold border-bottom">
            <th>Dojô de Origem</th>
            <th class="text-center">Atletas Ativos</th>
            <th class="text-right">Total Recebido (<?php echo $ano_ref; ?>)</th>
            <th class="text-right">Em Aberto (<?php echo $ano_ref; ?>)</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($resumo_dojos)): foreach ($resumo_dojos as $dj): ?>
            <tr>
              <td class="font-weight-bold text-dark"><?php echo htmlspecialchars($dj['dojo_nome']); ?></td>
              <td class="text-center"><span class="badge badge-dark px-2"><?php echo (int)$dj['total_atletas']; ?></span></td>
              <td class="text-right text-success font-weight-bold">R$ <?php echo number_format((float)$dj['total_pago'], 2, ',', '.'); ?></td>
              <td class="text-right text-danger font-weight-bold">R$ <?php echo number_format((float)$dj['total_aberto'], 2, ',', '.'); ?></td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="4" class="text-center text-muted py-3">Nenhum dojô com filiados ativos encontrado.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
