<?php
session_start();

if (!isset($_SESSION["id_usuario"]) || !in_array($_SESSION['nivel'] ?? '', ['admin', 'sensei'])) {
    http_response_code(403);
    die("Acesso negado.");
}

include_once __DIR__ . "/../models/dojoFinanceiroModel.php";

$formato = strtolower($_GET['formato'] ?? 'csv');
$referencia_raw = $_GET['referencia'] ?? date('Y-m');
$referencia = preg_match('/^\d{4}-\d{2}$/', $referencia_raw) ? $referencia_raw : date('Y-m');

$financeiroModel = new DojoFinanceiroModel();
$movimentacoes = $financeiroModel->buscarMovimentacoesMes($referencia);
$resumo = $financeiroModel->buscarResumoFinanceiroMes($referencia);

$categorias_map = [
    'mensalidade' => 'Anuidade / Filiação',
    'curso_presencial' => 'Curso Presencial',
    'exame_faixa' => 'Exame de Faixa',
    'campeonato' => 'Campeonato',
    'aluguel' => 'Sede / Aluguel',
    'luz' => 'Água/Luz/Internet',
    'equipamentos' => 'Tatames / Materiais',
    'honorarios' => 'Professores / Diárias',
    'doacao' => 'Doação / Patrocínio',
    'outros' => 'Outros'
];

if ($formato === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="livro_caixa_' . $referencia . '.csv"');
    $out = fopen('php://output', 'w');
    // BOM UTF-8 para Excel abrir acentos corretamente
    fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
    fputcsv($out, ['Data', 'Descrição', 'Categoria', 'Centro de Custo', 'Tipo', 'Valor (R$)'], ';');

    foreach ($movimentacoes as $m) {
        $cat = $categorias_map[$m['categoria'] ?? 'outros'] ?? ucfirst($m['categoria'] ?? 'Outros');
        $tipo = strtolower($m['tipo']) === 'entrada' ? 'Entrada' : 'Saída';
        $sinal = strtolower($m['tipo']) === 'saida' ? '-' : '';
        fputcsv($out, [
            date('d/m/Y', strtotime($m['data_movimentacao'])),
            $m['descricao'] ?? '',
            $cat,
            $m['centro_custo'] ?? 'Institucional Geral',
            $tipo,
            $sinal . number_format((float)$m['valor'], 2, ',', '.')
        ], ';');
    }

    fputcsv($out, [], ';');
    fputcsv($out, ['', '', '', '', 'TOTAL ENTRADAS', number_format($resumo['entradas'], 2, ',', '.')], ';');
    fputcsv($out, ['', '', '', '', 'TOTAL SAÍDAS', '-' . number_format($resumo['saidas'], 2, ',', '.')], ';');
    fputcsv($out, ['', '', '', '', 'SALDO LÍQUIDO', number_format($resumo['saldo'], 2, ',', '.')], ';');
    fclose($out);
    exit();
}

// Exportação PDF via FPDF
require_once __DIR__ . '/../libs/fpdf/fpdf.php';

class LivroCaixaPDF extends FPDF
{
    public $periodoLabel = '';

    function Header()
    {
        $logo = __DIR__ . '/../img/wkka.jpg';
        if (file_exists($logo)) {
            $this->Image($logo, 10, 8, 18);
        }
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(22);
        $this->Cell(0, 7, utf8_decode('Instituto Kenshydokan / WKKA'), 0, 1, 'L');
        $this->SetFont('Arial', '', 10);
        $this->Cell(22);
        $this->Cell(0, 6, utf8_decode('Relatório de Fechamento Mensal - Livro Caixa (' . $this->periodoLabel . ')'), 0, 1, 'L');
        $this->Ln(6);
        $this->SetDrawColor(217, 35, 45);
        $this->SetLineWidth(0.7);
        $this->Line(10, 29, 200, 29);
        $this->Ln(4);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(120, 120, 120);
        $this->Cell(0, 10, utf8_decode('Emitido em ' . date('d/m/Y H:i') . ' - Página ' . $this->PageNo() . '/{nb}'), 0, 0, 'C');
    }
}

$pdf = new LivroCaixaPDF();
$pdf->periodoLabel = date('m/Y', strtotime($referencia . '-01'));
$pdf->AliasNbPages();
$pdf->AddPage();

// Resumo
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(245, 245, 245);
$pdf->Cell(63, 10, utf8_decode('Receitas: R$ ' . number_format($resumo['entradas'], 2, ',', '.')), 1, 0, 'C', true);
$pdf->Cell(63, 10, utf8_decode('Despesas: R$ ' . number_format($resumo['saidas'], 2, ',', '.')), 1, 0, 'C', true);
$pdf->Cell(64, 10, utf8_decode('Saldo: R$ ' . number_format($resumo['saldo'], 2, ',', '.')), 1, 1, 'C', true);
$pdf->Ln(6);

// Cabeçalho da Tabela
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetFillColor(26, 26, 26);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(22, 8, 'Data', 1, 0, 'C', true);
$pdf->Cell(72, 8, utf8_decode('Descrição'), 1, 0, 'L', true);
$pdf->Cell(38, 8, 'Categoria', 1, 0, 'L', true);
$pdf->Cell(28, 8, 'Centro Custo', 1, 0, 'L', true);
$pdf->Cell(30, 8, 'Valor (R$)', 1, 1, 'R', true);

$pdf->SetFont('Arial', '', 8.5);
$pdf->SetTextColor(30, 30, 30);

foreach ($movimentacoes as $m) {
    $cat = $categorias_map[$m['categoria'] ?? 'outros'] ?? ucfirst($m['categoria'] ?? 'Outros');
    $cc = !empty($m['centro_custo']) ? $m['centro_custo'] : 'Geral';
    $sinal = strtolower($m['tipo']) === 'saida' ? '- ' : '+ ';
    $pdf->Cell(22, 7, date('d/m/Y', strtotime($m['data_movimentacao'])), 1, 0, 'C');
    $pdf->Cell(72, 7, utf8_decode(mb_strimwidth($m['descricao'] ?? '', 0, 42, '...')), 1, 0, 'L');
    $pdf->Cell(38, 7, utf8_decode(mb_strimwidth($cat, 0, 22, '...')), 1, 0, 'L');
    $pdf->Cell(28, 7, utf8_decode(mb_strimwidth($cc, 0, 16, '...')), 1, 0, 'L');
    $pdf->Cell(30, 7, $sinal . number_format((float)$m['valor'], 2, ',', '.'), 1, 1, 'R');
}

$pdf->Output('I', 'livro_caixa_' . $referencia . '.pdf');
exit();
?>
