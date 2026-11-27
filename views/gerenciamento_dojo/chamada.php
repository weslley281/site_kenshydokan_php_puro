<?php
// views/gerenciamento_dojo/chamada.php
include_once __DIR__ . "/../../models/cursoPresencialModel.php";
include_once __DIR__ . "/../../models/filiadoModel.php";
include_once __DIR__ . "/../../models/listaPresencaModel.php";

$cursoPresencialModel = new CursoPresencialModel();
$filiadoRepo = new FiliadoModel();
$presencaRepo = new ListaPresencaModel();

$cursos = $cursoPresencialModel->listarTodos();
$todosFiliados = $filiadoRepo->listarTodosFiliadosConfirmados();

$id_curso_presencial = isset($_GET['id_curso_presencial']) ? intval($_GET['id_curso_presencial']) : 0;
// Se não tiver selecionado curso ainda mas existirem cursos cadastrados, pega o primeiro
if ($id_curso_presencial <= 0 && !empty($cursos)) {
    $id_curso_presencial = intval($cursos[0]['id_curso_presencial']);
}

$cursoAtual = null;
$inscritos = [];
$chamadaSalva = [];
$conteudo_aula = "";
$data_presenca = isset($_GET['data_presenca']) ? $_GET['data_presenca'] : date('Y-m-d');
$subAba = isset($_GET['tab']) ? $_GET['tab'] : 'chamada'; // 'chamada', 'inscritos', 'historico'

if ($id_curso_presencial > 0) {
    $cursoAtual = $cursoPresencialModel->buscarPorId($id_curso_presencial);
    $inscritos = $cursoPresencialModel->listarInscritosComFrequencia($id_curso_presencial);
    $chamadaSalva = $presencaRepo->buscarChamadaPorDataECursoPresencial($id_curso_presencial, $data_presenca);

    // Busca conteúdo da aula do dia
    include_once __DIR__ . "/../../db/conexao.php";
    $db = new Conexao();
    $conn = $db->conectar();
    $stmtCont = $conn->prepare("SELECT conteudo_aula FROM lista_presenca WHERE id_curso_presencial = ? AND data_presenca = ? LIMIT 1");
    $stmtCont->bind_param("is", $id_curso_presencial, $data_presenca);
    $stmtCont->execute();
    $resCont = $stmtCont->get_result()->fetch_assoc();
    if ($resCont) {
        $conteudo_aula = $resCont['conteudo_aula'];
    }
    $stmtCont->close();
}

$aulasRealizadas = $id_curso_presencial > 0 ? $presencaRepo->listarAulasRealizadasCursosPresenciais($id_curso_presencial) : [];
?>

<style>
.btn-chamada-control {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    font-weight: bold;
    font-size: 0.95rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid #dee2e6;
    user-select: none;
}
.btn-chamada-control:hover {
    transform: scale(1.12);
}
.btn-chamada-control.active-p {
    background-color: #28a745;
    border-color: #28a745;
    color: #fff !important;
    box-shadow: 0 4px 10px rgba(40, 167, 69, 0.35);
}
.btn-chamada-control.active-f {
    background-color: #dc3545;
    border-color: #dc3545;
    color: #fff !important;
    box-shadow: 0 4px 10px rgba(220, 53, 69, 0.35);
}
.btn-chamada-control.inactive {
    background-color: #f8f9fa;
    color: #6c757d !important;
}
.btn-chamada-control.inactive:hover {
    background-color: #e2e6ea;
    border-color: #ced4da;
    color: #495057 !important;
}
</style>

<!-- Barra Superior: Seleção e Ações de Cursos Presenciais -->
<div class="card border-0 shadow-sm rounded-lg mb-4">
  <div class="card-body p-4">
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap">
      <div>
        <h5 class="text-danger font-weight-bold mb-1">
          <i class="fa-solid fa-chalkboard-user mr-2"></i>Gestão de Cursos Presenciais & Chamada
        </h5>
        <p class="text-muted small mb-0">Workshops, Seminários Técnicos, Arbitragem e Cursos de Graduação da Instituição.</p>
      </div>
      <div>
        <button type="button" class="btn btn-danger rounded-pill font-weight-bold px-4 shadow-sm" data-toggle="modal" data-target="#modalCriarCursoPresencial">
          <i class="fa-solid fa-plus-circle mr-1"></i> Novo Curso Presencial
        </button>
      </div>
    </div>

    <!-- Seletor do Curso Presencial Atual -->
    <?php if (!empty($cursos)): ?>
      <div class="row align-items-center">
        <div class="col-lg-6 mb-2">
          <form method="get" action="index.php" class="form-inline w-100">
            <input type="hidden" name="pagina" value="chamada">
            <input type="hidden" name="referencia" value="<?php echo htmlspecialchars($referencia); ?>">
            <label class="text-secondary small font-weight-bold text-uppercase mr-2">Selecionar Curso:</label>
            <select name="id_curso_presencial" class="form-control font-weight-bold bg-light border-0 rounded-pill px-3 flex-grow-1" onchange="this.form.submit()">
              <?php foreach ($cursos as $c): ?>
                <option value="<?php echo $c['id_curso_presencial']; ?>" <?php echo ($c['id_curso_presencial'] == $id_curso_presencial) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($c['titulo']); ?> (<?php echo ucfirst($c['status']); ?>) - <?php echo $c['total_aulas']; ?> aulas / <?php echo $c['carga_horaria']; ?>h
                </option>
              <?php endforeach; ?>
            </select>
          </form>
        </div>

        <?php if ($cursoAtual): ?>
          <div class="col-lg-6 mb-2 text-lg-right">
            <!-- Botão Emitir Relatório PDF com FPDF -->
            <a href="../../controllers/gerar_relatorio_presenca_pdf.php?id_curso_presencial=<?php echo $id_curso_presencial; ?>" target="_blank" class="btn btn-sm btn-outline-danger font-weight-bold rounded-pill px-3 mr-1" title="Gerar Relatório de Frequência em PDF com FPDF">
              <i class="fa-solid fa-file-pdf mr-1"></i> Relatório PDF
            </a>

            <!-- Botão Editar Curso -->
            <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold rounded-pill px-3 mr-1" data-toggle="modal" data-target="#modalEditarCursoPresencial<?php echo $id_curso_presencial; ?>">
              <i class="fa-solid fa-pen mr-1"></i> Editar
            </button>

            <!-- Botão Encerrar Curso Presencial (Somente se não estiver encerrado) -->
            <?php if ($cursoAtual['status'] !== 'encerrado'): ?>
              <button type="button" class="btn btn-sm btn-success font-weight-bold rounded-pill px-3 shadow-sm" data-toggle="modal" data-target="#modalEncerrarCursoPresencial<?php echo $id_curso_presencial; ?>">
                <i class="fa-solid fa-award mr-1"></i> Encerrar e Certificar (≥70%)
              </button>
            <?php else: ?>
              <span class="badge badge-secondary px-3 py-2 text-uppercase font-weight-bold rounded-pill">
                <i class="fa-solid fa-check-double mr-1"></i> Curso Encerrado
              </span>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="alert alert-info border-0 rounded-lg mb-0 text-center p-4">
        <i class="fa-solid fa-info-circle mr-2 text-info" style="font-size: 1.5rem;"></i>
        Nenhum curso presencial cadastrado ainda. Clique no botão acima para cadastrar o primeiro workshop/seminário!
      </div>
    <?php endif; ?>
  </div>
</div>

<?php if ($cursoAtual): ?>
  <!-- Card de Detalhes do Curso Presencial -->
  <div class="card border-0 shadow-sm rounded-lg mb-4 bg-light">
    <div class="card-body p-4">
      <div class="row text-center text-md-left">
        <div class="col-md-3 mb-2 border-right">
          <small class="text-secondary font-weight-bold text-uppercase d-block">Ministrante / Sensei</small>
          <strong class="text-dark h6 font-weight-bold"><?php echo htmlspecialchars($cursoAtual['ministrante']); ?></strong>
          <div class="small text-muted"><i class="fa-solid fa-location-dot mr-1 text-danger"></i><?php echo htmlspecialchars($cursoAtual['local'] ?: 'Sede Central'); ?></div>
        </div>
        <div class="col-md-3 mb-2 border-right">
          <small class="text-secondary font-weight-bold text-uppercase d-block">Aulas & Carga Horária</small>
          <strong class="text-dark h6 font-weight-bold"><?php echo count($aulasRealizadas); ?> / <?php echo $cursoAtual['total_aulas']; ?> Aulas Dadas</strong>
          <div class="small text-muted"><i class="fa-solid fa-clock mr-1 text-danger"></i><?php echo $cursoAtual['carga_horaria']; ?> Horas de Treinamento</div>
        </div>
        <div class="col-md-3 mb-2 border-right">
          <small class="text-secondary font-weight-bold text-uppercase d-block">Atletas Inscritos</small>
          <strong class="text-dark h6 font-weight-bold"><?php echo count($inscritos); ?> Atletas</strong>
          <div class="small text-muted">Apenas administradores podem inscrever</div>
        </div>
        <div class="col-md-3 mb-2">
          <small class="text-secondary font-weight-bold text-uppercase d-block">Período / Status</small>
          <span class="badge badge-<?php echo ($cursoAtual['status'] == 'encerrado') ? 'secondary' : (($cursoAtual['status'] == 'em_andamento') ? 'success' : 'warning text-white'); ?> text-uppercase px-2 py-1">
            <?php echo $cursoAtual['status']; ?>
          </span>
          <div class="small text-muted mt-1">Início: <?php echo date('d/m/Y', strtotime($cursoAtual['data_inicio'])); ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Sub-Navegação interna da Gestão do Curso -->
  <ul class="nav nav-tabs border-bottom mb-4">
    <li class="nav-item">
      <a class="nav-link font-weight-bold <?php echo ($subAba == 'chamada') ? 'active text-danger border-bottom-0' : 'text-secondary'; ?>" href="index.php?pagina=chamada&id_curso_presencial=<?php echo $id_curso_presencial; ?>&tab=chamada&data_presenca=<?php echo $data_presenca; ?>">
        <i class="fa-solid fa-clipboard-check mr-1"></i> Fazer Chamada
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link font-weight-bold <?php echo ($subAba == 'inscritos') ? 'active text-danger border-bottom-0' : 'text-secondary'; ?>" href="index.php?pagina=chamada&id_curso_presencial=<?php echo $id_curso_presencial; ?>&tab=inscritos">
        <i class="fa-solid fa-users mr-1"></i> Atletas Inscritos (<?php echo count($inscritos); ?>)
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link font-weight-bold <?php echo ($subAba == 'historico') ? 'active text-danger border-bottom-0' : 'text-secondary'; ?>" href="index.php?pagina=chamada&id_curso_presencial=<?php echo $id_curso_presencial; ?>&tab=historico">
        <i class="fa-solid fa-clock-rotate-left mr-1"></i> Aulas Realizadas (<?php echo count($aulasRealizadas); ?>)
      </a>
    </li>
  </ul>

  <!-- ABA 1: REALIZAR CHAMADA -->
  <?php if ($subAba === 'chamada'): ?>
    <?php if (empty($inscritos)): ?>
      <div class="card border-0 shadow-sm rounded-lg p-5 text-center">
        <i class="fa-solid fa-user-plus text-danger mb-3" style="font-size: 3rem; opacity: 0.3;"></i>
        <h5 class="font-weight-bold text-dark">Nenhum atleta filiado inscrito neste curso ainda</h5>
        <p class="text-muted">Apenas administradores podem inscrever filiados nos cursos presenciais da instituição.</p>
        <div>
          <button type="button" class="btn btn-danger font-weight-bold rounded-pill px-4" data-toggle="modal" data-target="#modalInscreverFiliado<?php echo $id_curso_presencial; ?>">
            <i class="fa-solid fa-user-plus mr-1"></i> Inscrever Atletas Agora
          </button>
        </div>
      </div>
    <?php else: ?>
      <form action="../../controllers/presencaController.php" method="post">
        <input type="hidden" name="tipo" value="salvar_chamada_curso">
        <input type="hidden" name="id_curso_presencial" value="<?php echo $id_curso_presencial; ?>">

        <div class="card border-0 shadow-sm rounded-lg mb-4">
          <div class="card-body p-4">
            <div class="row align-items-center mb-4">
              <div class="col-md-4 mb-3 mb-md-0">
                <label for="data_presenca" class="text-secondary small font-weight-bold text-uppercase d-block">Data da Aula Presencial *</label>
                <input type="date" id="data_presenca" name="data_presenca" value="<?php echo htmlspecialchars($data_presenca); ?>" class="form-control form-control-lg bg-light border-0 shadow-sm" onchange="window.location='index.php?pagina=chamada&id_curso_presencial=<?php echo $id_curso_presencial; ?>&tab=chamada&data_presenca=' + this.value;" required>
              </div>
              <div class="col-md-8">
                <label for="conteudo_aula" class="text-secondary small font-weight-bold text-uppercase d-block">Conteúdo / Módulo Ministrado na Aula</label>
                <input type="text" id="conteudo_aula" name="conteudo_aula" value="<?php echo htmlspecialchars($conteudo_aula); ?>" class="form-control form-control-lg bg-light border-0 shadow-sm" placeholder="Ex: Técnicas de Kumitê de Contato, Aplicação de Kata Kanku Dai, etc.">
              </div>
            </div>

            <!-- Botões de Ação em Massa -->
            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap">
              <span class="small font-weight-bold text-secondary text-uppercase">Lista de Presença dos Inscritos (<?php echo count($inscritos); ?>)</span>
              <div style="gap: 5px;" class="d-flex mt-2 mt-md-0">
                <button type="button" class="btn btn-sm btn-outline-success font-weight-bold rounded-pill px-3" onclick="marcarTodos('P')">
                  <i class="fa-solid fa-check-double mr-1"></i> Todos Presentes
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger font-weight-bold rounded-pill px-3" onclick="marcarTodos('F')">
                  <i class="fa-solid fa-xmark mr-1"></i> Todos Ausentes
                </button>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead>
                  <tr class="text-secondary small font-weight-bold border-bottom">
                    <th scope="col">Atleta Filiado</th>
                    <th scope="col">Dojô de Origem</th>
                    <th scope="col">Graduação</th>
                    <th scope="col" class="text-center">Aproveitamento Acumulado</th>
                    <th scope="col" class="text-center" style="width: 150px;">Chamada do Dia</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($inscritos as $aluno): 
                    $id_fil = $aluno['id_filiado'];
                    $status_atual = isset($chamadaSalva[$id_fil]) ? $chamadaSalva[$id_fil] : 'P';
                    $pct = $aluno['percentual_frequencia'];
                  ?>
                    <input type="hidden" name="filiados_ids[]" value="<?php echo $id_fil; ?>">
                    <tr>
                      <td class="align-middle font-weight-bold text-dark text-capitalize">
                        <?php echo htmlspecialchars($aluno['nome']); ?>
                      </td>
                      <td class="align-middle text-secondary small font-weight-bold">
                        <?php echo htmlspecialchars($aluno['dojo'] ?? 'Dojô Central'); ?>
                      </td>
                      <td class="align-middle text-dark small text-capitalize">
                        <?php echo htmlspecialchars($aluno['graduacao'] ?? 'N/A'); ?>
                      </td>
                      <td class="align-middle text-center">
                        <div class="d-flex align-items-center justify-content-center">
                          <span class="badge badge-<?php echo ($pct >= 70) ? 'success' : 'danger'; ?> font-weight-bold px-2 py-1 mr-2" style="font-size: 0.75rem;">
                            <?php echo $pct; ?>%
                          </span>
                          <small class="text-muted">(<?php echo $aluno['total_presencas']; ?>P / <?php echo $aluno['total_faltas']; ?>F)</small>
                        </div>
                      </td>
                      <td class="align-middle text-center">
                        <!-- Input escondido que guarda o valor 'P' ou 'F' -->
                        <input type="hidden" name="status[<?php echo $id_fil; ?>]" id="status_input_<?php echo $id_fil; ?>" value="<?php echo $status_atual; ?>">
                        
                        <div class="d-inline-flex align-items-center justify-content-center" style="gap: 8px;">
                          <!-- Botão Presente -->
                          <div class="btn-chamada-control <?php echo ($status_atual === 'P') ? 'active-p' : 'inactive'; ?>" id="btn_p_<?php echo $id_fil; ?>" onclick="setPresenca(<?php echo $id_fil; ?>, 'P')" title="Marcar Presente">
                            P
                          </div>
                          <!-- Botão Falta -->
                          <div class="btn-chamada-control <?php echo ($status_atual === 'F') ? 'active-f' : 'inactive'; ?>" id="btn_f_<?php echo $id_fil; ?>" onclick="setPresenca(<?php echo $id_fil; ?>, 'F')" title="Marcar Falta">
                            F
                          </div>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <div class="mt-4 text-right">
              <button type="submit" class="btn btn-danger font-weight-bold rounded-pill px-5 py-2 shadow-sm">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Gravar Chamada do Curso
              </button>
            </div>
          </div>
        </div>
      </form>
    <?php endif; ?>

  <!-- ABA 2: GERENCIAR INSCRITOS -->
  <?php elseif ($subAba === 'inscritos'): ?>
    <div class="card border-0 shadow-sm rounded-lg mb-4">
      <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
          <div>
            <h5 class="text-danger font-weight-bold mb-1">
              <i class="fa-solid fa-user-group mr-2"></i>Atletas Filiados Inscritos neste Curso
            </h5>
            <p class="text-muted small mb-0">Somente administradores da instituição podem matricular e desmatricular filiados.</p>
          </div>
          <button type="button" class="btn btn-danger font-weight-bold rounded-pill px-4 shadow-sm" data-toggle="modal" data-target="#modalInscreverFiliado<?php echo $id_curso_presencial; ?>">
            <i class="fa-solid fa-user-plus mr-1"></i> Inscrever Atleta Filiado
          </button>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr class="text-secondary small font-weight-bold border-bottom">
                <th scope="col">Atleta Filiado</th>
                <th scope="col">Dojô de Origem</th>
                <th scope="col">Graduação</th>
                <th scope="col">Data Inscrição</th>
                <th scope="col" class="text-center">Presenças / Faltas</th>
                <th scope="col" class="text-center">Frequência</th>
                <th scope="col" class="text-center">Apto Certificado</th>
                <th scope="col" class="text-center" style="width: 90px;">Ação</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($inscritos)): ?>
                <tr>
                  <td colspan="8" class="text-center py-4 text-muted">Nenhum atleta inscrito. Use o botão acima para adicionar.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($inscritos as $aluno): 
                  $pct = $aluno['percentual_frequencia'];
                  $apto = $aluno['apto_certificado'];
                ?>
                  <tr>
                    <td class="align-middle font-weight-bold text-dark text-capitalize">
                      <?php echo htmlspecialchars($aluno['nome']); ?><br>
                      <small class="text-muted font-weight-normal"><?php echo htmlspecialchars($aluno['email'] ?: $aluno['telefone']); ?></small>
                    </td>
                    <td class="align-middle text-secondary small font-weight-bold">
                      <?php echo htmlspecialchars($aluno['dojo'] ?? 'Dojô Central'); ?>
                    </td>
                    <td class="align-middle text-dark small text-capitalize">
                      <?php echo htmlspecialchars($aluno['graduacao'] ?? 'N/A'); ?>
                    </td>
                    <td class="align-middle text-muted small">
                      <?php echo date('d/m/Y', strtotime($aluno['data_inscricao'])); ?>
                    </td>
                    <td class="align-middle text-center font-weight-bold">
                      <span class="text-success"><?php echo $aluno['total_presencas']; ?>P</span> / 
                      <span class="text-danger"><?php echo $aluno['total_faltas']; ?>F</span>
                    </td>
                    <td class="align-middle text-center">
                      <span class="badge badge-<?php echo ($pct >= 70) ? 'success' : 'danger'; ?> font-weight-bold px-2 py-1" style="font-size: 0.75rem;">
                        <?php echo $pct; ?>%
                      </span>
                    </td>
                    <td class="align-middle text-center">
                      <?php if ($apto): ?>
                        <span class="badge badge-success px-2 py-1"><i class="fa-solid fa-check mr-1"></i>APTO (≥70%)</span>
                      <?php else: ?>
                        <span class="badge badge-danger px-2 py-1"><i class="fa-solid fa-xmark mr-1"></i>REPROVADO (&lt;70%)</span>
                      <?php endif; ?>
                    </td>
                    <td class="align-middle text-center">
                      <form action="../../controllers/dojoGerenciamentoController.php" method="post" onsubmit="return confirm('Deseja desinscrever este filiado do curso?');" class="d-inline">
                        <input type="hidden" name="tipo" value="remover_filiado_curso">
                        <input type="hidden" name="id_curso_presencial" value="<?php echo $id_curso_presencial; ?>">
                        <input type="hidden" name="id_filiado" value="<?php echo $aluno['id_filiado']; ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger border-0 rounded-circle" title="Remover Inscrição" style="width: 32px; height: 32px; padding: 5px 0;">
                          <i class="fa-solid fa-trash"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  <!-- ABA 3: HISTÓRICO DE AULAS DADAS -->
  <?php elseif ($subAba === 'historico'): ?>
    <div class="card border-0 shadow-sm rounded-lg mb-4">
      <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
          <div>
            <h5 class="text-danger font-weight-bold mb-1">
              <i class="fa-solid fa-calendar-check mr-2"></i>Aulas Registradas do Curso Presencial
            </h5>
            <p class="text-muted small mb-0">Total programado: <?php echo $cursoAtual['total_aulas']; ?> aulas | Total ministrado até o momento: <?php echo count($aulasRealizadas); ?> aulas.</p>
          </div>
          <a href="../../controllers/gerar_relatorio_presenca_pdf.php?id_curso_presencial=<?php echo $id_curso_presencial; ?>" target="_blank" class="btn btn-outline-danger rounded-pill font-weight-bold px-3">
            <i class="fa-solid fa-file-pdf mr-1"></i> Exportar Folha de Chamada (PDF)
          </a>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead>
              <tr class="text-secondary small font-weight-bold border-bottom">
                <th scope="col">Data da Aula</th>
                <th scope="col">Conteúdo / Módulo Ministrado</th>
                <th scope="col" class="text-center">Alunos Listados</th>
                <th scope="col" class="text-center">Presentes</th>
                <th scope="col" class="text-center">Ausentes</th>
                <th scope="col" class="text-center" style="width: 110px;">Ações</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($aulasRealizadas)): ?>
                <tr>
                  <td colspan="6" class="text-center py-4 text-muted">Nenhuma aula registrada ainda para este curso presencial.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($aulasRealizadas as $aula): ?>
                  <tr>
                    <td class="align-middle font-weight-bold text-dark">
                      <?php echo date('d/m/Y', strtotime($aula['data_presenca'])); ?>
                    </td>
                    <td class="align-middle text-dark">
                      <?php echo !empty($aula['conteudo_aula']) ? htmlspecialchars($aula['conteudo_aula']) : '<span class="text-muted italic">Sem descrição</span>'; ?>
                    </td>
                    <td class="align-middle text-center font-weight-bold text-secondary">
                      <?php echo $aula['total_alunos']; ?>
                    </td>
                    <td class="align-middle text-center font-weight-bold text-success">
                      <?php echo $aula['total_presentes']; ?>
                    </td>
                    <td class="align-middle text-center font-weight-bold text-danger">
                      <?php echo $aula['total_faltas']; ?>
                    </td>
                    <td class="align-middle text-center">
                      <!-- Editar Chamada desta Data -->
                      <a href="index.php?pagina=chamada&id_curso_presencial=<?php echo $id_curso_presencial; ?>&tab=chamada&data_presenca=<?php echo $aula['data_presenca']; ?>" class="btn btn-sm btn-outline-primary border-0 rounded-circle mr-1" title="Editar chamada desta aula" style="width: 32px; height: 32px; padding: 5px 0;">
                        <i class="fa-solid fa-pen"></i>
                      </a>

                      <!-- Excluir Registro de Aula -->
                      <form action="../../controllers/presencaController.php" method="post" onsubmit="return confirm('Deseja excluir o registro desta aula?');" class="d-inline">
                        <input type="hidden" name="tipo" value="excluir_aula_curso">
                        <input type="hidden" name="id_curso_presencial" value="<?php echo $id_curso_presencial; ?>">
                        <input type="hidden" name="data_presenca" value="<?php echo $aula['data_presenca']; ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger border-0 rounded-circle" title="Excluir aula" style="width: 32px; height: 32px; padding: 5px 0;">
                          <i class="fa-solid fa-trash"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php endif; ?>

<?php endif; ?>

<script>
function setPresenca(idFiliado, status) {
    document.getElementById('status_input_' + idFiliado).value = status;
    var btnP = document.getElementById('btn_p_' + idFiliado);
    var btnF = document.getElementById('btn_f_' + idFiliado);
    if (status === 'P') {
        btnP.classList.remove('inactive');
        btnP.classList.add('active-p');
        btnF.classList.remove('active-f');
        btnF.classList.add('inactive');
    } else {
        btnF.classList.remove('inactive');
        btnF.classList.add('active-f');
        btnP.classList.remove('active-p');
        btnP.classList.add('inactive');
    }
}

function marcarTodos(status) {
    var inputs = document.querySelectorAll("input[id^='status_input_']");
    inputs.forEach(function(input) {
        var idFiliado = input.id.replace('status_input_', '');
        setPresenca(idFiliado, status);
    });
}
</script>
