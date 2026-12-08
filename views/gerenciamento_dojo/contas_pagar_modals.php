<?php
// views/gerenciamento_dojo/contas_pagar_modals.php
?>

<!-- Modal Nova Conta a Pagar -->
<div class="modal fade" id="modalNovaContaPagar" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content border-0 shadow-lg text-left">
      <div class="modal-header bg-danger text-white border-0 py-3">
        <h5 class="modal-title font-weight-bold">
          <i class="fa-solid fa-calendar-plus mr-2"></i> Nova Conta a Pagar
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="../../controllers/dojoGerenciamentoController.php" method="post">
        <input type="hidden" name="tipo" value="criar_conta_pagar">
        <div class="modal-body p-4">
          <div class="form-group mb-3">
            <label class="text-secondary small font-weight-bold text-uppercase">Descrição</label>
            <input type="text" class="form-control bg-light border-0 shadow-sm" name="descricao" placeholder="Ex: Aluguel da Sede, Energia, Contador..." required>
          </div>
          <div class="row">
            <div class="col-md-6 form-group mb-3">
              <label class="text-secondary small font-weight-bold text-uppercase">Valor (R$)</label>
              <input type="number" step="0.01" class="form-control bg-light border-0 shadow-sm" name="valor" placeholder="0,00" required>
            </div>
            <div class="col-md-6 form-group mb-3">
              <label class="text-secondary small font-weight-bold text-uppercase">Vencimento</label>
              <input type="date" class="form-control bg-light border-0 shadow-sm" name="data_vencimento" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 form-group mb-3">
              <label class="text-secondary small font-weight-bold text-uppercase">Categoria</label>
              <select class="form-control bg-light border-0 shadow-sm" name="categoria" required>
                <option value="aluguel">Sede / Aluguel</option>
                <option value="luz">Água / Luz / Internet</option>
                <option value="equipamentos">Tatames / Equipamentos</option>
                <option value="honorarios">Professores / Diárias</option>
                <option value="campeonato">Campeonato</option>
                <option value="curso_presencial">Curso Presencial</option>
                <option value="outros">Outras Despesas</option>
              </select>
            </div>
            <div class="col-md-6 form-group mb-3">
              <label class="text-secondary small font-weight-bold text-uppercase">Centro de Custo (Opcional)</label>
              <input type="text" class="form-control bg-light border-0 shadow-sm" name="centro_custo" placeholder="Ex: Sede, Estadual 2026">
            </div>
          </div>
          <div class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input" id="checkRecorrente" name="recorrente" value="1">
            <label class="custom-control-label small font-weight-bold text-dark" for="checkRecorrente">
              Despesa recorrente mensal (facilita replicar para o próximo mês)
            </label>
          </div>
        </div>
        <div class="modal-footer border-0 bg-light py-3">
          <button type="button" class="btn btn-secondary px-4 rounded-pill font-weight-bold" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-danger px-4 rounded-pill font-weight-bold shadow-sm">Salvar Conta</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modais Dar Baixa em Conta a Pagar -->
<?php if (!empty($contas_mes)): ?>
  <?php foreach ($contas_mes as $c): if ($c['status'] === 'pago') continue; ?>
    <div class="modal fade" id="modalPagarConta<?php echo (int)$c['id']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg text-left">
          <div class="modal-header bg-success text-white border-0 py-3">
            <h5 class="modal-title font-weight-bold">
              <i class="fa-solid fa-check-double mr-2"></i> Confirmar Pagamento
            </h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="../../controllers/dojoGerenciamentoController.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="tipo" value="pagar_conta_pagar">
            <input type="hidden" name="id_conta" value="<?php echo (int)$c['id']; ?>">
            <div class="modal-body p-4">
              <div class="p-3 bg-light rounded border mb-3">
                <div class="font-weight-bold text-dark"><?php echo htmlspecialchars($c['descricao']); ?></div>
                <div class="text-danger font-weight-bold">R$ <?php echo number_format((float)$c['valor'], 2, ',', '.'); ?></div>
              </div>
              <div class="form-group mb-3">
                <label class="text-secondary small font-weight-bold text-uppercase">Data do Pagamento</label>
                <input type="date" class="form-control bg-light border-0 shadow-sm" name="data_pagamento" value="<?php echo date('Y-m-d'); ?>" required>
              </div>
              <div class="form-group mb-0">
                <label class="text-secondary small font-weight-bold text-uppercase">Comprovante (Opcional - PDF/Imagem)</label>
                <input type="file" class="form-control-file small" name="comprovante" accept=".pdf,.jpg,.jpeg,.png,.webp">
              </div>
            </div>
            <div class="modal-footer border-0 bg-light py-3">
              <button type="button" class="btn btn-secondary px-4 rounded-pill font-weight-bold" data-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-success px-4 rounded-pill font-weight-bold shadow-sm">Confirmar e Lançar no Caixa</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>
