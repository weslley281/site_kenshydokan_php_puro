<?php
include_once "menu.php";
include_once __DIR__ . "/../../models/filiadoModel.php";
include_once __DIR__ . "/../../models/graduacaoModel.php";
include_once __DIR__ . "/../../models/estadoModel.php";
include_once __DIR__ . "/../../models/arteModel.php";

if (isset($_SESSION["id_usuario"]) && $_SESSION['nivel'] == "admin") {

	// Busca o filiado pelo ID
	$id_filiado = isset($_GET['id']) ? intval($_GET['id']) : 0;
	$filiadoRepositorio = new FiliadoModel();
	$filiado = $filiadoRepositorio->buscarFiliadoPorId($id_filiado);

	if (!$filiado) {
		echo "<div class='container py-5'><div class='alert alert-danger'>Filiado não encontrado!</div></div>";
		include "rodape.php";
		exit;
	}

    // Carregar dados de suporte
    $graduacaoRepositorio = new Graduacao();
    $graduacoes = $graduacaoRepositorio->listarGraduacoes();

    $arteRepositorio = new ArteMarcial();
    $artes_marciais = $arteRepositorio->listarArtes();

    // Carregar graduações salvas do filiado
    $graduacoes_salvas = $filiadoRepositorio->buscarGraduacoesFiliado($id_filiado);

    // Carregar histórico de graduações salvo e lista de instrutores
    $historico_salvo = $filiadoRepositorio->buscarHistoricoFiliado($id_filiado);
    $lista_instrutores = $filiadoRepositorio->listarInstrutores();
?>
  <div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
      <h2 class="font-weight-bold text-dark mb-0">Editar Filiado</h2>
      <a href="index.php?pagina=filiados" class="btn btn-outline-secondary font-weight-bold rounded-pill shadow-sm px-4">
        <i class="fas fa-arrow-left mr-2"></i> Voltar para Filiados
      </a>
    </div>

    <div class="card border-0 shadow-sm rounded-lg">
      <div class="card-body p-4">
        <form enctype="multipart/form-data" action="../../controllers/filiadoController.php" method="post">
          <input type="hidden" name="tipo" value="editar">
          <input type="hidden" name="id_filiado" value="<?php echo $filiado->getIdFiliado(); ?>">

          <h5 class="text-danger font-weight-bold mb-3"><i class="fa-solid fa-user-pen mr-2"></i>Informações Pessoais</h5>

          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="nome" class="text-secondary small font-weight-bold text-uppercase">Nome Completo</label>
              <input id="nome" type="text" class="form-control form-control-lg bg-light border-0 shadow-sm" name="nome" value="<?php echo htmlspecialchars($filiado->getNome()); ?>" required autofocus>
            </div>
            <div class="form-group col-md-6">
              <label for="email" class="text-secondary small font-weight-bold text-uppercase">E-mail</label>
              <input id="email" type="email" class="form-control form-control-lg bg-light border-0 shadow-sm" name="email" value="<?php echo htmlspecialchars($filiado->getEmail()); ?>" placeholder="contato@filiado.com" required>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group col-md-4">
              <label for="codigo" class="text-secondary small font-weight-bold text-uppercase">Código</label>
              <input id="codigo" type="text" class="form-control form-control-lg bg-light border-0 shadow-sm" name="codigo" value="<?php echo htmlspecialchars($filiado->getCodigo()); ?>" required>
            </div>
            <div class="form-group col-md-4">
              <label for="data_nascimento" class="text-secondary small font-weight-bold text-uppercase">Data de Nascimento</label>
              <input id="data_nascimento" type="date" class="form-control form-control-lg bg-light border-0 shadow-sm" name="data_nascimento" value="<?php echo htmlspecialchars($filiado->getDataNascimento()); ?>" required>
            </div>
            <div class="form-group col-md-4">
              <label for="dojo" class="text-secondary small font-weight-bold text-uppercase">Dojo</label>
              <input id="dojo" type="text" class="form-control form-control-lg bg-light border-0 shadow-sm" name="dojo" value="<?php echo htmlspecialchars($filiado->getDojo()); ?>" required>
            </div>
          </div>

          <!-- Seção de Graduações Dinâmicas -->
          <h5 class="text-danger font-weight-bold mb-3 mt-4"><i class="fa-solid fa-medal mr-2"></i>Graduações em Artes Marciais</h5>
          <div class="card bg-light border-0 p-4 mb-4 rounded-lg">
              <div id="graduacoes-dinamicas-container" class="mb-3">
                  <!-- Linhas dinâmicas inseridas via JavaScript -->
              </div>
              <div>
                  <button type="button" id="btn-adicionar-graduacao" class="btn btn-sm btn-danger font-weight-bold rounded-pill shadow-sm px-4">
                      <i class="fas fa-plus mr-1"></i> Adicionar Graduação
                  </button>
              </div>
          </div>

          <!-- Seção Opcional: Histórico de Graduações -->
          <h5 class="text-danger font-weight-bold mb-2 mt-4">
              <i class="fa-solid fa-clock-rotate-left mr-2"></i>Histórico de Graduações
              <span class="badge badge-secondary font-weight-normal ml-2" style="font-size: 0.7rem;">Opcional</span>
          </h5>
          <p class="text-muted small mb-3">
              Registre a trajetória cronológica de graduações do atleta. Este bloco é opcional e será exibido em ordem cronológica no perfil público.
          </p>
          <div class="card bg-light border-0 p-4 mb-4 rounded-lg">
              <div id="historico-dinamico-container" class="mb-3">
                  <!-- Linhas dinâmicas do histórico inseridas via JavaScript -->
              </div>
              <div>
                  <button type="button" id="btn-adicionar-historico" class="btn btn-sm btn-outline-danger font-weight-bold rounded-pill shadow-sm px-4">
                      <i class="fas fa-plus mr-1"></i> Adicionar Registro ao Histórico
                  </button>
              </div>
          </div>

          <hr class="my-4">

          <h5 class="text-danger font-weight-bold mb-3"><i class="fa-solid fa-map-location-dot mr-2"></i>Contato e Endereço</h5>

          <div class="form-row">
            <div class="form-group col-md-3">
              <label for="telefone" class="text-secondary small font-weight-bold text-uppercase">Telefone / Celular</label>
              <input id="telefone" type="text" class="form-control form-control-lg bg-light border-0 shadow-sm" name="telefone" value="<?php echo htmlspecialchars($filiado->getTelefone()); ?>" onkeypress="mask(this, mphone);" onblur="mask(this, mphone);" required>
            </div>
            <div class="form-group col-md-6">
              <label for="endereco" class="text-secondary small font-weight-bold text-uppercase">Endereço</label>
              <input id="endereco" type="text" class="form-control form-control-lg bg-light border-0 shadow-sm" name="endereco" value="<?php echo htmlspecialchars($filiado->getEndereco()); ?>" placeholder="Rua, Número, Bairro" required>
            </div>
            <div class="form-group col-md-3">
              <label for="cidade" class="text-secondary small font-weight-bold text-uppercase">Cidade</label>
              <input id="cidade" type="text" class="form-control form-control-lg bg-light border-0 shadow-sm" name="cidade" value="<?php echo htmlspecialchars($filiado->getCidade()); ?>" required>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="id_estado" class="text-secondary small font-weight-bold text-uppercase">Estado</label>
              <select id="id_estado" class="form-control form-control-lg bg-light border-0 shadow-sm" name="id_estado" required>
                <?php
                $estadoModelRepo = new EstadoModel();
                $estados = $estadoModelRepo->listarTodos();
                foreach ($estados as $dado) {
                  $selected = $dado["id_estado"] == $filiado->getIdEstado() ? 'selected' : '';
                  echo '<option value="' . $dado["id_estado"] . '" ' . $selected . '>' . htmlspecialchars($dado["estado"]) . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="form-group col-md-6">
              <label for="confirmacao" class="text-secondary small font-weight-bold text-uppercase">Confirmado?</label>
              <select id="confirmacao" class="form-control form-control-lg bg-light border-0 shadow-sm" name="confirmacao" required>
                <option value="sim" <?php echo $filiado->getConfirmacao() == 'sim' ? 'selected' : ''; ?>>Sim</option>
                <option value="nao" <?php echo $filiado->getConfirmacao() == 'nao' ? 'selected' : ''; ?>>Não</option>
              </select>
            </div>
          </div>

          <div class="mt-4">
            <button type="submit" class="btn btn-danger font-weight-bold rounded-pill shadow-sm px-5 py-2 mr-2">
              <i class="fas fa-save mr-2"></i> Salvar Alterações
            </button>
            <a href="index.php?pagina=filiados" class="btn btn-light font-weight-bold rounded-pill shadow-sm px-5 py-2 border">
              Cancelar
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
  document.addEventListener("DOMContentLoaded", function() {
      const container = document.getElementById("graduacoes-dinamicas-container");
      const btnAdd = document.getElementById("btn-adicionar-graduacao");
      let indiceRow = 0;

      const listaArtes = <?php echo json_encode($artes_marciais); ?>;
      const listaGraduacoes = <?php echo json_encode($graduacoes); ?>;

      function criarLinhaGraduacao(idArte = "", idGraduacao = "") {
          const row = document.createElement("div");
          row.className = "row align-items-center mb-2 dynamic-graduacao-row";
          row.id = `grad-row-${indiceRow}`;

          // Options de Artes
          let artesOptions = '<option value="">Selecione a Arte Marcial...</option>';
          listaArtes.forEach(a => {
              const selected = a.id_arte == idArte ? "selected" : "";
              artesOptions += `<option value="${a.id_arte}" ${selected}>${a.nome}</option>`;
          });

          // Options de Graduações
          let graduacoesOptions = '<option value="">Selecione a Graduação...</option>';
          listaGraduacoes.forEach(g => {
              const selected = g.id_graduacao == idGraduacao ? "selected" : "";
              graduacoesOptions += `<option value="${g.id_graduacao}" ${selected}>${g.graduacao}</option>`;
          });

          row.innerHTML = `
              <div class="col-md-6 mb-2 mb-md-0">
                  <select name="graduacoes[${indiceRow}][id_arte]" class="form-control bg-white border-0 shadow-sm" required>
                      ${artesOptions}
                  </select>
              </div>
              <div class="col-md-5 mb-2 mb-md-0">
                  <select name="graduacoes[${indiceRow}][id_graduacao]" class="form-control bg-white border-0 shadow-sm" required>
                      ${graduacoesOptions}
                  </select>
              </div>
              <div class="col-md-1 text-center">
                  <button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle btn-remover-row" data-row-id="grad-row-${indiceRow}">
                      <i class="fa-solid fa-trash-can"></i>
                  </button>
              </div>
          `;

          container.appendChild(row);
          
          // Ativar remoção
          row.querySelector(".btn-remover-row").addEventListener("click", function() {
              const rowId = this.getAttribute("data-row-id");
              document.getElementById(rowId).remove();
          });

          indiceRow++;
      }

      btnAdd.addEventListener("click", () => criarLinhaGraduacao());

      // Popular com as graduações salvas do filiado
      <?php if (!empty($graduacoes_salvas)): ?>
          <?php foreach ($graduacoes_salvas as $gs): ?>
              criarLinhaGraduacao("<?php echo $gs['id_arte']; ?>", "<?php echo $gs['id_graduacao']; ?>");
          <?php endforeach; ?>
      <?php else: ?>
          // Linha inicial padrão em branco
          criarLinhaGraduacao("1", "");
      <?php endif; ?>

      // ==========================================
      // HISTÓRICO DE GRADUAÇÕES (OPCIONAL)
      // ==========================================
      const histContainer = document.getElementById("historico-dinamico-container");
      const btnAddHist = document.getElementById("btn-adicionar-historico");
      let indiceHist = 0;

      const listaInstrutores = <?php echo json_encode($lista_instrutores); ?>;
      const historicoSalvo = <?php echo json_encode($historico_salvo); ?>;

      function escaparHtml(str) {
          if (str === null || str === undefined) return "";
          return String(str)
              .replace(/&/g, "&amp;")
              .replace(/</g, "&lt;")
              .replace(/>/g, "&gt;")
              .replace(/"/g, "&quot;")
              .replace(/'/g, "&#039;");
      }

      function inicializarSelect2Instrutor(selectEl) {
          if (typeof window.jQuery !== "undefined" && window.jQuery.fn && window.jQuery.fn.select2) {
              const $sel = window.jQuery(selectEl);
              if (!$sel.hasClass("select2-hidden-accessible")) {
                  $sel.select2({
                      width: "100%",
                      language: "pt-BR",
                      placeholder: "Selecione o professor responsável...",
                      allowClear: true
                  });
              }
          }
      }

      function criarLinhaHistorico(dados = {}) {
          const idx = indiceHist++;
          const idArte = dados.id_arte || "";
          const idGraduacao = dados.id_graduacao || "";
          const dataGrad = dados.data_graduacao || "";
          const idInstrutor = dados.id_instrutor || "";
          const instrutorExterno = dados.instrutor_externo || "";
          const tipoGrad = dados.tipo_graduacao === "externa" ? "externa" : "interna";
          const instituicao = dados.instituicao || (tipoGrad === "interna" ? "Instituto Kenshydokan" : "");
          const observacao = dados.observacao || "";

          const card = document.createElement("div");
          card.className = "card border-0 shadow-sm mb-3 p-3 bg-white dynamic-historico-row";
          card.id = `hist-row-${idx}`;

          let artesOptions = '<option value="">Selecione a Arte Marcial...</option>';
          listaArtes.forEach(a => {
              const selected = String(a.id_arte) === String(idArte) ? "selected" : "";
              artesOptions += `<option value="${a.id_arte}" ${selected}>${escaparHtml(a.nome)}</option>`;
          });

          let graduacoesOptions = '<option value="">Selecione a Graduação...</option>';
          listaGraduacoes.forEach(g => {
              const selected = String(g.id_graduacao) === String(idGraduacao) ? "selected" : "";
              graduacoesOptions += `<option value="${g.id_graduacao}" ${selected}>${escaparHtml(g.graduacao)}</option>`;
          });

          let instrutoresOptions = '<option value="">Selecione o professor responsável...</option>';
          listaInstrutores.forEach(inst => {
              const selected = String(inst.id_filiado) === String(idInstrutor) ? "selected" : "";
              const label = inst.dojo ? `${inst.nome} (${inst.dojo})` : inst.nome;
              instrutoresOptions += `<option value="${inst.id_filiado}" ${selected}>${escaparHtml(label)}</option>`;
          });

          const isExterna = tipoGrad === "externa";

          card.innerHTML = `
              <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                  <span class="small font-weight-bold text-uppercase text-secondary">
                      <i class="fa-solid fa-ribbon text-danger mr-1"></i> Registro de Graduação
                  </span>
                  <button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-pill btn-remover-hist" data-row-id="hist-row-${idx}">
                      <i class="fa-solid fa-trash-can mr-1"></i> Remover
                  </button>
              </div>
              <div class="form-row">
                  <div class="form-group col-md-4 mb-2">
                      <label class="small font-weight-bold text-secondary mb-1">Arte Marcial *</label>
                      <select name="historico[${idx}][id_arte]" class="form-control bg-light border-0" required>
                          ${artesOptions}
                      </select>
                  </div>
                  <div class="form-group col-md-4 mb-2">
                      <label class="small font-weight-bold text-secondary mb-1">Graduação *</label>
                      <select name="historico[${idx}][id_graduacao]" class="form-control bg-light border-0" required>
                          ${graduacoesOptions}
                      </select>
                  </div>
                  <div class="form-group col-md-4 mb-2">
                      <label class="small font-weight-bold text-secondary mb-1">Data da Graduação *</label>
                      <input type="date" name="historico[${idx}][data_graduacao]" class="form-control bg-light border-0" value="${escaparHtml(dataGrad)}" required>
                  </div>
              </div>
              <div class="form-row">
                  <div class="form-group col-md-4 mb-2">
                      <label class="small font-weight-bold text-secondary mb-1">Tipo de Graduação *</label>
                      <select name="historico[${idx}][tipo_graduacao]" class="form-control bg-light border-0 select-tipo-graduacao" required>
                          <option value="interna" ${!isExterna ? "selected" : ""}>Interna (Instituto Kenshydokan)</option>
                          <option value="externa" ${isExterna ? "selected" : ""}>Externa (Outra Instituição)</option>
                      </select>
                  </div>
                  <div class="form-group col-md-4 mb-2">
                      <label class="small font-weight-bold text-secondary mb-1">Instituição</label>
                      <input type="text" name="historico[${idx}][instituicao]" class="form-control bg-light border-0 input-instituicao" value="${escaparHtml(instituicao)}" placeholder="Nome da instituição" ${!isExterna ? "readonly" : "required"}>
                  </div>
                  <div class="form-group col-md-4 mb-2">
                      <label class="small font-weight-bold text-secondary mb-1">Professor Responsável (Instituto)</label>
                      <select name="historico[${idx}][id_instrutor]" class="form-control bg-light border-0 js-select2-instrutor">
                          ${instrutoresOptions}
                      </select>
                  </div>
              </div>
              <div class="form-row">
                  <div class="form-group col-md-5 mb-0 wrap-instrutor-externo" style="${isExterna ? "" : "display:none;"}">
                      <label class="small font-weight-bold text-secondary mb-1">Professor Externo (se não cadastrado)</label>
                      <input type="text" name="historico[${idx}][instrutor_externo]" class="form-control bg-light border-0" value="${escaparHtml(instrutorExterno)}" placeholder="Nome do professor/mestre externo">
                  </div>
                  <div class="form-group ${isExterna ? "col-md-7" : "col-md-12"} mb-0 wrap-observacao">
                      <label class="small font-weight-bold text-secondary mb-1">Observação (opcional)</label>
                      <input type="text" name="historico[${idx}][observacao]" class="form-control bg-light border-0" value="${escaparHtml(observacao)}" placeholder="Ex: Banca examinadora, local, número de registro...">
                  </div>
              </div>
          `;

          histContainer.appendChild(card);

          // Alternar comportamento Interna / Externa
          const selectTipo = card.querySelector(".select-tipo-graduacao");
          const inputInst = card.querySelector(".input-instituicao");
          const wrapExt = card.querySelector(".wrap-instrutor-externo");
          const wrapObs = card.querySelector(".wrap-observacao");

          selectTipo.addEventListener("change", function() {
              if (this.value === "interna") {
                  inputInst.value = "Instituto Kenshydokan";
                  inputInst.readOnly = true;
                  inputInst.required = false;
                  wrapExt.style.display = "none";
                  wrapObs.classList.remove("col-md-7");
                  wrapObs.classList.add("col-md-12");
              } else {
                  if (inputInst.value === "Instituto Kenshydokan") {
                      inputInst.value = "";
                  }
                  inputInst.readOnly = false;
                  inputInst.required = true;
                  wrapExt.style.display = "";
                  wrapObs.classList.remove("col-md-12");
                  wrapObs.classList.add("col-md-7");
              }
          });

          // Remover linha
          card.querySelector(".btn-remover-hist").addEventListener("click", function() {
              const rowId = this.getAttribute("data-row-id");
              document.getElementById(rowId).remove();
          });

          // Inicializar Select2 se jQuery/Select2 já estiver carregado
          const selectInstrutor = card.querySelector(".js-select2-instrutor");
          inicializarSelect2Instrutor(selectInstrutor);
      }

      btnAddHist.addEventListener("click", () => criarLinhaHistorico());

      // Popular histórico já salvo (se houver; se não houver, fica vazio pois é opcional)
      if (Array.isArray(historicoSalvo) && historicoSalvo.length > 0) {
          historicoSalvo.forEach(item => criarLinhaHistorico(item));
      }

      // Garante inicialização do Select2 após o rodape.php carregar jQuery + select2.min.js
      window.addEventListener("load", function() {
          document.querySelectorAll(".js-select2-instrutor").forEach(el => inicializarSelect2Instrutor(el));
      });
  });
  </script>

<?php
  include "rodape.php";
} else {
  echo "<script language='javascript'>window.location='../login.php'; </script>";
}
?>