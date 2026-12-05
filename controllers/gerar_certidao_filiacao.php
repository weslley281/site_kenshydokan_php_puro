<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once __DIR__ . '/../libs/fpdf/fpdf.php';
require_once __DIR__ . '/../models/filiadoModel.php';
require_once __DIR__ . '/../db/conexao.php';

$id_filiado = isset($_GET['id']) ? intval($_GET['id']) : (isset($_GET['id_filiado']) ? intval($_GET['id_filiado']) : 0);

if ($id_filiado <= 0) {
    die("ID do filiado inválido.");
}

$filiadoModel = new FiliadoModel();
$filiado = $filiadoModel->buscarFiliadoPorId($id_filiado);

if (!$filiado) {
    die("Filiado não encontrado.");
}

$nome = $filiado->getNome();
$codigo = $filiado->getCodigo() ? $filiado->getCodigo() : $id_filiado;
$dojo = $filiado->getDojo() ? $filiado->getDojo() : 'Kenshydokan';
$confirmacao = strtolower(trim((string)$filiado->getConfirmacao()));
$situacao = ($confirmacao === 'sim' || $confirmacao === 'ativo') ? 'ATIVA' : 'PENDENTE';

// Buscar todas as artes marciais e graduações do filiado
$graduacoes = $filiadoModel->buscarGraduacoesFiliado($id_filiado);

// Data formatada em português
setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'portuguese');
$meses = [
    1 => 'janeiro', 2 => 'fevereiro', 3 => 'março', 4 => 'abril',
    5 => 'maio', 6 => 'junho', 7 => 'julho', 8 => 'agosto',
    9 => 'setembro', 10 => 'outubro', 11 => 'novembro', 12 => 'dezembro'
];
$dia = date('d');
$mes = $meses[(int)date('m')];
$ano = date('Y');
$dataEmissaoExtenso = "Emitido em {$dia} de {$mes} de {$ano}.";

// Código de verificação transparente e rastreável contendo o ID do filiado: FIL-{ID}-{CHECKSUM}
$checksum = strtoupper(substr(md5('kenshydokan_auth_' . $id_filiado), 0, 6));
$hashVerificacao = "FIL-{$id_filiado}-{$checksum}";
$urlAutenticidade = "https://kenshydokan.org.br/views/filiado.php?id=" . $id_filiado;

class PDFCertidao extends FPDF
{
    function conv($str)
    {
        return mb_convert_encoding((string)$str, 'ISO-8859-1', 'UTF-8');
    }
}

// Iniciar PDF A4 Retrato (210 x 297 mm)
$pdf = new PDFCertidao('P', 'mm', 'A4');
$pdf->SetMargins(15, 15, 15);
$pdf->SetAutoPageBreak(false);
$pdf->AddPage();

// 1. Moldura Dupla Elegante (Bordas vinho/bordô e dourada/escura)
// Borda externa
$pdf->SetDrawColor(160, 20, 20); // Tom bordô/vinho
$pdf->SetLineWidth(1.2);
$pdf->Rect(10, 10, 190, 277);

// Borda interna mais fina
$pdf->SetDrawColor(160, 20, 20);
$pdf->SetLineWidth(0.4);
$pdf->Rect(12, 12, 186, 273);

// 2. Logo Centralizado Superior
$logoPath = __DIR__ . '/../img/wkka.jpg';
if (file_exists($logoPath)) {
    // 210mm largura total, centro = 105. Logo 24x24 -> X = 105 - 12 = 93
    $pdf->Image($logoPath, 93, 16, 24, 24);
}

// 3. Cabeçalho Institucional
$pdf->SetY(43);
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(160, 20, 20);
$pdf->Cell(0, 5, $pdf->conv('INSTITUTO DE ARTES MARCIAIS E DEFESA PESSOAL'), 0, 1, 'C');
$pdf->Cell(0, 5, $pdf->conv('KENSHYDOKAN'), 0, 1, 'C');

$pdf->SetFont('Arial', '', 8.5);
$pdf->SetTextColor(70, 70, 70);
$pdf->Cell(0, 4.5, $pdf->conv('Fundado em 10 de março de 2009 sob nº 1032 e protocolo nº 64.012 do Livro A'), 0, 1, 'C');
$pdf->Cell(0, 4.5, $pdf->conv('CNPJ: 10.707.722/0001-34'), 0, 1, 'C');

// 4. Título Principal
$pdf->Ln(7);
$pdf->SetFont('Arial', 'B', 20);
$pdf->SetTextColor(20, 20, 20);
$pdf->Cell(0, 10, $pdf->conv('CERTIDÃO DE FILIAÇÃO'), 0, 1, 'C');

// 5. Texto de Certificação (Justificado com espaçamento agradável)
$pdf->Ln(6);
$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(40, 40, 40);
$pdf->SetLeftMargin(22);
$pdf->SetRightMargin(22);

$texto1 = "O Instituto de Artes Marciais e Defesa Pessoal Kenshydokan, pessoa jurídica de direito privado, fundado em 10 de março de 2009, registrado sob nº 1032 e protocolo nº 64.012 do Livro A, inscrito no CNPJ sob nº 10.707.722/0001-34, CERTIFICA, para os devidos fins, que";
$pdf->MultiCell(166, 6.2, $pdf->conv($texto1), 0, 'J');

// Nome do Filiado em Destaque
$pdf->Ln(4);
$pdf->SetFont('Arial', 'B', 15);
$pdf->SetTextColor(160, 20, 20);
$pdf->Cell(166, 9, $pdf->conv($nome), 0, 1, 'C');

// Continuação do Texto
$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(40, 40, 40);
$texto2 = "registrado(a) sob o código de filiação nº {$codigo}, vinculado(a) ao dojô {$dojo}, encontra-se regularmente filiado(a) a esta instituição, com situação {$situacao} na presente data.";
$pdf->MultiCell(166, 6.2, $pdf->conv($texto2), 0, 'J');

// 6. Tabela de Graduações e Modalidades
$pdf->Ln(6);
$larguraModalidade = 83;
$larguraGraduacao = 83;

// Cabeçalho da Tabela
$pdf->SetFillColor(140, 20, 20); // Fundo bordô
$pdf->SetTextColor(255, 255, 255);
$pdf->SetDrawColor(210, 210, 210);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell($larguraModalidade, 7.5, $pdf->conv('Modalidade'), 1, 0, 'C', true);
$pdf->Cell($larguraGraduacao, 7.5, $pdf->conv('Graduação'), 1, 1, 'C', true);

// Linhas da Tabela
$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(40, 40, 40);

if (!empty($graduacoes)) {
    foreach ($graduacoes as $g) {
        $pdf->Cell($larguraModalidade, 7, $pdf->conv($g['arte_nome']), 1, 0, 'C');
        $pdf->Cell($larguraGraduacao, 7, $pdf->conv($g['graduacao_nome']), 1, 1, 'C');
    }
} else {
    $pdf->Cell($larguraModalidade, 7, $pdf->conv('Karatê Kenshydokan'), 1, 0, 'C');
    $pdf->Cell($larguraGraduacao, 7, $pdf->conv('Filiado Oficial'), 1, 1, 'C');
}

// 7. Data de Emissão (Alinhada à Direita)
$pdf->Ln(6);
$pdf->SetFont('Arial', 'I', 9.5);
$pdf->SetTextColor(60, 60, 60);
$pdf->Cell(166, 6, $pdf->conv($dataEmissaoExtenso), 0, 1, 'R');

// 8. Assinaturas (Presidente e Diretor Técnico)
$posicaoYAssinaturas = 216;
$assPresidente = __DIR__ . '/../arquivos/assinatura_presidente.png';
$assDiretor = __DIR__ . '/../arquivos/assinatura_diretor.png';

// Largura da assinatura = 48mm, Altura proporcional
if (file_exists($assPresidente)) {
    $pdf->Image($assPresidente, 33, $posicaoYAssinaturas - 11, 46, 12);
}
if (file_exists($assDiretor)) {
    $pdf->Image($assDiretor, 131, $posicaoYAssinaturas - 11, 46, 12);
}

// Linhas de assinatura
$pdf->SetDrawColor(80, 80, 80);
$pdf->SetLineWidth(0.3);
$pdf->Line(25, $posicaoYAssinaturas + 2, 90, $posicaoYAssinaturas + 2);
$pdf->Line(120, $posicaoYAssinaturas + 2, 185, $posicaoYAssinaturas + 2);

$pdf->SetY($posicaoYAssinaturas + 3);
$pdf->SetFont('Arial', 'B', 9.5);
$pdf->SetTextColor(30, 30, 30);
$pdf->SetX(25);
$pdf->Cell(65, 4.5, $pdf->conv('Presidente'), 0, 0, 'C');
$pdf->SetX(120);
$pdf->Cell(65, 4.5, $pdf->conv('Diretor Técnico'), 0, 1, 'C');

$pdf->SetFont('Arial', '', 8.5);
$pdf->SetTextColor(80, 80, 80);
$pdf->SetX(25);
$pdf->Cell(65, 4, $pdf->conv('Instituto Kenshydokan'), 0, 0, 'C');
$pdf->SetX(120);
$pdf->Cell(65, 4, $pdf->conv('Instituto Kenshydokan'), 0, 1, 'C');

// 9. Rodapé de Autenticidade e Verificação
$pdf->SetDrawColor(210, 210, 210);
$pdf->SetLineWidth(0.2);
$pdf->Line(22, 260, 188, 260);

$pdf->SetY(262);
$pdf->SetFont('Arial', '', 7.5);
$pdf->SetTextColor(110, 110, 110);
$pdf->Cell(0, 3.8, $pdf->conv("Código de verificação: {$hashVerificacao} | Autenticidade: {$urlAutenticidade}"), 0, 1, 'C');
$pdf->Cell(0, 3.8, $pdf->conv("Esta certidão reflete a situação cadastral na data de emissão."), 0, 1, 'C');

// Enviar PDF para o navegador (inline para visualização / impressão)
$nomeArquivo = 'certidao_filiacao_' . preg_replace('/[^A-Za-z0-9]/', '_', $nome) . '.pdf';
$pdf->Output('I', $nomeArquivo);
exit;
