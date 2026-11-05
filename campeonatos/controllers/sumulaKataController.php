<?php
/**
 * Controlador de Súmula de Kata
 * Padrão IDÊNTICO ao site principal (controllers/sumulaKataController.php)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . "/../models/sumulaKataModel.php";
include_once __DIR__ . "/../models/auditoriaModel.php";
include_once __DIR__ . "/alertHelper.php";

if (!isset($_SESSION["id_usuario"])) {
    exibirMensagemEredirecionar("Acesso restrito.", "../views/login.php");
}

include_once __DIR__ . "/authHelper.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    csrfExigir('../views/inicio.php');
    exigirPerfil(['mesario']);
    $kataModel = new SumulaKata();
    $tipo = $_POST["tipo"] ?? "";
    $idCampeonato = (int)($_POST["id_campeonato"] ?? 0);
    $idCategoria = (int)($_POST["id_categoria"] ?? 0);
    $idInscricao = (int)($_POST["id_inscricao"] ?? 0);
    $notas = $_POST["notas"] ?? [];
    $arbitros = $_POST["arbitros"] ?? [];

    if (in_array($tipo, ["lancar_notas", "desempate"], true)) {
        $kataNome = trim($_POST["kata_nome"] ?? "");
        if (!is_array($notas) || !is_array($arbitros) || $idInscricao <= 0 || $kataNome === "") {
            exibirMensagemEredirecionar("Informe o atleta e as notas dos árbitros.", "../views/sumula_kata.php?id=" . $idCategoria);
        }

        $notasParaGravar = [];
        foreach ($notas as $ordem => $notaVal) {
            if (!in_array((int)$ordem, [1, 2, 3, 4, 5], true)) {
                exibirMensagemEredirecionar("Ordem de árbitro inválida.", "../views/sumula_kata.php?id=" . $idCategoria);
            }
            if (!is_scalar($notaVal) || trim((string)$notaVal) === "") {
                continue;
            }
            if (!is_numeric($notaVal) || (float)$notaVal < 0.0 || (float)$notaVal > 10.0) {
                exibirMensagemEredirecionar("As notas devem estar entre 0 e 10.", "../views/sumula_kata.php?id=" . $idCategoria);
            }
            if (isset($arbitros[$ordem]) && !is_scalar($arbitros[$ordem])) {
                exibirMensagemEredirecionar("Nome do árbitro inválido.", "../views/sumula_kata.php?id=" . $idCategoria);
            }

            $rodada = $tipo === "desempate" ? 2 : 1;
            $arbNome = trim($arbitros[$ordem] ?? "Árbitro {$ordem}");
            $notasParaGravar[(int)$ordem] = [
                'id_campeonato' => $idCampeonato,
                'id_categoria' => $idCategoria,
                'id_inscricao' => $idInscricao,
                'rodada' => $rodada,
                'is_desempate' => $tipo === "desempate" ? 1 : 0,
                'kata_nome' => $kataNome,
                'arbitro_ordem' => (int)$ordem,
                'arbitro_nome' => $arbNome,
                'nota' => (float)$notaVal,
                'observacao' => $tipo === "desempate" ? 'Desempate oficial com novo Kata' : null
            ];
        }

        foreach ([1, 2, 3] as $ordemObrigatoria) {
            if (!array_key_exists($ordemObrigatoria, $notasParaGravar)) {
                exibirMensagemEredirecionar("Informe as notas dos três árbitros obrigatórios.", "../views/sumula_kata.php?id=" . $idCategoria);
            }
        }
    }

    if ($tipo === "lancar_notas") {
        $kataModel->substituirNotas($notasParaGravar);
        Auditoria::log("LANCAR_NOTAS_KATA", "campeonato_notas_kata", $idInscricao, null, [
            'kata' => $kataNome,
            'notas' => array_column($notasParaGravar, 'nota', 'arbitro_ordem')
        ], null, $idCampeonato);

        exibirMensagemEredirecionar("Notas de Kata registradas e média calculada com sucesso!", "../views/sumula_kata.php?id=" . $idCategoria);

    } elseif ($tipo === "desempate") {
        $kataModel->substituirNotas($notasParaGravar);

        Auditoria::log("DESEMPATE_KATA", "campeonato_notas_kata", $idInscricao, null, [
            'kata' => $kataNome,
            'notas' => array_column($notasParaGravar, 'nota', 'arbitro_ordem')
        ], "Novo Kata de desempate", $idCampeonato);
        exibirMensagemEredirecionar("Notas de desempate de Kata registradas com sucesso!", "../views/sumula_kata.php?id=" . $idCategoria);
    }
}
