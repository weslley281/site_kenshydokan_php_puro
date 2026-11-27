<?php
include_once __DIR__ . "/../admin/menu.php";
include_once __DIR__ . "/../../models/dojoAlunoConfigModel.php";
include_once __DIR__ . "/../../models/dojoMensalidadeModel.php";
include_once __DIR__ . "/../../models/dojoFinanceiroModel.php";
include_once __DIR__ . "/../../models/cursoPresencialModel.php";

// Verificação de autenticação
if (!isset($_SESSION["id_usuario"]) || !in_array($_SESSION['nivel'], ['admin', 'sensei'])) {
    echo "<script>alert('Acesso negado.'); window.location.href = '../login.php';</script>";
    exit();
}

$pagina = isset($_GET["pagina"]) ? $_GET["pagina"] : 'dashboard';
$referencia = isset($_GET["referencia"]) ? $_GET["referencia"] : date("Y-m");

$alunoConfigModel = new DojoAlunoConfigModel();
$mensalidadeModel = new DojoMensalidadeModel();
$financeiroModel = new DojoFinanceiroModel();
$cursoPresencialModel = new CursoPresencialModel();

// Atualiza inadimplentes automaticamente ao carregar
$mensalidadeModel->atualizarInadimplencias();

// Dados para cartões
$resumo_financeiro = $financeiroModel->buscarResumoFinanceiroMes($referencia);
$counts_alunos = $alunoConfigModel->contarStatus();
$cursos_presenciais = $cursoPresencialModel->listarTodos();
?>

<div class="container-fluid px-lg-5 py-4">
    <!-- Header Institucional -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
        <div>
            <div class="d-flex align-items-center flex-wrap">
                <h2 class="font-weight-bold text-dark mb-0 mr-2">Gestão Financeira & Institucional</h2>
                <span class="badge badge-danger text-uppercase px-2 py-1 mr-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">Kenshydokan / WKKA</span>
                <a href="ajuda.php" class="btn btn-sm btn-outline-danger border-0 rounded-circle d-inline-flex align-items-center justify-content-center" title="Manual e Ajuda do Sistema" style="width: 32px; height: 32px; padding: 0;">
                    <i class="fa-solid fa-circle-question" style="font-size: 1.3rem;"></i>
                </a>
            </div>
            <p class="text-muted mb-0 small">
                <i class="fa-solid fa-building-columns mr-1 text-danger"></i>Controle de Cursos Presenciais, Adimplência de Atletas Filiados, Faturamento e Cobranças Stripe.
            </p>
        </div>
        <div class="mt-3 mt-md-0 d-flex align-items-center">
            <!-- Seletor de Período -->
            <form method="get" action="index.php" class="form-inline bg-white p-2 rounded-pill shadow-sm border mr-2">
                <input type="hidden" name="pagina" value="<?php echo htmlspecialchars($pagina); ?>">
                <label for="referencia" class="mr-2 ml-1 text-secondary small font-weight-bold text-uppercase">Mês de Referência:</label>
                <input type="month" id="referencia" name="referencia" value="<?php echo htmlspecialchars($referencia); ?>" class="form-control form-control-sm bg-light border-0 mr-2 rounded-pill px-3" onchange="this.form.submit()">
            </form>
            <a href="../perfil/perfil.php" class="btn btn-sm btn-outline-secondary rounded-pill font-weight-bold px-3">
                <i class="fa-solid fa-arrow-left mr-1"></i> Painel do Filiado
            </a>
        </div>
    </div>

    <!-- Feedback Alerts de Ações (Stripe, Mensalidades, Chamadas) -->
    <?php if (isset($_SESSION["msg_sucesso"])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-lg mb-4 p-3" role="alert">
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-circle-check mr-3 text-success" style="font-size: 1.8rem;"></i>
                <div class="flex-grow-1">
                    <div><?php echo $_SESSION["msg_sucesso"]; unset($_SESSION["msg_sucesso"]); ?></div>
                    
                    <?php if (isset($_SESSION["stripe_link"])): 
                        $linkStripe = $_SESSION["stripe_link"];
                        $destinatarioStripe = $_SESSION["stripe_destinatario"] ?? '';
                        $valorStripe = isset($_SESSION["stripe_valor"]) ? number_format($_SESSION["stripe_valor"], 2, ',', '.') : '';
                        $descStripe = $_SESSION["stripe_descricao"] ?? '';
                        $telStripe = $_SESSION["stripe_telefone"] ?? '';

                        // Monta texto formatado para envio direto via WhatsApp
                        $msgWhats = "Olá {$destinatarioStripe}! Segue o link seguro para efetuar o pagamento da fatura da WKKA/Kenshydokan:\n\n";
                        $msgWhats .= "📌 *{$descStripe}*\n";
                        $msgWhats .= "💰 *Valor:* R$ {$valorStripe}\n";
                        $msgWhats .= "🔗 *Link Stripe (Cartão/PIX/Boleto):* {$linkStripe}\n\n";
                        $msgWhats .= "Qualquer dúvida estamos à disposição!";
                        $whatsUrl = "https://api.whatsapp.com/send?text=" . urlencode($msgWhats);
                        if (!empty($telStripe)) {
                            // Limpa caracteres do telefone
                            $telLimpo = preg_replace('/\D/', '', $telStripe);
                            if (strlen($telLimpo) <= 11) {
                                $telLimpo = '55' . $telLimpo;
                            }
                            $whatsUrl = "https://api.whatsapp.com/send?phone=" . $telLimpo . "&text=" . urlencode($msgWhats);
                        }
                    ?>
                        <div class="mt-3 p-3 bg-white rounded border border-success shadow-sm">
                            <h6 class="font-weight-bold text-dark mb-2">
                                <i class="fa-solid fa-link text-success mr-2"></i>Link de Pagamento Oficial Stripe Gerado:
                            </h6>
                            <div class="input-group mb-2">
                                <input type="text" id="stripePaymentLinkGlobal" class="form-control bg-light border-0 font-weight-bold text-dark" value="<?php echo htmlspecialchars($linkStripe); ?>" readonly>
                                <div class="input-group-append">
                                    <button class="btn btn-success font-weight-bold px-3" type="button" onclick="copiarLinkStripeGlobal()">
                                        <i class="fa-solid fa-copy mr-1"></i> Copiar Link
                                    </button>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                <small class="text-muted">Compatível com Cartão de Crédito, PIX e Boleto Bancário.</small>
                                <a href="<?php echo $whatsUrl; ?>" target="_blank" class="btn btn-sm btn-success rounded-pill font-weight-bold px-3 shadow-sm mt-1">
                                    <i class="fa-brands fa-whatsapp mr-1"></i> Compartilhar no WhatsApp
                                </a>
                            </div>
                        </div>
                        <?php 
                        unset($_SESSION["stripe_link"]);
                        unset($_SESSION["stripe_valor"]);
                        unset($_SESSION["stripe_descricao"]);
                        unset($_SESSION["stripe_destinatario"]);
                        unset($_SESSION["stripe_telefone"]);
                        ?>
                    <?php endif; ?>
                </div>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION["msg_erro"])): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-lg mb-4 p-3" role="alert">
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-circle-xmark mr-3 text-danger" style="font-size: 1.5rem;"></i>
                <div><?php echo $_SESSION["msg_erro"]; unset($_SESSION["msg_erro"]); ?></div>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <!-- Navegação por Abas (Premium Responsive Pills) -->
    <ul class="nav nav-pills nav-fill mb-4 p-1 bg-white rounded-pill shadow-sm border flex-column flex-md-row" style="gap: 5px;">
        <li class="nav-item">
            <a class="nav-link rounded-pill font-weight-bold <?php echo ($pagina == 'dashboard') ? 'active bg-danger text-white' : 'text-secondary'; ?>" href="index.php?pagina=dashboard&referencia=<?php echo $referencia; ?>">
                <i class="fa-solid fa-gauge mr-1"></i> Painel Geral
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill font-weight-bold <?php echo ($pagina == 'alunos') ? 'active bg-danger text-white' : 'text-secondary'; ?>" href="index.php?pagina=alunos&referencia=<?php echo $referencia; ?>">
                <i class="fa-solid fa-user-check mr-1"></i> Adimplência de Atletas
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill font-weight-bold <?php echo ($pagina == 'chamada') ? 'active bg-danger text-white' : 'text-secondary'; ?>" href="index.php?pagina=chamada&referencia=<?php echo $referencia; ?>">
                <i class="fa-solid fa-clipboard-user mr-1"></i> Cursos Presenciais & Chamada
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill font-weight-bold <?php echo ($pagina == 'mensalidades') ? 'active bg-danger text-white' : 'text-secondary'; ?>" href="index.php?pagina=mensalidades&referencia=<?php echo $referencia; ?>">
                <i class="fa-solid fa-sack-dollar mr-1"></i> Anuidades & Mensalidades
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill font-weight-bold <?php echo ($pagina == 'cobrancas_stripe') ? 'active bg-danger text-white' : 'text-secondary'; ?>" href="index.php?pagina=cobrancas_stripe&referencia=<?php echo $referencia; ?>">
                <i class="fa-solid fa-credit-card mr-1"></i> Cobranças Stripe
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill font-weight-bold <?php echo ($pagina == 'financeiro') ? 'active bg-danger text-white' : 'text-secondary'; ?>" href="index.php?pagina=financeiro&referencia=<?php echo $referencia; ?>">
                <i class="fa-solid fa-cash-register mr-1"></i> Livro Caixa
            </a>
        </li>
    </ul>

    <!-- Conteúdo das Abas -->
    <div class="tab-content" id="dojoTabContent">
        <?php
        if ($pagina === 'dashboard') {
            include_once __DIR__ . '/dashboard.php';
        } elseif ($pagina === 'alunos') {
            include_once __DIR__ . '/alunos.php';
        } elseif ($pagina === 'chamada') {
            include_once __DIR__ . '/chamada.php';
        } elseif ($pagina === 'mensalidades') {
            include_once __DIR__ . '/mensalidades.php';
        } elseif ($pagina === 'cobrancas_stripe') {
            include_once __DIR__ . '/cobrancas_stripe.php';
        } elseif ($pagina === 'financeiro') {
            include_once __DIR__ . '/financeiro.php';
        } else {
            include_once __DIR__ . '/dashboard.php';
        }
        ?>
    </div>
</div>

<!-- Modais de alto nível (fora do container principal para evitar problemas de stacking context) -->
<?php
if ($pagina === 'alunos') {
    include_once __DIR__ . '/alunos_modals.php';
} elseif ($pagina === 'chamada') {
    include_once __DIR__ . '/cursos_presenciais_modals.php';
} elseif ($pagina === 'mensalidades') {
    include_once __DIR__ . '/mensalidades_modals.php';
} elseif ($pagina === 'financeiro') {
    include_once __DIR__ . '/financeiro_modals.php';
}
?>

<script>
function copiarLinkStripeGlobal() {
    var copyText = document.getElementById("stripePaymentLinkGlobal");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(copyText.value).then(function() {
        alert("Link de pagamento do Stripe copiado para a área de transferência!");
    });
}
</script>

<?php
include_once __DIR__ . "/../admin/rodape.php";
?>
