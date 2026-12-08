<?php

use Svg\Tag\Line;

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Proteção da página
if (!isset($_SESSION["id_usuario"])) {
    die("Acesso negado. Por favor, faça o login.");
}

// Apenas kohai, sensei e admin podem gerar ou ver a carteirinha
$niveis_permitidos = ['kohai', 'sensei', 'admin'];
if (!isset($_SESSION["nivel"]) || !in_array($_SESSION["nivel"], $niveis_permitidos)) {
    die("Acesso negado. Apenas kohai, sensei e admin possuem permissão para gerar carteirinha.");
}

require_once '../libs/fpdf/fpdf.php';
require_once '../models/filiadoModel.php';
require_once '../models/graduacaoModel.php';
require_once '../db/conexao.php'; // Para a busca da imagem do usuário

// Pega o ID do filiado da sessão do usuário
$id_filiado = $_SESSION['id_fil'] ?? null;

if (!$id_filiado) {
    die("ID de filiado não encontrado na sua sessão.");
}

// Busca os dados do filiado
$filiadoModel = new FiliadoModel();
$filiado = $filiadoModel->buscarFiliadoPorId($id_filiado);

if (!$filiado) {
    die("Filiado não encontrado.");
}

if ($filiado->getConfirmacao() !== 'sim') {
    die("Você não tem uma filiação confirmada para gerar a carteirinha.");
}

// Busca as graduações do filiado
$filiadoGraduacoes = $filiadoModel->buscarGraduacoesFiliado($id_filiado);
$graduacoes_list = [];
foreach ($filiadoGraduacoes as $fg) {
    $arte = str_replace(' Kenshydokan', '', $fg['arte_nome']);
    $graduacoes_list[] = $arte . ": " . $fg['graduacao_nome'];
}

// --- Busca a imagem do usuário (lógica similar a _perfil_auth.php) ---
$conn = new Conexao();
$conexao = $conn->conectar();
$id_usuario = $_SESSION['id_usuario'];
$busca_usuario = $conexao->prepare("SELECT id_imagem, nivel FROM usuarios WHERE id_usuario = ?");
$busca_usuario->bind_param("i", $id_usuario);
$busca_usuario->execute();
$resultado_usuario = $busca_usuario->get_result();
$usuario = $resultado_usuario->fetch_assoc();

if (!$usuario || !in_array($usuario['nivel'], ['kohai', 'sensei', 'admin'])) {
    die("Acesso negado. Apenas kohai, sensei e admin possuem permissão para gerar carteirinha.");
}

$id_imagem = $usuario['id_imagem'] ?? null;
$largura_assinatura = 18;
$x_assinatura = 61;
$y_assinatura = 33;

$caminho_foto = '../img/sem_foto.png'; // Padrão
if ($id_imagem) {
    $busca_imagem = $conexao->prepare("SELECT nome FROM imagens WHERE id_imagem = ?");
    $busca_imagem->bind_param("i", $id_imagem);
    $busca_imagem->execute();
    $resultado_imagem = $busca_imagem->get_result();
    $imagem = $resultado_imagem->fetch_assoc();
    if ($imagem && file_exists('../img/' . $imagem['nome'])) {
        $caminho_foto = '../img/' . $imagem['nome'];
    }
}
// --- Fim da busca de imagem ---

// --- Início da Geração do PDF (Formato Cartão ISO/IEC 7810 ID-1: 85.6 x 54 mm) ---
$pdf = new FPDF('L', 'mm', [85.6, 54]);
$pdf->AddPage();
$pdf->SetMargins(0, 0, 0);
$pdf->SetAutoPageBreak(false);

$enc = function ($txt) {
    return mb_convert_encoding((string)$txt, 'ISO-8859-1', 'UTF-8');
};

// Fundo geral do cartão (off-white suave)
$pdf->SetFillColor(250, 250, 252);
$pdf->Rect(0, 0, 85.6, 54, 'F');

// Coluna lateral esquerda sutil (área da foto e registro)
$pdf->SetFillColor(240, 242, 246);
$pdf->Rect(0, 12.2, 26.5, 37.3, 'F');

// 1. Cabeçalho Premium (Preto Carvão + Filete Vermelho Kenshydokan)
$pdf->SetFillColor(22, 22, 26);
$pdf->Rect(0, 0, 85.6, 11, 'F');

// Filete vermelho institucional abaixo do cabeçalho
$pdf->SetFillColor(217, 35, 45);
$pdf->Rect(0, 11, 85.6, 1.2, 'F');

// Logo no Cabeçalho (com fundo branco limpo)
$pdf->SetFillColor(255, 255, 255);
$pdf->Rect(3, 1.5, 8, 8, 'F');
if (file_exists('../arquivos/logo_instituto.png')) {
    $pdf->Image('../arquivos/logo_instituto.png', 3.2, 1.7, 7.6, 7.6);
}

// Título e subtítulo do Cabeçalho
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 7.2);
$pdf->SetXY(12.5, 2.2);
$pdf->Cell(48, 3.2, $enc('INSTITUTO KENSHYDOKAN'), 0, 1, 'L');

$pdf->SetTextColor(195, 198, 205);
$pdf->SetFont('Arial', '', 4.3);
$pdf->SetXY(12.5, 5.7);
$pdf->Cell(50, 2.5, $enc('ARTES MARCIAIS E DEFESA PESSOAL'), 0, 1, 'L');

// Selo "CREDENCIAL OFICIAL" no canto superior direito
$pdf->SetFillColor(217, 35, 45);
$pdf->Rect(64.5, 3.1, 18.5, 4.6, 'F');
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 4.2);
$pdf->SetXY(64.5, 3.1);
$pdf->Cell(18.5, 4.6, $enc('FILIADO OFICIAL'), 0, 0, 'C');

// 2. Foto do Filiado + Registro + Validade na coluna esquerda
$pdf->SetFillColor(255, 255, 255);
$pdf->SetDrawColor(217, 35, 45);
$pdf->SetLineWidth(0.35);
$pdf->Rect(3.2, 14, 20.1, 24.1, 'DF');
$pdf->Image($caminho_foto, 3.5, 14.3, 19.5, 23.5);

// Badge de Registro abaixo da foto
$registro_fmt = 'REG. #' . str_pad($filiado->getCodigo(), 5, '0', STR_PAD_LEFT);
$pdf->SetFillColor(26, 26, 30);
$pdf->Rect(3.2, 39.2, 20.1, 4.2, 'F');
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 4.8);
$pdf->SetXY(3.2, 39.2);
$pdf->Cell(20.1, 4.2, $enc($registro_fmt), 0, 0, 'C');

// Validade abaixo do registro
$pdf->SetTextColor(100, 105, 115);
$pdf->SetFont('Arial', 'B', 4);
$pdf->SetXY(3.2, 44.3);
$pdf->Cell(20.1, 2.2, $enc('VALIDADE'), 0, 1, 'C');
$pdf->SetTextColor(217, 35, 45);
$pdf->SetFont('Arial', 'B', 4.8);
$pdf->SetXY(3.2, 46.3);
$pdf->Cell(20.1, 2.4, $enc('31/12/' . date('Y')), 0, 0, 'C');

// 3. Área Principal de Dados (Direita)
$nome_upper = mb_strtoupper(trim($filiado->getNome()), 'UTF-8');
$nome_font = (mb_strlen($nome_upper, 'UTF-8') > 28) ? 6.4 : ((mb_strlen($nome_upper, 'UTF-8') > 22) ? 7.2 : 8.0);

$pdf->SetTextColor(22, 22, 26);
$pdf->SetFont('Arial', 'B', $nome_font);
$pdf->SetXY(29, 14);
$pdf->Cell(54, 4.2, $enc($nome_upper), 0, 1, 'L');

// Linha vermelha fina abaixo do nome
$pdf->SetDrawColor(217, 35, 45);
$pdf->SetLineWidth(0.25);
$pdf->Line(29, 18.6, 82.5, 18.6);

// Linha 1: Dojô e Nascimento lado a lado
$pdf->SetXY(29, 19.6);
$pdf->SetFont('Arial', 'B', 4.2);
$pdf->SetTextColor(120, 125, 135);
$pdf->Cell(34, 2.2, $enc('DOJÔ DE ORIGEM'), 0, 0, 'L');
$pdf->Cell(20, 2.2, $enc('NASCIMENTO'), 0, 1, 'L');

$pdf->SetXY(29, 21.8);
$pdf->SetFont('Arial', 'B', 5.2);
$pdf->SetTextColor(30, 32, 38);
$dojo_nome = mb_strimwidth((string)$filiado->getDojo(), 0, 26, '...');
$pdf->Cell(34, 2.8, $enc($dojo_nome), 0, 0, 'L');
$pdf->Cell(20, 2.8, $enc(date('d/m/Y', strtotime($filiado->getDataNascimento()))), 0, 1, 'L');

// Linha 2: Graduações (completas, sem reticências)
$pdf->SetXY(29, 25.4);
$pdf->SetFont('Arial', 'B', 4.2);
$pdf->SetTextColor(120, 125, 135);
$pdf->Cell(54, 2.2, $enc('GRADUAÇÕES OFICIAIS'), 0, 1, 'L');

$grads_exibir = !empty($graduacoes_list) ? $graduacoes_list : ['Sem graduação registrada'];
$qtd_grads = count($grads_exibir);
$grad_font = ($qtd_grads > 6) ? 3.6 : (($qtd_grads > 4) ? 4.0 : 4.6);
$grad_line_h = ($qtd_grads > 6) ? 1.85 : (($qtd_grads > 4) ? 2.15 : 2.5);

$y_grad = 27.8;
foreach ($grads_exibir as $grad_item) {
    // Nas linhas acima da assinatura (y < 37.5) há largura total (51mm); ao lado da assinatura há 33mm
    $largura_texto = ($y_grad < 37.2) ? 51.5 : 33.5;

    $pdf->SetXY(29, $y_grad);
    $pdf->SetTextColor(217, 35, 45);
    $pdf->SetFont('Arial', 'B', $grad_font);
    $pdf->Cell(2.0, $grad_line_h, chr(149), 0, 0, 'L');

    $pdf->SetXY(31.0, $y_grad);
    $pdf->SetTextColor(30, 32, 38);
    $pdf->SetFont('Arial', '', $grad_font);
    $pdf->MultiCell($largura_texto, $grad_line_h, $enc($grad_item), 0, 'L');

    $y_grad = $pdf->GetY() + 0.35;
}

// 4. Assinatura do Presidente (canto inferior direito, posição fixa segura)
$largura_assinatura = 17;
$x_assinatura = 64.5;
$y_assinatura = 38.2;

if (file_exists('../arquivos/assinatura_presidente.png')) {
    list($largura_px, $altura_px) = getimagesize('../arquivos/assinatura_presidente.png');
    $altura_assinatura = min(6.5, ($altura_px / max(1, $largura_px)) * $largura_assinatura);
    $pdf->Image('../arquivos/assinatura_presidente.png', $x_assinatura, $y_assinatura, $largura_assinatura, $altura_assinatura);
    $y_linha = $y_assinatura + $altura_assinatura + 0.4;
} else {
    $y_linha = 44.5;
}

$pdf->SetDrawColor(160, 165, 175);
$pdf->SetLineWidth(0.15);
$pdf->Line($x_assinatura - 1, $y_linha, $x_assinatura + $largura_assinatura + 1, $y_linha);

$pdf->SetXY($x_assinatura - 1, $y_linha + 0.4);
$pdf->SetFont('Arial', 'B', 3.8);
$pdf->SetTextColor(100, 105, 115);
$pdf->Cell($largura_assinatura + 2, 2.2, $enc('PRESIDENTE'), 0, 0, 'C');

// 5. Rodapé institucional (Preto Carvão)
$pdf->SetFillColor(22, 22, 26);
$pdf->Rect(0, 49.5, 85.6, 4.5, 'F');

$pdf->SetTextColor(230, 232, 236);
$pdf->SetFont('Arial', 'B', 4.2);
$pdf->SetXY(0, 50.2);
$pdf->Cell(85.6, 3, $enc('WKKA  |  WORLD KENSHYDOKAN KARATE ASSOCIATION  |  kenshydokan.org.br'), 0, 0, 'C');

// 6. Borda externa discreta
$pdf->SetDrawColor(210, 212, 218);
$pdf->SetLineWidth(0.25);
$pdf->Rect(0.2, 0.2, 85.2, 53.6);

$pdf->Output('I', 'carteirinha_kenshydokan.pdf'); // 'I' para inline, 'D' para download
