<?php
// views/gerenciamento_dojo/mensalidades.php
$mensalidades_todas = $mensalidadeModel->buscarMensalidadesReferencia($referencia);
$filtro_pag = $_GET['filtro_pag'] ?? '';
$mensalidades = array_filter($mensalidades_todas, function ($item) use ($filtro_pag) {
    if (empty($filtro_pag)) return true;
    return strtolower($item['status_pagamento']) === strtolower($filtro_pag);
});
?>

<div class="card border-0 shadow-sm rounded-lg mb-4">
  <div class="card-body p-4">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
      <div>
        <h5 class="text-danger font-weight-bold mb-1">
          <i class="fa-solid fa-sack-dollar mr-2"></i>Controle de Anuidades & Mensalidades
        </h5>
        <p class="text-muted small mb-0">Faturamento institucional referente ao período <strong><?php echo date("m/Y", strtotime($referencia . '-01')); ?></strong>.</p>
      </div>
      <div class="mt-2 mt-md-0 d-flex align-items-center flex-wrap" style="gap: 8px;">
        <div class="btn-group btn-group-sm mr-2" role="group">
          <a href="index.php?pagina=mensalidades&referencia=<?php echo urlencode($referencia); ?>" class="btn <?php echo empty($filtro_pag) ? 'btn-dark' : 'btn-outline-secondary'; ?>">Todas</a>
          <a href="index.php?pagina=mensalidades&referencia=<?php echo urlencode($referencia); ?>&filtro_pag=atrasado" class="btn <?php echo $filtro_pag === 'atrasado' ? 'btn-danger' : 'btn-outline-danger'; ?>">Atrasadas</a>
          <a href="index.php?pagina=mensalidades&referencia=<?php echo urlencode($referencia); ?>&filtro_pag=pendente" class="btn <?php echo $filtro_pag === 'pendente' ? 'btn-warning text-white' : 'btn-outline-warning'; ?>">Pendentes</a>
          <a href="index.php?pagina=mensalidades&referencia=<?php echo urlencode($referencia); ?>&filtro_pag=pago" class="btn <?php echo $filtro_pag === 'pago' ? 'btn-success' : 'btn-outline-success'; ?>">Pagas</a>
        </div>
        <!-- Botão para Gerar Mensalidades em Lote -->
        <form action="../../controllers/dojoGerenciamentoController.php" method="post" class="d-inline">
          <input type="hidden" name="tipo" value="lancar_mensalidades_mes">
          <input type="hidden" name="referencia" value="<?php echo htmlspecialchars($referencia); ?>">
          <button type="submit" class="btn btn-danger font-weight-bold rounded-pill shadow-sm px-4 py-2">
            <i class="fa-solid fa-file-invoice-dollar mr-2"></i> Gerar Faturas do Mês
          </button>
        </form>
      </div>
    </div>

    <div class="table-responsive">
      <table id="minhaTabela3" class="table table-hover align-middle" width="100%" cellspacing="0">
        <thead>
          <tr class="text-secondary small font-weight-bold border-bottom">
            <th scope="col">Atleta Filiado</th>
            <th scope="col">Vencimento</th>
            <th scope="col">Referência</th>
            <th scope="col">Valor</th>
            <th scope="col">Data Pagto.</th>
            <th scope="col">Status</th>
            <th scope="col" class="text-center" style="width: 140px;">Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($mensalidades)): ?>
            <?php foreach ($mensalidades as $m): 
              $id_mensalidade = $m['id'];
              $status_pag = strtolower($m['status_pagamento']);
              $stripe_link = $m['stripe_payment_link'] ?? '';
              
              // Resolve badges
              $badge_class = 'secondary';
              $label_pag = 'Pendente';
              if ($status_pag == 'pago') {
                $badge_class = 'success';
                $label_pag = 'Pago';
              } elseif ($status_pag == 'atrasado') {
                $badge_class = 'danger';
                $label_pag = 'Atrasado';
              } elseif ($status_pag == 'pendente') {
                $badge_class = 'warning';
                $label_pag = 'Pendente';
              }
            ?>
              <tr>
                <td class="align-middle font-weight-bold text-dark text-capitalize"><?php echo htmlspecialchars($m['nome'] ?? ''); ?></td>
                <td class="align-middle text-dark small"><?php echo date("d/m/Y", strtotime($m['data_vencimento'])); ?></td>
                <td class="align-middle text-secondary font-weight-bold small"><?php echo htmlspecialchars($m['referencia'] ?? ''); ?></td>
                <td class="align-middle font-weight-bold text-dark">R$ <?php echo number_format($m['valor'], 2, ',', '.'); ?></td>
                <td class="align-middle text-muted small">
                  <?php echo !empty($m['data_pagamento']) ? date("d/m/Y", strtotime($m['data_pagamento'])) : '--'; ?>
                </td>
                <td class="align-middle">
                  <span class="badge badge-<?php echo $badge_class; ?> text-uppercase px-2 py-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                    <?php echo $label_pag; ?>
                  </span>
                </td>
                <td class="align-middle text-center text-nowrap">
                  <?php if ($status_pag !== 'pago'):
                    $tel_limpo = preg_replace('/\D/', '', $m['telefone'] ?? '');
                    if (!empty($tel_limpo) && strlen($tel_limpo) <= 11) {
                        $tel_limpo = '55' . $tel_limpo;
                    }
                    $valor_fmt = number_format($m['valor'], 2, ',', '.');
                    $venc_fmt = date("d/m/Y", strtotime($m['data_vencimento']));
                    $msg_lembrete = "Olá {$m['nome']}! Lembrete da sua mensalidade/anuidade Kenshydokan/WKKA (Ref: {$m['referencia']}).\n";
                    $msg_lembrete .= "Valor: R$ {$valor_fmt} | Vencimento: {$venc_fmt}.";
                    if (!empty($stripe_link)) {
                        $msg_lembrete .= "\nLink para pagamento (PIX/Cartão/Boleto): {$stripe_link}";
                    }
                    $url_whats = !empty($tel_limpo)
                        ? "https://api.whatsapp.com/send?phone={$tel_limpo}&text=" . urlencode($msg_lembrete)
                        : "https://api.whatsapp.com/send?text=" . urlencode($msg_lembrete);
                  ?>
                    <!-- Botão Lembrete WhatsApp -->
                    <a href="<?php echo $url_whats; ?>" target="_blank" class="btn btn-sm btn-outline-success border-0 rounded-circle mr-1" title="Enviar Lembrete no WhatsApp" style="width: 32px; height: 32px; padding: 5px 0; display: inline-flex; align-items: center; justify-content: center;">
                      <i class="fa-brands fa-whatsapp"></i>
                    </a>

                    <!-- Botão Gerar / Enviar Link Stripe -->
                    <form action="../../controllers/dojoGerenciamentoController.php" method="post" class="d-inline">
                      <input type="hidden" name="tipo" value="gerar_stripe_mensalidade">
                      <input type="hidden" name="id_mensalidade" value="<?php echo $id_mensalidade; ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger border-0 rounded-circle mr-1" title="Gerar / Cobrar com Stripe" style="width: 32px; height: 32px; padding: 5px 0;">
                        <i class="fa-solid fa-credit-card"></i>
                      </button>
                    </form>

                    <!-- Botão Dar Baixa Manual -->
                    <button type="button" class="btn btn-sm btn-outline-success border-0 rounded-circle" data-toggle="modal" data-target="#modalReceber<?php echo $id_mensalidade; ?>" title="Dar Baixa Manual no Pagamento (Dinheiro/PIX)" style="width: 32px; height: 32px; padding: 5px 0;">
                      <i class="fa-solid fa-cash-register"></i>
                    </button>
                  <?php else: ?>
                    <!-- Botão de Imprimir Recibo FPDF -->
                    <a href="../../controllers/imprimir_recibo.php?id=<?php echo $id_mensalidade; ?>" target="_blank" class="btn btn-sm btn-outline-danger border-0 rounded-circle" title="Imprimir Recibo" style="width: 32px; height: 32px; padding: 5px 0; display: inline-flex; align-items: center; justify-content: center;">
                      <i class="fa-solid fa-print"></i>
                    </a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
