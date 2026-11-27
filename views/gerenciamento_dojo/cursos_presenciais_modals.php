<?php
// views/gerenciamento_dojo/cursos_presenciais_modals.php
?>

<!-- Modal Criar Novo Curso Presencial -->
<div class="modal fade" id="modalCriarCursoPresencial" tabindex="-1" role="dialog" aria-labelledby="criarCursoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content border-0 shadow-lg text-left">
      <div class="modal-header bg-danger text-white border-0 py-3">
        <h5 class="modal-title font-weight-bold" id="criarCursoLabel">
          <i class="fa-solid fa-chalkboard-user mr-2"></i> Cadastrar Novo Curso Presencial
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="../../controllers/dojoGerenciamentoController.php" method="post">
        <input type="hidden" name="tipo" value="criar_curso_presencial">

        <div class="modal-body p-4">
          <div class="row">
            <div class="col-md-8 mb-3">
              <label class="text-secondary small font-weight-bold text-uppercase">Título do Curso Presencial *</label>
              <input type="text" name="titulo" class="form-control form-control-lg bg-light border-0 shadow-sm" placeholder="Ex: Seminário Técnico de Kumitê de Contato" required>
            </div>
            <div class="col-md-4 mb-3">
              <label class="text-secondary small font-weight-bold text-uppercase">Ministrante / Sensei *</label>
              <input type="text" name="ministrante" class="form-control form-control-lg bg-light border-0 shadow-sm" placeholder="Ex: Shihan Jonas Andrade" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="text-secondary small font-weight-bold text-uppercase">Total de Aulas / Encontros *</label>
              <input type="number" min="1" max="100" name="total_aulas" class="form-control form-control-lg bg-light border-0 shadow-sm" value="4" required>
              <small class="text-muted">Utilizado na média de 70% de presença.</small>
            </div>
            <div class="col-md-4 mb-3">
              <label class="text-secondary small font-weight-bold text-uppercase">Carga Horária (Horas) *</label>
              <input type="number" min="1" max="500" name="carga_horaria" class="form-control form-control-lg bg-light border-0 shadow-sm" value="8" required>
              <small class="text-muted">Consta no certificado FPDF.</small>
            </div>
            <div class="col-md-4 mb-3">
              <label class="text-secondary small font-weight-bold text-uppercase">Valor da Inscrição (R$)</label>
              <input type="number" step="0.01" name="valor" class="form-control form-control-lg bg-light border-0 shadow-sm" value="0.00">
              <small class="text-muted">0 para gratuito ou valor em reais.</small>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="text-secondary small font-weight-bold text-uppercase">Local de Realização</label>
              <input type="text" name="local" class="form-control form-control-lg bg-light border-0 shadow-sm" placeholder="Ex: Dojô Central Várzea Grande">
            </div>
            <div class="col-md-4 mb-3">
              <label class="text-secondary small font-weight-bold text-uppercase">Data de Início *</label>
              <input type="date" name="data_inicio" value="<?php echo date('Y-m-d'); ?>" class="form-control form-control-lg bg-light border-0 shadow-sm" required>
            </div>
            <div class="col-md-4 mb-3">
              <label class="text-secondary small font-weight-bold text-uppercase">Data Prevista de Término</label>
              <input type="date" name="data_fim" class="form-control form-control-lg bg-light border-0 shadow-sm">
            </div>
          </div>

          <div class="form-group mb-0">
            <label class="text-secondary small font-weight-bold text-uppercase">Descrição / Ementa do Curso Presencial</label>
            <textarea name="descricao" rows="3" class="form-control bg-light border-0 shadow-sm" placeholder="Conteúdo programático, requisitos e objetivos do curso..."></textarea>
          </div>
        </div>

        <div class="modal-footer border-0 bg-light py-3 d-flex justify-content-end">
          <button type="button" class="btn btn-secondary px-4 rounded-pill font-weight-bold mr-2" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-danger px-4 rounded-pill font-weight-bold shadow-sm">Cadastrar Curso Presencial</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php if (!empty($cursos)): ?>
  <?php foreach ($cursos as $c): 
    $id_c = $c['id_curso_presencial'];
  ?>
    <!-- Modal Editar Curso Presencial -->
    <div class="modal fade" id="modalEditarCursoPresencial<?php echo $id_c; ?>" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg text-left">
          <div class="modal-header bg-dark text-white border-0 py-3">
            <h5 class="modal-title font-weight-bold">
              <i class="fa-solid fa-pen-to-square mr-2 text-danger"></i> Editar Curso Presencial
            </h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="../../controllers/dojoGerenciamentoController.php" method="post">
            <input type="hidden" name="tipo" value="editar_curso_presencial">
            <input type="hidden" name="id_curso_presencial" value="<?php echo $id_c; ?>">

            <div class="modal-body p-4">
              <div class="row">
                <div class="col-md-8 mb-3">
                  <label class="text-secondary small font-weight-bold text-uppercase">Título do Curso *</label>
                  <input type="text" name="titulo" class="form-control form-control-lg bg-light border-0 shadow-sm" value="<?php echo htmlspecialchars($c['titulo']); ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="text-secondary small font-weight-bold text-uppercase">Ministrante *</label>
                  <input type="text" name="ministrante" class="form-control form-control-lg bg-light border-0 shadow-sm" value="<?php echo htmlspecialchars($c['ministrante']); ?>" required>
                </div>
              </div>

              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="text-secondary small font-weight-bold text-uppercase">Total de Aulas *</label>
                  <input type="number" min="1" max="100" name="total_aulas" class="form-control form-control-lg bg-light border-0 shadow-sm" value="<?php echo $c['total_aulas']; ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="text-secondary small font-weight-bold text-uppercase">Carga Horária (Horas) *</label>
                  <input type="number" min="1" max="500" name="carga_horaria" class="form-control form-control-lg bg-light border-0 shadow-sm" value="<?php echo $c['carga_horaria']; ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="text-secondary small font-weight-bold text-uppercase">Situação do Curso</label>
                  <select name="status" class="form-control form-control-lg bg-light border-0 shadow-sm">
                    <option value="aberto" <?php echo ($c['status'] == 'aberto') ? 'selected' : ''; ?>>Aberto (Inscrições)</option>
                    <option value="em_andamento" <?php echo ($c['status'] == 'em_andamento') ? 'selected' : ''; ?>>Em Andamento (Aulas)</option>
                    <option value="encerrado" <?php echo ($c['status'] == 'encerrado') ? 'selected' : ''; ?>>Encerrado (Certificado)</option>
                    <option value="cancelado" <?php echo ($c['status'] == 'cancelado') ? 'selected' : ''; ?>>Cancelado</option>
                  </select>
                </div>
              </div>

              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="text-secondary small font-weight-bold text-uppercase">Local</label>
                  <input type="text" name="local" class="form-control form-control-lg bg-light border-0 shadow-sm" value="<?php echo htmlspecialchars($c['local'] ?? ''); ?>">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="text-secondary small font-weight-bold text-uppercase">Data de Início</label>
                  <input type="date" name="data_inicio" value="<?php echo $c['data_inicio']; ?>" class="form-control form-control-lg bg-light border-0 shadow-sm" required>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="text-secondary small font-weight-bold text-uppercase">Data de Término</label>
                  <input type="date" name="data_fim" value="<?php echo $c['data_fim'] ?? ''; ?>" class="form-control form-control-lg bg-light border-0 shadow-sm">
                </div>
              </div>

              <div class="form-group mb-0">
                <label class="text-secondary small font-weight-bold text-uppercase">Descrição / Ementa</label>
                <textarea name="descricao" rows="3" class="form-control bg-light border-0 shadow-sm"><?php echo htmlspecialchars($c['descricao'] ?? ''); ?></textarea>
              </div>
            </div>

            <div class="modal-footer border-0 bg-light py-3 d-flex justify-content-between">
              <!-- Botão Excluir Curso -->
              <button type="submit" form="formExcluirCurso<?php echo $id_c; ?>" class="btn btn-outline-danger px-3 rounded-pill font-weight-bold" onclick="return confirm('ATENÇÃO: Deseja realmente excluir este curso presencial e seus registros?');">
                <i class="fa-solid fa-trash mr-1"></i> Excluir Curso
              </button>

              <div>
                <button type="button" class="btn btn-secondary px-4 rounded-pill font-weight-bold mr-2" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger px-4 rounded-pill font-weight-bold shadow-sm">Salvar Alterações</button>
              </div>
            </div>
          </form>

          <!-- Formulário oculto para exclusão segura -->
          <form id="formExcluirCurso<?php echo $id_c; ?>" action="../../controllers/dojoGerenciamentoController.php" method="post" style="display:none;">
            <input type="hidden" name="tipo" value="excluir_curso_presencial">
            <input type="hidden" name="id_curso_presencial" value="<?php echo $id_c; ?>">
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Inscrever Filiado (Exclusivo Admin) -->
    <div class="modal fade" id="modalInscreverFiliado<?php echo $id_c; ?>" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg text-left">
          <div class="modal-header bg-danger text-white border-0 py-3">
            <h5 class="modal-title font-weight-bold">
              <i class="fa-solid fa-user-plus mr-2"></i> Inscrever Atleta no Curso Presencial
            </h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="../../controllers/dojoGerenciamentoController.php" method="post">
            <input type="hidden" name="tipo" value="inscrever_filiado_curso">
            <input type="hidden" name="id_curso_presencial" value="<?php echo $id_c; ?>">

            <div class="modal-body p-4">
              <p class="small text-muted mb-3">
                Selecione um atleta filiado cadastrado na instituição para inscrevê-lo em <strong><?php echo htmlspecialchars($c['titulo']); ?></strong>:
              </p>

              <div class="form-group mb-0">
                <label class="text-secondary small font-weight-bold text-uppercase">Atleta Filiado *</label>
                <select name="id_filiado" class="form-control form-control-lg bg-light border-0 shadow-sm" required style="width: 100%;">
                  <option value="">-- Escolha um atleta filiado --</option>
                  <?php if (!empty($todosFiliados)): ?>
                    <?php foreach ($todosFiliados as $f): ?>
                      <option value="<?php echo $f['id_filiado']; ?>">
                        <?php echo htmlspecialchars($f['nome']); ?> (<?php echo htmlspecialchars($f['dojo'] ?? 'Dojô Central'); ?>)
                      </option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </div>
            </div>

            <div class="modal-footer border-0 bg-light py-3 d-flex justify-content-end">
              <button type="button" class="btn btn-secondary px-4 rounded-pill font-weight-bold mr-2" data-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-danger px-4 rounded-pill font-weight-bold shadow-sm">Confirmar Inscrição</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Encerrar Curso e Gerar Certificados -->
    <div class="modal fade" id="modalEncerrarCursoPresencial<?php echo $id_c; ?>" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg text-left">
          <div class="modal-header bg-success text-white border-0 py-3">
            <h5 class="modal-title font-weight-bold">
              <i class="fa-solid fa-award mr-2"></i> Encerrar Curso & Gerar Certificados
            </h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="../../controllers/dojoGerenciamentoController.php" method="post">
            <input type="hidden" name="tipo" value="encerrar_curso_presencial">
            <input type="hidden" name="id_curso_presencial" value="<?php echo $id_c; ?>">

            <div class="modal-body p-4">
              <div class="alert alert-warning border-0 rounded-lg p-3 small mb-3">
                <i class="fa-solid fa-triangle-exclamation mr-1 text-warning"></i>
                <strong>Atenção:</strong> Esta ação encerrará as chamadas deste curso e calculará automaticamente a presença de cada atleta.
              </div>

              <h6 class="font-weight-bold text-dark mb-2"><?php echo htmlspecialchars($c['titulo']); ?></h6>
              <p class="text-muted small mb-3">
                - Carga Horária: <strong><?php echo $c['carga_horaria']; ?> Horas</strong><br>
                - Total Programado: <strong><?php echo $c['total_aulas']; ?> Aulas</strong><br>
                - Regra de Certificação: <strong>Apenas atletas com média ≥ 70% de presença receberão o certificado automático FPDF</strong>.
              </p>

              <p class="font-weight-bold text-success mb-0 small">
                Os certificados emitidos ficarão disponíveis imediatamente na área de perfil do atleta ("Meus Certificados").
              </p>
            </div>

            <div class="modal-footer border-0 bg-light py-3 d-flex justify-content-end">
              <button type="button" class="btn btn-secondary px-4 rounded-pill font-weight-bold mr-2" data-dismiss="modal">Voltar</button>
              <button type="submit" class="btn btn-success px-4 rounded-pill font-weight-bold shadow-sm">
                <i class="fa-solid fa-check mr-1"></i> Confirmar Encerramento e Emitir
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>
