<?php
$pageTitle = "Consulta de Filiado | Instituto Kenshydokan";
$pageDescription = "Consulta pública de autenticidade de filiação e emissão de certidão do Instituto Kenshydokan.";
include "menu.php";
include_once "../models/filiadoModel.php";
include_once "../db/conexao.php";

$termo_busca = isset($_GET['busca']) ? trim($_GET['busca']) : (isset($_GET['id']) ? trim($_GET['id']) : (isset($_GET['id_filiado']) ? trim($_GET['id_filiado']) : ''));

// Se o termo for no formato FIL-152-XXXXXX extrai o ID
$id_filiado = 0;
if (preg_match('/^FIL-(\d+)/i', $termo_busca, $m)) {
    $id_filiado = intval($m[1]);
} elseif (is_numeric($termo_busca)) {
    $id_filiado = intval($termo_busca);
}

$filiadoModel = new FiliadoModel();
$filiado = null;

if ($id_filiado > 0) {
    $filiado = $filiadoModel->buscarFiliadoPorId($id_filiado);
}

// Se não achou por ID direto mas foi digitado um código ou termo, tentar buscar por código de filiado
if (!$filiado && !empty($termo_busca)) {
    $cAux = new Conexao();
    $connAux = $cAux->conectar();
    $stmtCod = $connAux->prepare("SELECT id_filiado FROM filiados WHERE codigo = ? OR id_filiado = ? LIMIT 1");
    if ($stmtCod) {
        $stmtCod->bind_param("ss", $termo_busca, $termo_busca);
        $stmtCod->execute();
        $rCod = $stmtCod->get_result();
        if ($rowCod = $rCod->fetch_assoc()) {
            $id_filiado = intval($rowCod['id_filiado']);
            $filiado = $filiadoModel->buscarFiliadoPorId($id_filiado);
        }
        $stmtCod->close();
    }
}

$graduacoes = ($filiado) ? $filiadoModel->buscarGraduacoesFiliado($id_filiado) : [];

$dbConn = new Conexao();
$conexao = $dbConn->conectar();
$fotoFiliado = '../img/sem_imagem.png';

if ($filiado) {
    $stmt = $conexao->prepare("
        SELECT img.nome AS imagem_nome 
        FROM usuarios u 
        LEFT JOIN imagens img ON u.id_imagem = img.id_imagem 
        WHERE u.id_fil = ? 
        LIMIT 1
    ");
    if ($stmt) {
        $stmt->bind_param("i", $id_filiado);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            if (!empty($row['imagem_nome']) && file_exists(__DIR__ . '/../img/' . $row['imagem_nome'])) {
                $fotoFiliado = '../img/' . $row['imagem_nome'];
            }
        }
        $stmt->close();
    }
}
?>

<div class="container py-5">
    <!-- Formulário de Consulta / Verificação Rápida -->
    <div class="row justify-content-center mb-4">
        <div class="col-lg-9 col-md-11">
            <div class="card border-0 shadow-sm bg-white p-3 rounded-lg">
                <form action="filiado.php" method="GET" class="form-row align-items-center">
                    <div class="col-md-8 mb-2 mb-md-0">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-0"><i class="fa-solid fa-qrcode text-danger"></i></span>
                            </div>
                            <input type="text" name="busca" class="form-control bg-light border-0" placeholder="Digite o ID do filiado ou código de verificação (Ex: 152 ou FIL-152-XXXXXX)" value="<?php echo htmlspecialchars($termo_busca); ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-danger btn-block font-weight-bold rounded-pill shadow-sm">
                            <i class="fa-solid fa-magnifying-glass mr-1"></i> Verificar Certidão / ID
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php if (!$filiado): ?>
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="card border-0 shadow-sm p-5 bg-white rounded-lg">
                    <i class="fa-solid fa-circle-exclamation fa-4x text-danger mb-3"></i>
                    <h3 class="font-weight-bold text-dark">Filiado não encontrado</h3>
                    <p class="text-muted">O código ou identificador informado <strong>"<?php echo htmlspecialchars($termo_busca); ?>"</strong> não corresponde a nenhum filiado cadastrado.</p>
                    <a href="filiados.php" class="btn btn-outline-danger font-weight-bold rounded-pill px-4 shadow-sm mt-3">
                        <i class="fa-solid fa-arrow-left mr-2"></i> Ver Todos os Filiados
                    </a>
                </div>
            </div>
        </div>
    <?php else: 
        $nome = $filiado->getNome();
        $codigo = $filiado->getCodigo() ? $filiado->getCodigo() : $id_filiado;
        $dojo = $filiado->getDojo() ? $filiado->getDojo() : 'Kenshydokan';
        $confirmacao = strtolower(trim((string)$filiado->getConfirmacao()));
        $ativo = ($confirmacao === 'sim' || $confirmacao === 'ativo');
        $cidade = $filiado->getCidade() ? $filiado->getCidade() : 'Não informada';
    ?>
        <div class="row justify-content-center">
            <div class="col-lg-9 col-md-11">
                <!-- Card de Apresentação do Filiado -->
                <div class="card border-0 shadow rounded-lg overflow-hidden bg-white mb-4">
                    <div class="bg-dark text-white p-4 d-flex flex-column flex-md-row justify-content-between align-items-center border-bottom border-danger" style="border-bottom-width: 4px !important;">
                        <div class="d-flex align-items-center mb-3 mb-md-0">
                            <img src="../img/wkka.jpg" alt="Logo Kenshydokan" width="55" height="55" class="rounded-circle mr-3 border border-light">
                            <div>
                                <span class="badge badge-danger text-uppercase px-2 py-1 small">Registro Oficial</span>
                                <h4 class="font-weight-bold mb-0 text-white">Consulta de Filiado</h4>
                            </div>
                        </div>
                        <a href="../controllers/gerar_certidao_filiacao.php?id=<?php echo $id_filiado; ?>" target="_blank" class="btn btn-danger btn-lg font-weight-bold rounded-pill px-4 shadow">
                            <i class="fa-solid fa-file-pdf mr-2"></i> Baixar Certidão de Filiação
                        </a>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <div class="row align-items-center">
                            <div class="col-md-4 text-center mb-4 mb-md-0">
                                <img src="<?php echo $fotoFiliado; ?>" alt="<?php echo htmlspecialchars($nome); ?>" class="rounded-circle shadow img-thumbnail" style="width: 170px; height: 170px; object-fit: cover; object-position: center top;">
                                <div class="mt-3">
                                    <?php if ($ativo): ?>
                                        <span class="badge badge-success px-3 py-2 rounded-pill font-weight-bold" style="font-size: 0.85rem;">
                                            <i class="fa-solid fa-circle-check mr-1"></i> FILIAÇÃO ATIVA
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-warning px-3 py-2 rounded-pill font-weight-bold" style="font-size: 0.85rem;">
                                            <i class="fa-solid fa-clock mr-1"></i> FILIAÇÃO PENDENTE
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-8 pl-md-4">
                                <span class="text-secondary small font-weight-bold text-uppercase">Nome do Filiado</span>
                                <h2 class="font-weight-bold text-dark mb-3 text-capitalize"><?php echo htmlspecialchars($nome); ?></h2>

                                <div class="row">
                                    <div class="col-sm-6 mb-3">
                                        <div class="border-left border-danger pl-3" style="border-left-width: 3px !important;">
                                            <small class="text-muted text-uppercase d-block font-weight-bold">Código de Filiação</small>
                                            <span class="h5 font-weight-bold text-dark">#<?php echo htmlspecialchars($codigo); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <div class="border-left border-danger pl-3" style="border-left-width: 3px !important;">
                                            <small class="text-muted text-uppercase d-block font-weight-bold">Dojô Vinculado</small>
                                            <span class="h5 font-weight-bold text-dark text-capitalize"><?php echo htmlspecialchars($dojo); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Tabela de Modalidades e Graduações -->
                        <div class="mb-4">
                            <h5 class="font-weight-bold text-dark mb-3">
                                <i class="fa-solid fa-award text-danger mr-2"></i>Artes Marciais e Graduações Oficiais
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover text-center mb-0">
                                    <thead class="bg-light text-dark font-weight-bold">
                                        <tr>
                                            <th>Modalidade / Arte Marcial</th>
                                            <th>Graduação Registrada</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($graduacoes)): ?>
                                            <?php foreach ($graduacoes as $g): ?>
                                                <tr>
                                                    <td class="align-middle font-weight-bold text-dark"><?php echo htmlspecialchars($g['arte_nome']); ?></td>
                                                    <td class="align-middle text-capitalize"><span class="badge badge-light border text-danger font-weight-bold px-3 py-2" style="font-size: 0.9rem;"><?php echo htmlspecialchars($g['graduacao_nome']); ?></span></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td class="align-middle font-weight-bold text-dark">Karatê Kenshydokan</td>
                                                <td class="align-middle text-muted">Filiado Oficial</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Chamada de Ação e Certidão -->
                        <div class="bg-light p-4 rounded-lg d-flex flex-column flex-md-row justify-content-between align-items-center">
                            <div class="mb-3 mb-md-0 text-center text-md-left">
                                <h6 class="font-weight-bold text-dark mb-1"><i class="fa-solid fa-stamp text-danger mr-1"></i> Certidão Oficial de Filiação</h6>
                                <p class="small text-muted mb-0">Documento assinado digitalmente pelo Presidente e Diretor Técnico do Instituto Kenshydokan.</p>
                            </div>
                            <div class="d-flex" style="gap: 10px;">
                                <a href="filiados.php" class="btn btn-outline-secondary font-weight-bold rounded-pill px-4 shadow-sm">
                                    <i class="fa-solid fa-arrow-left mr-1"></i> Voltar
                                </a>
                                <a href="../controllers/gerar_certidao_filiacao.php?id=<?php echo $id_filiado; ?>" target="_blank" class="btn btn-danger font-weight-bold rounded-pill px-4 shadow-sm">
                                    <i class="fa-solid fa-download mr-1"></i> Baixar PDF
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include "rodape.php"; ?>
