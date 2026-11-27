<?php
// controllers/gerar_relatorio_presenca_pdf.php
session_start();

if (!isset($_SESSION["id_usuario"]) || !in_array($_SESSION['nivel'], ['admin', 'sensei'])) {
    die("Acesso negado.");
}

if (!isset($_GET["id_curso_presencial"])) {
    die("ID do curso presencial não informado.");
}

$id_curso_presencial = intval($_GET["id_curso_presencial"]);

require_once __DIR__ . '/../libs/fpdf/fpdf.php';
require_once __DIR__ . '/../models/cursoPresencialModel.php';
require_once __DIR__ . '/../models/listaPresencaModel.php';

$cursoModel = new CursoPresencialModel();
$curso = $cursoModel->buscarPorId($id_curso_presencial);

if (!$curso) {
    die("Curso presencial não encontrado.");
}

$inscritos = $cursoModel->listarInscritosComFrequencia($id_curso_presencial);
$presencaModel = new ListaPresencaModel();
$aulasRealizadas = $presencaModel->listarAulasRealizadasCursosPresenciais($id_curso_presencial);

class RelatorioPresencaPDF extends FPDF
{
    private $cursoTitulo;

    public function setCursoTitulo($titulo)
    {
        $this->cursoTitulo = $titulo;
    }

    function Header()
    {
        // Logo WKKA se existir
        $logoPath = __DIR__ . '/../img/wkka.jpg';
        if (file_exists($logoPath)) {
            $this->Image($logoPath, 15, 10, 20);
        }

        $this->SetFont('Arial', 'B', 14);
        $this->SetTextColor(178, 34, 34); // Red
        $this->Cell(0, 7, mb_convert_encoding("INSTITUTO DE ARTES MARCIAIS KENSHYDOKAN", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
        
        $this->SetFont('Arial', 'B', 11);
        $this->SetTextColor(50, 50, 50);
        $this->Cell(0, 6, mb_convert_encoding("WKKA - WORLD KARATE & KOBUDO ASSOCIATION", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
        
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(100, 100, 100);
        $this->Cell(0, 5, mb_convert_encoding("Relatório Oficial de Frequência e Aproveitamento de Curso Presencial", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
        
        $this->Ln(3);
        $this->SetDrawColor(200, 200, 200);
        $this->Line(15, $this->GetY(), 282, $this->GetY());
        $this->Ln(4);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(128, 128, 128);
        $this->Cell(0, 10, mb_convert_encoding("Instituto Kenshydokan / WKKA - Documento emitido em " . date('d/m/Y H:i') . " | Página " . $this->PageNo() . "/{nb}", 'ISO-8859-1', 'UTF-8'), 0, 0, 'C');
    }
}

// Inicia FPDF em Paisagem (Landscape)
$pdf = new RelatorioPresencaPDF('L', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->setCursoTitulo($curso['titulo']);
$pdf->AddPage();
$pdf->SetMargins(15, 15, 15);

// Bloco de Dados do Curso Presencial
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(245, 247, 250);
$pdf->SetTextColor(33, 37, 41);

$pdf->Cell(0, 8, mb_convert_encoding(" DADOS DO CURSO PRESENCIAL", 'ISO-8859-1', 'UTF-8'), 1, 1, 'L', true);

$pdf->SetFont('Arial', '', 9);
$pdf->Cell(135, 6, mb_convert_encoding(" Curso: " . $curso['titulo'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'L');
$pdf->Cell(65, 6, mb_convert_encoding(" Ministrante: " . $curso['ministrante'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'L');
$pdf->Cell(67, 6, mb_convert_encoding(" Status: " . ucfirst($curso['status']), 'ISO-8859-1', 'UTF-8'), 1, 1, 'L');

$pdf->Cell(65, 6, mb_convert_encoding(" Carga Horária: " . $curso['carga_horaria'] . " horas", 'ISO-8859-1', 'UTF-8'), 1, 0, 'L');
$pdf->Cell(70, 6, mb_convert_encoding(" Total de Aulas Programadas: " . $curso['total_aulas'], 'ISO-8859-1', 'UTF-8'), 1, 0, 'L');
$pdf->Cell(65, 6, mb_convert_encoding(" Aulas Ministradas: " . count($aulasRealizadas), 'ISO-8859-1', 'UTF-8'), 1, 0, 'L');
$pdf->Cell(67, 6, mb_convert_encoding(" Local: " . ($curso['local'] ?: 'Institucional'), 'ISO-8859-1', 'UTF-8'), 1, 1, 'L');

$pdf->Ln(5);

// Tabela de Alunos Inscritos e Frequência
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 8, mb_convert_encoding(" RELAÇÃO DE ATLETAS INSCRITOS E APROVEITAMENTO (MÉDIA MÍNIMA DE 70% PARA CERTIFICADO)", 'ISO-8859-1', 'UTF-8'), 1, 1, 'L', true);

// Cabeçalho da Tabela
$pdf->SetFont('Arial', 'B', 8.5);
$pdf->SetFillColor(230, 235, 245);
$pdf->Cell(12, 7, "#", 1, 0, 'C', true);
$pdf->Cell(70, 7, "Nome do Atleta Filiado", 1, 0, 'L', true);
$pdf->Cell(45, 7, mb_convert_encoding("Dojô de Origem", 'ISO-8859-1', 'UTF-8'), 1, 0, 'L', true);
$pdf->Cell(35, 7, mb_convert_encoding("Graduação", 'ISO-8859-1', 'UTF-8'), 1, 0, 'L', true);
$pdf->Cell(25, 7, mb_convert_encoding("Presenças", 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', true);
$pdf->Cell(20, 7, "Faltas", 1, 0, 'C', true);
$pdf->Cell(25, 7, mb_convert_encoding("Frequência", 'ISO-8859-1', 'UTF-8'), 1, 0, 'C', true);
$pdf->Cell(35, 7, "Certificado", 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 8.5);
if (empty($inscritos)) {
    $pdf->Cell(0, 8, mb_convert_encoding("Nenhum atleta inscrito neste curso presencial.", 'ISO-8859-1', 'UTF-8'), 1, 1, 'C');
} else {
    $i = 1;
    foreach ($inscritos as $aluno) {
        $pct = $aluno['percentual_frequencia'];
        $apto = $aluno['apto_certificado'];

        $pdf->Cell(12, 6, $i++, 1, 0, 'C');
        $pdf->Cell(70, 6, mb_convert_encoding(substr($aluno['nome'], 0, 38), 'ISO-8859-1', 'UTF-8'), 1, 0, 'L');
        $pdf->Cell(45, 6, mb_convert_encoding(substr($aluno['dojo'] ?? 'Dojô Central', 0, 24), 'ISO-8859-1', 'UTF-8'), 1, 0, 'L');
        $pdf->Cell(35, 6, mb_convert_encoding(substr($aluno['graduacao'] ?? 'N/A', 0, 18), 'ISO-8859-1', 'UTF-8'), 1, 0, 'L');
        $pdf->Cell(25, 6, $aluno['total_presencas'], 1, 0, 'C');
        $pdf->Cell(20, 6, $aluno['total_faltas'], 1, 0, 'C');
        $pdf->Cell(25, 6, $pct . '%', 1, 0, 'C');

        if ($apto) {
            $pdf->SetTextColor(0, 128, 0); // Verde
            $pdf->Cell(35, 6, mb_convert_encoding("APTO (>=70%)", 'ISO-8859-1', 'UTF-8'), 1, 1, 'C');
        } else {
            $pdf->SetTextColor(220, 53, 69); // Vermelho
            $pdf->Cell(35, 6, mb_convert_encoding("REPROVADO (<70%)", 'ISO-8859-1', 'UTF-8'), 1, 1, 'C');
        }
        $pdf->SetTextColor(33, 37, 41);
    }
}

$pdf->Ln(8);

// Linhas de Assinatura
$y_sig = $pdf->GetY();
if ($y_sig > 160) {
    $pdf->AddPage();
    $y_sig = $pdf->GetY() + 10;
}

$pdf->SetY($y_sig + 5);
$pdf->Cell(125, 5, "__________________________________________", 0, 0, 'C');
$pdf->Cell(17, 5, "", 0, 0, 'C');
$pdf->Cell(125, 5, "__________________________________________", 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(125, 5, mb_convert_encoding($curso['ministrante'], 'ISO-8859-1', 'UTF-8'), 0, 0, 'C');
$pdf->Cell(17, 5, "", 0, 0, 'C');
$pdf->Cell(125, 5, mb_convert_encoding("Diretoria de Ensino e Arbitragem WKKA", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');

$pdf->SetFont('Arial', 'I', 8);
$pdf->Cell(125, 4, mb_convert_encoding("Ministrante do Curso Presencial", 'ISO-8859-1', 'UTF-8'), 0, 0, 'C');
$pdf->Cell(17, 4, "", 0, 0, 'C');
$pdf->Cell(125, 4, mb_convert_encoding("Homologação Institucional", 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="relatorio_presenca_curso_' . $id_curso_presencial . '.pdf"');
$pdf->Output('I');
