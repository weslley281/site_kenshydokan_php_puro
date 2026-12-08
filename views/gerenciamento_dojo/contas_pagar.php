<?php
// views/gerenciamento_dojo/contas_pagar.php
$contas_mes = $contasPagarModel->listarMes($referencia);

$total_pagar_pendente = 0;
$total_pagar_atrasado = 0;
$total_pagar_pago = 0;
foreach ($contas_mes as $c) {
    if ($c['status'] === 'pago') $total_pagar_pago += (float)$c['valor'];
    elseif ($c['status'] === 'atrasado') $total_pagar_atrasado += (float)$c['valor'];
    else $total_pagar_pendente += (float)$c['valor'];
}
?>

<div class="row mb-3">
  <div class="col-md-4 mb-3">
    <div class="card border-0 shadow-sm rounded-lg border-left border-danger" style="border-left-width: 4px !important;">
      <div class="card-body py-3">
        <small class="text-secondary font-weight-bold text-uppercase">Contas Atrasadas</small>
        <h4 class="font-weight-bold text-danger mb-0">R$ <?php echo number_format($total_pagar_atrasado, 2, ',', '.'); ?></h4>
      </div>
    </div>
  </div>
  <div class="col-md-4 mb-3">
    <div class="card border-0 shadow-sm rounded-lg border-left border-warning" style="border-left-width: 4px !important;">
      <div class="card-body py-3">
        <small class="text-secondary font-weight-bold text-uppercase">A Vencer no Mês</small>
        <h4 class="font-weight-bold text-warning mb-0">R$ <?php echo number_format($total_pagar_pendente, 2, ',', '.'); ?></h4>
      </div>
    </div>
  </div>
  <div class="col-md-4 mb-3">
    <div class="card border-0 shadow-sm rounded-lg border-left border-success" style="border-left-width: 4px !important;">
      <div class="card-body py-3">
        <small class="text-secondary font-weight-bold text-uppercase">Pagas no Mês</small>
        <h4 class="font-weight-bold text-success mb-0">R$ <?php echo number_format($total_pagar_pago, 2, ',', '.'); ?></h4>
      </div>
    </div>
  </div>
</div>

<div class="card border-0 shadow-sm rounded-lg mb-4">
  <div class="card-body p-4">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
      <div>
        <h5 class="text-danger font-weight-bold mb-1">
          <i class="fa-solid fa-calendar-check mr-2"></i>Contas a Pagar & Despesas Recorrentes
        </h5>
        <p class="text-muted small mb-0">Controle de vencimentos de <strong><?php echo date("m/Y", strtotime($referencia . '-01')); ?></strong>. Ao dar baixa, a saída é lançada automaticamente no Livro Caixa.</p>
      </div>
      <div class="mt-2 mt-md-0 d-flex align-items-center flex-wrap" style="gap: 8px;">
        <form action="../../controllers/dojoGerenciamentoController.php" method="post" class="d-inline">
          <input type="hidden" name="tipo" value="gerar_recorrentes_mes">
          <input type="hidden" name="referencia" value="<?php echo htmlspecialchars($referencia); ?>">
          <button type="submit" class="btn btn-outline-secondary font-weight-bold rounded-pill shadow-sm px-3 py-2" title="Replica despesas recorrentes do mês anterior">
            <i class="fa-solid fa-rotate mr-1"></i> Copiar Recorrentes
          </button>
        </form>
        <button type="button" class="btn btn-danger font-weight-bold rounded-pill shadow-sm px-4 py-2" data-toggle="modal" data-target="#modalNovaContaPagar">
          <i class="fa-solid fa-plus-circle mr-2"></i> Nova Conta
        </button>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-hover align-middle" width="100%" cellspacing="0">
        <thead>
          <tr class="text-secondary small font-weight-bold border-bottom">
            <th>Vencimento</th>
            <th>Descrição</th>
            <th>Categoria / Centro</th>
            <th>Status</th>
            <th class="text-right">Valor</th>
            <th class="text-center" style="width: 130px;">Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($contas_mes)): ?>
            <?php foreach ($contas_mes as $c):
              $st = $c['status'];
              $badge = $st === 'pago' ? 'success' : ($st === 'atrasado' ? 'danger' : 'warning');
              $label = $st === 'pago' ? 'Pago' : ($st === 'atrasado' ? 'Atrasado' : 'Pendente');
            ?>
              <tr>
                <td class="align-middle small font-weight-bold text-dark">
                  <?php echo date("d/m/Y", strtotime($c['data_vencimento'])); ?>
                  <?php if ((int)$c['recorrente'] === 1): ?>
                    <span class="badge badge-light border text-muted ml-1" title="Despesa Recorrente Mensal"><i class="fa-solid fa-repeat"></i></span>
                  <?php endif; ?>
                </td>
                <td class="align-middle font-weight-bold text-dark">
                  <?php echo htmlspecialchars($c['descricao']); ?>
                </td>
                <td class="align-middle small text-muted">
                  <span class="text-uppercase font-weight-bold"><?php echo htmlspecialchars($c['categoria']); ?></span>
                  <?php if (!empty($c['centro_custo'])): ?>
                    <br><span class="text-black-50"><?php echo htmlspecialchars($c['centro_custo']); ?></span>
                  <?php endif; ?>
                </td>
                <td class="align-middle">
                  <span class="badge badge-<?php echo $badge; ?> text-uppercase px-2 py-1" style="font-size: 0.7rem;"><?php echo $label; ?></span>
                  <?php if (!empty($c['data_pagamento'])): ?>
                    <div class="small text-muted">em <?php echo date("d/m/Y", strtotime($c['data_pagamento'])); ?></div>
                  <?php endif; ?>
                </td>
                <td class="align-middle text-right font-weight-bold text-danger">
                  R$ <?php echo number_format((float)$c['valor'], 2, ',', '.'); ?>
                </td>
                <td class="align-middle text-center text-nowrap">
                  <?php if (!empty($c['comprovante'])): ?>
                    <a href="../../<?php echo htmlspecialchars($c['comprovante']); ?>" target="_blank" class="btn btn-sm btn-outline-primary border-0 rounded-circle mr-1" title="Ver Comprovante" style="width: 32px; height: 32px; padding: 5px 0; display: inline-flex; align-items: center; justify-content: center;">
                      <i class="fa-solid fa-paperclip"></i>
                    </a>
                  <?php endif; ?>
                  <?php if ($st !== 'pago'): ?>
                    <button type="button" class="btn btn-sm btn-outline-success border-0 rounded-circle mr-1" data-toggle="modal" data-target="#modalPagarConta<?php echo (int)$c['id']; ?>" title="Marcar como Paga (Lança no Caixa)" style="width: 32px; height: 32px; padding: 5px 0;">
                      <i class="fa-solid fa-check-double"></i>
                    </button>
                  <?php endif; ?>
                  <form action="../../controllers/dojoGerenciamentoController.php" method="post" class="d-inline" onsubmit="return confirm('Remover esta conta a pagar?');">
                    <input type="hidden" name="tipo" value="excluir_conta_pagar">
                    <input type="hidden" name="id_conta" value="<?php echo (int)$c['id']; ?>">
                    <input type="hidden" name="referencia_mes" value="<?php echo htmlspecialchars($referencia); ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger border-0 rounded-circle" title="Excluir Conta" style="width: 32px; height: 32px; padding: 5px 0;">
                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center text-muted py-4">
                Nenhuma conta a pagar cadastrada para <?php echo date("m/Y", strtotime($referencia . '-01')); ?>.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
