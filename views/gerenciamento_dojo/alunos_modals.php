<?php
// views/gerenciamento_dojo/alunos_modals.php
if (!empty($alunos)):
  foreach ($alunos as $aluno): 
    $id_filiado = $aluno['id_filiado'];
    $status = strtolower($aluno['status_aluno']);
  ?>
    <!-- Modal de Configuração -->
    <div class="modal fade" id="modalConfigAluno<?php echo $id_filiado; ?>" tabindex="-1" role="dialog" aria-labelledby="configLabel<?php echo $id_filiado; ?>" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg text-left">
          <div class="modal-header bg-dark text-white border-0 py-3">
            <h5 class="modal-title font-weight-bold" id="configLabel<?php echo $id_filiado; ?>">
              <i class="fa-solid fa-sliders mr-2 text-danger"></i> Configurar Contribuição Institucional
            </h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="../../controllers/dojoGerenciamentoController.php" method="post">
            <input type="hidden" name="tipo" value="salvar_aluno_config">
            <input type="hidden" name="id_filiado" value="<?php echo $id_filiado; ?>">

            <div class="modal-body p-4">
              <div class="d-flex align-items-center mb-3 p-3 bg-light rounded border">
                <i class="fa-solid fa-user-ninja text-danger mr-3" style="font-size: 1.8rem;"></i>
                <div>
                  <h6 class="font-weight-bold text-dark mb-0 text-capitalize"><?php echo htmlspecialchars($aluno['nome'] ?? ''); ?></h6>
                  <small class="text-muted"><?php echo htmlspecialchars($aluno['dojo'] ?? 'Dojô Central'); ?> | <?php echo htmlspecialchars($aluno['graduacao'] ?? 'N/A'); ?></small>
                </div>
              </div>
              
              <div class="form-group mb-3">
                <label for="valor_mensalidade<?php echo $id_filiado; ?>" class="text-secondary small font-weight-bold text-uppercase">Valor da Anuidade/Mensalidade (R$)</label>
                <input type="number" step="0.01" class="form-control form-control-lg bg-light border-0 shadow-sm" id="valor_mensalidade<?php echo $id_filiado; ?>" name="valor_mensalidade" value="<?php echo $aluno['valor_mensalidade']; ?>" required>
              </div>

              <div class="form-group mb-3">
                <label for="dia_vencimento<?php echo $id_filiado; ?>" class="text-secondary small font-weight-bold text-uppercase">Dia de Vencimento Padrão (1 a 28)</label>
                <input type="number" min="1" max="28" class="form-control form-control-lg bg-light border-0 shadow-sm" id="dia_vencimento<?php echo $id_filiado; ?>" name="dia_vencimento" value="<?php echo $aluno['dia_vencimento']; ?>" required>
              </div>

              <div class="form-group mb-0">
                <label for="status_aluno<?php echo $id_filiado; ?>" class="text-secondary small font-weight-bold text-uppercase">Situação do Atleta</label>
                <select class="form-control form-control-lg bg-light border-0 shadow-sm" id="status_aluno<?php echo $id_filiado; ?>" name="status_aluno" required>
                  <option value="adimplente" <?php echo ($status == 'adimplente') ? 'selected' : ''; ?>>Adimplente (Regular / Ativo)</option>
                  <option value="inadimplente" <?php echo ($status == 'inadimplente') ? 'selected' : ''; ?>>Inadimplente (Fatura em Atraso)</option>
                  <option value="pausado" <?php echo ($status == 'pausado') ? 'selected' : ''; ?>>Pausado (Isento / Afastado)</option>
                </select>
              </div>
            </div>

            <div class="modal-footer border-0 bg-light py-3 d-flex justify-content-end">
              <button type="button" class="btn btn-secondary px-4 rounded-pill font-weight-bold mr-2" data-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-danger px-4 rounded-pill font-weight-bold shadow-sm">Salvar Alterações</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Cobrança Instantânea Stripe -->
    <div class="modal fade" id="modalStripeFiliado<?php echo $id_filiado; ?>" tabindex="-1" role="dialog" aria-labelledby="stripeLabel<?php echo $id_filiado; ?>" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg text-left">
          <div class="modal-header bg-danger text-white border-0 py-3">
            <h5 class="modal-title font-weight-bold" id="stripeLabel<?php echo $id_filiado; ?>">
              <i class="fa-solid fa-credit-card mr-2"></i> Emitir Cobrança Stripe
            </h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="../../controllers/dojoGerenciamentoController.php" method="post">
            <input type="hidden" name="tipo" value="gerar_cobranca_stripe">
            <input type="hidden" name="origem" value="alunos">
            <input type="hidden" name="nome" value="<?php echo htmlspecialchars($aluno['nome']); ?>">
            <input type="hidden" name="email" value="<?php echo htmlspecialchars($aluno['email']); ?>">
            <input type="hidden" name="telefone" value="<?php echo htmlspecialchars($aluno['telefone']); ?>">

            <div class="modal-body p-4">
              <div class="p-3 bg-light rounded border mb-3">
                <span class="text-secondary small font-weight-bold text-uppercase d-block">Destinatário:</span>
                <strong class="text-dark h6 font-weight-bold mb-0 text-capitalize"><?php echo htmlspecialchars($aluno['nome']); ?></strong>
                <div class="small text-muted mt-1">
                  <span><i class="fa-solid fa-envelope mr-1"></i><?php echo htmlspecialchars($aluno['email'] ?: 'Sem e-mail cadastrado'); ?></span> | 
                  <span><i class="fa-solid fa-phone mr-1"></i><?php echo htmlspecialchars($aluno['telefone'] ?: 'Sem telefone'); ?></span>
                </div>
              </div>

              <div class="form-group mb-3">
                <label for="descricao_stripe<?php echo $id_filiado; ?>" class="text-secondary small font-weight-bold text-uppercase">Descrição do Pagamento *</label>
                <input type="text" class="form-control form-control-lg bg-light border-0 shadow-sm" id="descricao_stripe<?php echo $id_filiado; ?>" name="descricao" value="Filiação / Anuidade Institucional WKKA - <?php echo htmlspecialchars($aluno['nome']); ?>" required>
              </div>

              <div class="form-group mb-3">
                <label for="valor_stripe<?php echo $id_filiado; ?>" class="text-secondary small font-weight-bold text-uppercase">Valor da Cobrança (R$) *</label>
                <input type="number" step="0.01" class="form-control form-control-lg bg-light border-0 shadow-sm font-weight-bold text-danger" id="valor_stripe<?php echo $id_filiado; ?>" name="valor" value="<?php echo $aluno['valor_mensalidade']; ?>" required>
              </div>

              <?php if (!empty($aluno['email'])): ?>
                <div class="custom-control custom-checkbox mt-2">
                  <input type="checkbox" class="custom-control-input" id="checkEmailStripe<?php echo $id_filiado; ?>" name="enviar_email" value="1" checked>
                  <label class="custom-control-label small font-weight-bold text-secondary" for="checkEmailStripe<?php echo $id_filiado; ?>">
                    Enviar link e instruções automaticamente por e-mail
                  </label>
                </div>
              <?php endif; ?>
            </div>

            <div class="modal-footer border-0 bg-light py-3 d-flex justify-content-end">
              <button type="button" class="btn btn-secondary px-4 rounded-pill font-weight-bold mr-2" data-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-danger px-4 rounded-pill font-weight-bold shadow-sm">
                <i class="fa-solid fa-bolt mr-1"></i> Gerar Link Stripe
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php 
  endforeach;
endif;
?>
