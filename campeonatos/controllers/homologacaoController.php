<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\CampeonatoModel;
use App\Models\CategoriaModel;
use App\Models\ClassificacaoModel;
use App\Models\LutaModel;
use App\Models\SumulaKataModel;
use App\Models\SumulaTameshiwariModel;
use App\Models\SumulaKumiteModel;
use App\Models\AuditoriaModel;

/**
 * Controlador de Homologação de Resultados e Classificação Oficial
 */
class HomologacaoController extends Controller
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

        $categorias = CategoriaModel::byCampeonato($id);
        $tabelaMedalhas = ClassificacaoModel::getMedalTable($id);

        // Agrupa pódios por categoria
        $podiosPorCategoria = [];
        foreach ($categorias as $cat) {
            $podiosPorCategoria[$cat['id_categoria']] = ClassificacaoModel::byCategoria((int)$cat['id_categoria']);
        }

        $this->render('resultados/index', [
            'title' => 'Resultados Oficiais | ' . $campeonato['titulo'],
            'campeonato' => $campeonato,
            'categorias' => $categorias,
            'podiosPorCategoria' => $podiosPorCategoria,
            'tabelaMedalhas' => $tabelaMedalhas
        ]);
    }

    public function homologate(string $id, string $idCategoria): void
    {
        $this->requireAdmin();
        $this->validateCsrf();
        $idCampeonato = (int)$id;
        $idCategoria = (int)$idCategoria;

        $categoria = CategoriaModel::find($idCategoria);
        if (!$categoria) {
            Session::flash('error', 'Categoria não encontrada.');
            $this->redirect("/campeonatos/{$idCampeonato}/resultados");
        }
        if ((int)$categoria['id_campeonato'] !== $idCampeonato) {
            Session::flash('error', 'A categoria não pertence ao campeonato informado.');
            $this->redirect("/campeonatos/{$idCampeonato}/resultados");
        }

        $modalidade = $categoria['modalidade'];
        $ranking = [];

        if ($modalidade === 'kumite') {
            $chave = \App\Models\ChaveModel::byCategoria($idCategoria);
            if (!$chave) {
                Session::flash('error', 'Chaveamento inexistente.');
                $this->redirect("/campeonatos/{$idCampeonato}/resultados");
            }
            $lutas = LutaModel::byChave((int)$chave['id_chave']);
            $finalMatch = end($lutas);
            if (!$finalMatch || empty($finalMatch['id_vencedor'])) {
                Session::flash('error', 'A luta final precisa ser concluída antes da homologação do pódio.');
                $this->redirect("/campeonatos/{$idCampeonato}/resultados");
            }
            $campeaoId = (int)$finalMatch['id_vencedor'];
            $viceId = $campeaoId === (int)$finalMatch['id_inscricao_aka']
                ? (int)$finalMatch['id_inscricao_shiro']
                : (int)$finalMatch['id_inscricao_aka'];
            $ranking = array_filter([$campeaoId, $viceId]);
        } elseif ($modalidade === 'kata') {
            $ranking = SumulaKataModel::getRanking($idCategoria, 1);
        } elseif ($modalidade === 'tameshiwari') {
            $ranking = array_values(array_filter(
                SumulaTameshiwariModel::getRanking($idCategoria),
                fn($item) => (int)$item['total_oficinas_realizadas'] > 0
            ));
        }

        if (empty($ranking)) {
            Session::flash('error', 'Não há resultados registrados para homologar nesta categoria.');
            $this->redirect("/campeonatos/{$idCampeonato}/resultados");
        }

        $medalhas = [
            ['colocacao' => 1, 'medalha' => 'ouro', 'pontos' => 10],
            ['colocacao' => 2, 'medalha' => 'prata', 'pontos' => 6],
            ['colocacao' => 3, 'medalha' => 'bronze', 'pontos' => 3],
        ];
        $conn = \App\Core\Database::getConnection();
        $conn->begin_transaction();
        try {
            ClassificacaoModel::deleteByCategoria($idCategoria);
            foreach (array_slice(array_values($ranking), 0, 3) as $index => $resultado) {
                $idInscricao = is_array($resultado)
                    ? (int)$resultado['id_inscricao']
                    : (int)$resultado;
                $medalha = $medalhas[$index];
                ClassificacaoModel::savePodium(
                    $idCampeonato,
                    $idCategoria,
                    $idInscricao,
                    $medalha['colocacao'],
                    $medalha['medalha'],
                    $medalha['pontos']
                );
            }

            AuditoriaModel::log('HOMOLOGAR_CATEGORIA', 'campeonato_categorias', $idCategoria, null, [
                'modalidade' => $modalidade
            ], 'Homologação oficial de resultados', $idCampeonato);
            $conn->commit();
        } catch (\Exception $e) {
            $conn->rollback();
            Session::flash('error', 'Não foi possível homologar os resultados: ' . $e->getMessage());
            $this->redirect("/campeonatos/{$idCampeonato}/resultados");
        }

        Session::flash('success', "Resultados da categoria '{$categoria['nome']}' homologados oficialmente com sucesso!");
        $this->redirect("/campeonatos/{$idCampeonato}/resultados");
    }

    public function rectify(string $id, string $idSumula): void
    {
        $this->requireAdmin();
        $this->validateCsrf();
        $idCampeonato = (int)$id;
        $idSumula = (int)$idSumula;

        $justificativa = trim($this->post('justificativa', ''));
        if (empty($justificativa)) {
            Session::flash('error', 'A retificação de um resultado homologado exige justificativa formal obrigatória.');
            $this->redirect("/campeonatos/{$idCampeonato}/resultados");
        }

        $sumula = SumulaKumiteModel::byLuta($idSumula);
        AuditoriaModel::log('RETIFICAR_SUMULA', 'campeonato_sumulas_kumite', $idSumula, $sumula, null, $justificativa, $idCampeonato);

        Session::flash('success', 'Procedimento de retificação registrado na auditoria oficial.');
        $this->redirect("/campeonatos/{$idCampeonato}/resultados");
    }
}
