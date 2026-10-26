<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\CampeonatoModel;
use App\Models\TatameModel;
use App\Models\LutaModel;
use App\Models\AuditoriaModel;

/**
 * Controlador de Gestão de Tatames e Filas de Combate
 */
class TatameController extends Controller
{
    public function index(string $id): void
    {
        $this->requireAuth();
        $id = (int)$id;
        $campeonato = CampeonatoModel::find($id);

        if (!$campeonato) {
            Session::flash('error', 'Campeonato não encontrado.');
            $this->redirect('/campeonatos');
        }

        $tatames = TatameModel::byCampeonato($id);

        $this->render('tatames/index', [
            'title' => 'Gestão de Tatames | ' . $campeonato['titulo'],
            'campeonato' => $campeonato,
            'tatames' => $tatames
        ]);
    }

    public function store(): void
    {
        $this->requireAdmin();
        $this->validateCsrf();

        $idCampeonato = (int)$this->post('id_campeonato', 0);
        $numero = (int)$this->post('numero', 0);
        $nome = trim($this->post('nome', ''));

        if (!CampeonatoModel::find($idCampeonato) || $numero < 1 || $nome === '') {
            Session::flash('error', 'Informe um campeonato, número e nome válidos para o tatame.');
            $this->redirect("/campeonatos/{$idCampeonato}/tatames");
        }

        if (TatameModel::existsByNumber($idCampeonato, $numero)) {
            Session::flash('error', "Já existe um tatame com o número {$numero} neste campeonato.");
            $this->redirect("/campeonatos/{$idCampeonato}/tatames");
        }

        $idTatame = TatameModel::create([
            'id_campeonato' => $idCampeonato,
            'numero' => $numero,
            'nome' => $nome,
            'status' => 'disponivel'
        ]);

        AuditoriaModel::log('CRIAR_TATAME', 'campeonato_tatames', $idTatame, null, ['nome' => $nome], null, $idCampeonato);
        Session::flash('success', "Tatame '{$nome}' cadastrado com sucesso!");
        $this->redirect("/campeonatos/{$idCampeonato}/tatames");
    }

    public function panel(string $idTatame): void
    {
        $this->requireAuth();
        $idTatame = (int)$idTatame;

        $tatame = TatameModel::find($idTatame);
        if (!$tatame) {
            Session::flash('error', 'Tatame não encontrado.');
            $this->redirect('/campeonatos');
        }

        $campeonato = CampeonatoModel::find((int)$tatame['id_campeonato']);
        $lutas = LutaModel::byTatame($idTatame);
        $lutasDisponiveis = LutaModel::unassignedByCampeonato((int)$tatame['id_campeonato']);

        $this->render('tatames/panel', [
            'title' => 'Mesa: ' . $tatame['nome'] . ' | ' . $campeonato['titulo'],
            'campeonato' => $campeonato,
            'tatame' => $tatame,
            'lutas' => $lutas,
            'lutasDisponiveis' => $lutasDisponiveis
        ]);
    }

    public function assignFight(string $idTatame): void
    {
        $this->requireAuth();
        $this->validateCsrf();
        $idTatame = (int)$idTatame;
        $idLuta = (int)$this->post('id_luta', 0);
        $tatame = TatameModel::find($idTatame);

        if (!$tatame || $idLuta <= 0) {
            Session::flash('error', 'Selecione um tatame e uma luta válidos.');
            $this->redirect($tatame ? "/tatames/{$idTatame}/painel" : '/campeonatos');
        }

        if (!LutaModel::assignTatame($idLuta, $idTatame)) {
            Session::flash('error', 'A luta não pode ser atribuída. Ela pode já estar em outra fila ou não pertencer a este campeonato.');
            $this->redirect("/tatames/{$idTatame}/painel");
        }

        Session::flash('success', 'Luta adicionada à fila e chamada para este tatame.');
        $this->redirect("/tatames/{$idTatame}/painel");
    }

    public function bigScreen(string $idTatame): void
    {
        $idTatame = (int)$idTatame;
        $tatame = TatameModel::find($idTatame);

        if (!$tatame) {
            http_response_code(404);
            echo "Tatame não encontrado.";
            exit;
        }

        $campeonato = CampeonatoModel::find((int)$tatame['id_campeonato']);
        $lutaAtual = $tatame['luta_em_andamento_id'] ? LutaModel::find((int)$tatame['luta_em_andamento_id']) : null;
        $proximasLutas = LutaModel::byTatame($idTatame, 'chamada');

        $this->render('tatames/bigscreen', [
            'title' => 'Telão ' . $tatame['nome'] . ' | ' . $campeonato['titulo'],
            'campeonato' => $campeonato,
            'tatame' => $tatame,
            'lutaAtual' => $lutaAtual,
            'proximasLutas' => $proximasLutas
        ], 'layouts/tatame');
    }
}
