<?php
// models/listaPresencaModel.php
include_once __DIR__ . "/../db/conexao.php";

class ListaPresencaModel
{
    private $conexao;

    public function __construct()
    {
        $c = new Conexao();
        $this->conexao = $c->conectar();
    }

    public function salvarPresenca($id_filiado, $id_arte, $data_presenca, $status, $conteudo_aula): bool
    {
        try {
            $stmt = $this->conexao->prepare("
                INSERT INTO lista_presenca (id_filiado, id_arte, data_presenca, status, conteudo_aula)
                VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE status = ?, conteudo_aula = ?
            ");
            $stmt->bind_param("iisssss", $id_filiado, $id_arte, $data_presenca, $status, $conteudo_aula, $status, $conteudo_aula);
            $res = $stmt->execute();
            $stmt->close();
            return $res;
        } catch (Exception $e) {
            error_log("Erro ao salvar presenca: " . $e->getMessage());
            return false;
        }
    }

    public function registrarChamadaLote($id_arte, $data_presenca, $conteudo_aula, $filiadosStatus): bool
    {
        $this->conexao->begin_transaction();
        try {
            // Remove registros existentes daquele dia e daquela modalidade para evitar duplicatas orfas
            $stmtDel = $this->conexao->prepare("DELETE FROM lista_presenca WHERE id_arte = ? AND data_presenca = ?");
            $stmtDel->bind_param("is", $id_arte, $data_presenca);
            $stmtDel->execute();
            $stmtDel->close();

            // Insere os novos dados
            $stmtIns = $this->conexao->prepare("
                INSERT INTO lista_presenca (id_filiado, id_arte, data_presenca, status, conteudo_aula)
                VALUES (?, ?, ?, ?, ?)
            ");

            foreach ($filiadosStatus as $id_filiado => $status) {
                // status: 'P' (presente) ou 'F' (falta)
                $stmtIns->bind_param("iisss", $id_filiado, $id_arte, $data_presenca, $status, $conteudo_aula);
                $stmtIns->execute();
            }
            $stmtIns->close();

            $this->conexao->commit();
            return true;
        } catch (Exception $e) {
            $this->conexao->rollback();
            error_log("Erro ao registrar chamada em lote: " . $e->getMessage());
            return false;
        }
    }

    public function buscarChamadaPorDataEArte($id_arte, $data_presenca): array
    {
        try {
            $stmt = $this->conexao->prepare("
                SELECT id_filiado, status 
                FROM lista_presenca 
                WHERE id_arte = ? AND data_presenca = ?
            ");
            $stmt->bind_param("is", $id_arte, $data_presenca);
            $stmt->execute();
            $result = $stmt->get_result();
            $lista = [];
            while ($row = $result->fetch_assoc()) {
                $lista[$row['id_filiado']] = $row['status'];
            }
            $stmt->close();
            return $lista;
        } catch (Exception $e) {
            error_log("Erro ao buscar chamada por data e arte: " . $e->getMessage());
            return [];
        }
    }

    public function buscarFrequenciaPorFiliado($id_filiado): array
    {
        // Retorna a frequencia total por modalidade do aluno
        $query = "
            SELECT 
                a.id_arte, 
                a.nome AS modalidade,
                COUNT(p.id) AS total_aulas,
                SUM(CASE WHEN p.status = 'P' THEN 1 ELSE 0 END) AS total_presencas,
                SUM(CASE WHEN p.status = 'F' THEN 1 ELSE 0 END) AS total_faltas
            FROM artes_marciais a
            INNER JOIN filiados_graduacoes fg ON a.id_arte = fg.id_arte
            LEFT JOIN lista_presenca p ON a.id_arte = p.id_arte AND p.id_filiado = fg.id_filiado
            WHERE fg.id_filiado = ?
            GROUP BY a.id_arte
        ";
        try {
            $stmt = $this->conexao->prepare($query);
            $stmt->bind_param("i", $id_filiado);
            $stmt->execute();
            $result = $stmt->get_result();
            $resumos = [];
            while ($row = $result->fetch_assoc()) {
                $total = intval($row['total_aulas']);
                $presencas = intval($row['total_presencas']);
                $frequencia = ($total > 0) ? round(($presencas / $total) * 100, 1) : 100.0;
                
                $row['taxa_frequencia'] = $frequencia;
                $resumos[] = $row;
            }
            $stmt->close();
            return $resumos;
        } catch (Exception $e) {
            error_log("Erro ao buscar frequencia por filiado: " . $e->getMessage());
            return [];
        }
    }

    public function listarPresencasDetalhadoPorFiliadoEArte($id_filiado, $id_arte): array
    {
        $query = "
            SELECT data_presenca, status, conteudo_aula 
            FROM lista_presenca 
            WHERE id_filiado = ? AND id_arte = ? 
            ORDER BY data_presenca DESC
        ";
        try {
            $stmt = $this->conexao->prepare($query);
            $stmt->bind_param("ii", $id_filiado, $id_arte);
            $stmt->execute();
            $result = $stmt->get_result();
            $dados = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $dados;
        } catch (Exception $e) {
            error_log("Erro ao listar presencas detalhadas: " . $e->getMessage());
            return [];
        }
    }

    public function registrarChamadaCursoPresencial($id_curso_presencial, $data_presenca, $conteudo_aula, $filiadosStatus): bool
    {
        $this->conexao->begin_transaction();
        try {
            // Remove registros existentes daquele dia e daquele curso para evitar duplicatas
            $stmtDel = $this->conexao->prepare("DELETE FROM lista_presenca WHERE id_curso_presencial = ? AND data_presenca = ?");
            $stmtDel->bind_param("is", $id_curso_presencial, $data_presenca);
            $stmtDel->execute();
            $stmtDel->close();

            // Insere os novos dados
            $stmtIns = $this->conexao->prepare("
                INSERT INTO lista_presenca (id_filiado, id_curso_presencial, data_presenca, status, conteudo_aula)
                VALUES (?, ?, ?, ?, ?)
            ");

            foreach ($filiadosStatus as $id_filiado => $status) {
                $stmtIns->bind_param("iisss", $id_filiado, $id_curso_presencial, $data_presenca, $status, $conteudo_aula);
                $stmtIns->execute();
            }
            $stmtIns->close();

            // Atualiza status do curso presencial para 'em_andamento' se ainda estiver 'aberto'
            $stmtUpd = $this->conexao->prepare("UPDATE cursos_presenciais SET status = 'em_andamento' WHERE id_curso_presencial = ? AND status = 'aberto'");
            $stmtUpd->bind_param("i", $id_curso_presencial);
            $stmtUpd->execute();
            $stmtUpd->close();

            $this->conexao->commit();
            return true;
        } catch (Exception $e) {
            $this->conexao->rollback();
            error_log("Erro ao registrar chamada de curso presencial: " . $e->getMessage());
            return false;
        }
    }

    public function buscarChamadaPorDataECursoPresencial($id_curso_presencial, $data_presenca): array
    {
        try {
            $stmt = $this->conexao->prepare("
                SELECT id_filiado, status 
                FROM lista_presenca 
                WHERE id_curso_presencial = ? AND data_presenca = ?
            ");
            $stmt->bind_param("is", $id_curso_presencial, $data_presenca);
            $stmt->execute();
            $result = $stmt->get_result();
            $lista = [];
            while ($row = $result->fetch_assoc()) {
                $lista[$row['id_filiado']] = $row['status'];
            }
            $stmt->close();
            return $lista;
        } catch (Exception $e) {
            error_log("Erro ao buscar chamada por data e curso presencial: " . $e->getMessage());
            return [];
        }
    }

    public function listarAulasRealizadasCursosPresenciais($id_curso_presencial = null): array
    {
        $where = $id_curso_presencial ? "WHERE p.id_curso_presencial = " . intval($id_curso_presencial) : "WHERE p.id_curso_presencial IS NOT NULL";
        $query = "
            SELECT 
                p.id_curso_presencial, 
                p.data_presenca, 
                p.conteudo_aula, 
                c.titulo AS curso_titulo,
                c.total_aulas,
                c.carga_horaria,
                COUNT(p.id) AS total_alunos, 
                SUM(CASE WHEN p.status = 'P' THEN 1 ELSE 0 END) AS total_presentes,
                SUM(CASE WHEN p.status = 'F' THEN 1 ELSE 0 END) AS total_faltas
            FROM lista_presenca p 
            INNER JOIN cursos_presenciais c ON p.id_curso_presencial = c.id_curso_presencial 
            {$where}
            GROUP BY p.id_curso_presencial, p.data_presenca, p.conteudo_aula, c.titulo, c.total_aulas, c.carga_horaria
            ORDER BY p.data_presenca DESC
        ";
        try {
            $resultado = $this->conexao->query($query);
            if ($resultado) {
                $dados = $resultado->fetch_all(MYSQLI_ASSOC);
                $resultado->free();
                return $dados;
            }
        } catch (Exception $e) {
            error_log("Erro ao listar aulas de cursos presenciais: " . $e->getMessage());
        }
        return [];
    }

    public function excluirAulaRealizadaCursoPresencial($id_curso_presencial, $data_presenca): bool
    {
        try {
            $stmt = $this->conexao->prepare("DELETE FROM lista_presenca WHERE id_curso_presencial = ? AND data_presenca = ?");
            $stmt->bind_param("is", $id_curso_presencial, $data_presenca);
            $res = $stmt->execute();
            $stmt->close();
            return $res;
        } catch (Exception $e) {
            error_log("Erro ao excluir aula de curso presencial: " . $e->getMessage());
            return false;
        }
    }

    public function listarAulasRealizadas(): array
    {
        $query = "
            SELECT 
                p.id_arte, 
                p.data_presenca, 
                p.conteudo_aula, 
                a.nome AS modalidade, 
                COUNT(p.id) AS total_alunos, 
                SUM(CASE WHEN p.status = 'P' THEN 1 ELSE 0 END) AS total_presentes
            FROM lista_presenca p 
            INNER JOIN artes_marciais a ON p.id_arte = a.id_arte 
            GROUP BY p.id_arte, p.data_presenca, p.conteudo_aula, a.nome
            ORDER BY p.data_presenca DESC
        ";
        try {
            $resultado = $this->conexao->query($query);
            if ($resultado) {
                $dados = $resultado->fetch_all(MYSQLI_ASSOC);
                $resultado->free();
                return $dados;
            }
        } catch (Exception $e) {
            error_log("Erro ao listar aulas realizadas: " . $e->getMessage());
        }
        return [];
    }

    public function excluirAulaRealizada($id_arte, $data_presenca): bool
    {
        try {
            $stmt = $this->conexao->prepare("DELETE FROM lista_presenca WHERE id_arte = ? AND data_presenca = ?");
            $stmt->bind_param("is", $id_arte, $data_presenca);
            $res = $stmt->execute();
            $stmt->close();
            return $res;
        } catch (Exception $e) {
            error_log("Erro ao excluir aula realizada: " . $e->getMessage());
            return false;
        }
    }
}
?>
