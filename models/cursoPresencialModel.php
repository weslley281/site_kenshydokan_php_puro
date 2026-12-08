<?php
// models/cursoPresencialModel.php
include_once __DIR__ . "/../db/conexao.php";
include_once __DIR__ . "/certificadoManualModel.php";

class CursoPresencialModel
{
    private $conexao;

    public function __construct()
    {
        $c = new Conexao();
        $this->conexao = $c->conectar();
    }

    public function criarCursoPresencial($titulo, $descricao, $ministrante, $local, $total_aulas, $carga_horaria, $valor, $data_inicio, $data_fim): bool
    {
        try {
            $total_aulas = max(1, intval($total_aulas));
            $carga_horaria = max(1, intval($carga_horaria));
            $valor = floatval($valor);
            $dataCriacao = date('Y-m-d');
            $status = 'aberto';

            $stmt = $this->conexao->prepare("
                INSERT INTO cursos_presenciais 
                (titulo, descricao, ministrante, local, total_aulas, carga_horaria, valor, data_inicio, data_fim, status, dataCriacao)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("ssssiidssss", $titulo, $descricao, $ministrante, $local, $total_aulas, $carga_horaria, $valor, $data_inicio, $data_fim, $status, $dataCriacao);
            $res = $stmt->execute();
            $stmt->close();
            return $res;
        } catch (Exception $e) {
            error_log("Erro ao criar curso presencial: " . $e->getMessage());
            return false;
        }
    }

    public function atualizarCursoPresencial($id_curso, $titulo, $descricao, $ministrante, $local, $total_aulas, $carga_horaria, $valor, $data_inicio, $data_fim, $status): bool
    {
        try {
            $total_aulas = max(1, intval($total_aulas));
            $carga_horaria = max(1, intval($carga_horaria));
            $valor = floatval($valor);

            $stmt = $this->conexao->prepare("
                UPDATE cursos_presenciais 
                SET titulo = ?, descricao = ?, ministrante = ?, local = ?, total_aulas = ?, carga_horaria = ?, valor = ?, data_inicio = ?, data_fim = ?, status = ?
                WHERE id_curso_presencial = ?
            ");
            $stmt->bind_param("ssssiidsssi", $titulo, $descricao, $ministrante, $local, $total_aulas, $carga_horaria, $valor, $data_inicio, $data_fim, $status, $id_curso);
            $res = $stmt->execute();
            $stmt->close();
            return $res;
        } catch (Exception $e) {
            error_log("Erro ao atualizar curso presencial: " . $e->getMessage());
            return false;
        }
    }

    public function excluirCursoPresencial($id_curso): bool
    {
        try {
            $stmt = $this->conexao->prepare("DELETE FROM cursos_presenciais WHERE id_curso_presencial = ?");
            $stmt->bind_param("i", $id_curso);
            $res = $stmt->execute();
            $stmt->close();
            return $res;
        } catch (Exception $e) {
            error_log("Erro ao excluir curso presencial: " . $e->getMessage());
            return false;
        }
    }

    public function buscarPorId($id_curso)
    {
        try {
            $stmt = $this->conexao->prepare("SELECT * FROM cursos_presenciais WHERE id_curso_presencial = ?");
            $stmt->bind_param("i", $id_curso);
            $stmt->execute();
            $result = $stmt->get_result();
            $curso = $result->fetch_assoc();
            $stmt->close();
            return $curso;
        } catch (Exception $e) {
            error_log("Erro ao buscar curso presencial por ID: " . $e->getMessage());
            return null;
        }
    }

    public function listarTodos(): array
    {
        $dados = [];
        $query = "
            SELECT c.*, 
                   (SELECT COUNT(*) FROM cursos_presenciais_inscricoes i WHERE i.id_curso_presencial = c.id_curso_presencial) AS total_inscritos,
                   (SELECT COUNT(DISTINCT data_presenca) FROM lista_presenca p WHERE p.id_curso_presencial = c.id_curso_presencial) AS total_aulas_dadas
            FROM cursos_presenciais c
            ORDER BY c.status = 'aberto' DESC, c.status = 'em_andamento' DESC, c.data_inicio DESC
        ";
        try {
            $resultado = $this->conexao->query($query);
            if ($resultado) {
                $dados = $resultado->fetch_all(MYSQLI_ASSOC);
                $resultado->free();
            }
        } catch (Exception $e) {
            error_log("Erro ao listar cursos presenciais: " . $e->getMessage());
        }
        return $dados;
    }

    public function inscreverFiliado($id_curso_presencial, $id_filiado): bool
    {
        try {
            $hoje = date('Y-m-d');
            $stmt = $this->conexao->prepare("
                INSERT IGNORE INTO cursos_presenciais_inscricoes (id_curso_presencial, id_filiado, data_inscricao)
                VALUES (?, ?, ?)
            ");
            $stmt->bind_param("iis", $id_curso_presencial, $id_filiado, $hoje);
            $res = $stmt->execute();
            $stmt->close();
            return $res;
        } catch (Exception $e) {
            error_log("Erro ao inscrever filiado em curso presencial: " . $e->getMessage());
            return false;
        }
    }

    public function removerInscricao($id_curso_presencial, $id_filiado): bool
    {
        try {
            $stmt = $this->conexao->prepare("DELETE FROM cursos_presenciais_inscricoes WHERE id_curso_presencial = ? AND id_filiado = ?");
            $stmt->bind_param("ii", $id_curso_presencial, $id_filiado);
            $res = $stmt->execute();
            $stmt->close();
            return $res;
        } catch (Exception $e) {
            error_log("Erro ao remover inscricao de curso presencial: " . $e->getMessage());
            return false;
        }
    }

    public function listarInscritosComFrequencia($id_curso_presencial): array
    {
        $inscritos = [];
        $query = "
            SELECT 
                i.id AS id_inscricao,
                i.data_inscricao,
                i.certificado_gerado,
                f.id_filiado,
                f.nome,
                f.email,
                f.telefone,
                f.dojo,
                g.graduacao,
                c.total_aulas,
                c.carga_horaria,
                c.titulo AS titulo_curso,
                COALESCE(SUM(CASE WHEN p.status = 'P' THEN 1 ELSE 0 END), 0) AS total_presencas,
                COALESCE(SUM(CASE WHEN p.status = 'F' THEN 1 ELSE 0 END), 0) AS total_faltas
            FROM cursos_presenciais_inscricoes i
            INNER JOIN cursos_presenciais c ON i.id_curso_presencial = c.id_curso_presencial
            INNER JOIN filiados f ON i.id_filiado = f.id_filiado
            LEFT JOIN graduacoes g ON g.id_graduacao = COALESCE(
                (SELECT id_graduacao FROM filiados_graduacoes WHERE id_filiado = f.id_filiado AND id_arte = 1 LIMIT 1), 
                (SELECT id_graduacao FROM filiados_graduacoes WHERE id_filiado = f.id_filiado LIMIT 1)
            )
            LEFT JOIN lista_presenca p ON p.id_curso_presencial = i.id_curso_presencial AND p.id_filiado = i.id_filiado
            WHERE i.id_curso_presencial = ?
            GROUP BY i.id, i.data_inscricao, i.certificado_gerado, f.id_filiado, f.nome, f.email, f.telefone, f.dojo, g.graduacao, c.total_aulas, c.carga_horaria, c.titulo
            ORDER BY f.nome ASC
        ";

        try {
            $stmt = $this->conexao->prepare($query);
            $stmt->bind_param("i", $id_curso_presencial);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $totalAulas = max(1, intval($row['total_aulas']));
                $presencas = intval($row['total_presencas']);
                $frequencia = round(($presencas / $totalAulas) * 100, 1);
                $row['percentual_frequencia'] = min(100.0, $frequencia);
                $row['apto_certificado'] = ($row['percentual_frequencia'] >= 70.0);
                $inscritos[] = $row;
            }
            $stmt->close();
        } catch (Exception $e) {
            error_log("Erro ao listar inscritos com frequencia: " . $e->getMessage());
        }
        return $inscritos;
    }

    public function encerrarCursoEGerarCertificados($id_curso_presencial): array
    {
        $curso = $this->buscarPorId($id_curso_presencial);
        if (!$curso) {
            return ['sucesso' => false, 'erro' => 'Curso presencial não encontrado.'];
        }

        $inscritos = $this->listarInscritosComFrequencia($id_curso_presencial);
        $totalAptos = 0;
        $totalReprovados = 0;
        $certificadosGerados = 0;

        $manualModel = new CertificadoManualModel();
        $hoje = date('Y-m-d');
        $tituloCertificado = "Certificado de Conclusão - " . $curso['titulo'] . " (" . $curso['carga_horaria'] . "h)";

        $this->conexao->begin_transaction();
        try {
            foreach ($inscritos as $aluno) {
                if ($aluno['apto_certificado']) {
                    $totalAptos++;
                    if (empty($aluno['certificado_gerado'])) {
                        // Cria registro em certificados_manuais para ser impresso via FPDF
                        $criou = $manualModel->criarCertificadoManual($aluno['id_filiado'], $tituloCertificado, $hoje);
                        if ($criou) {
                            $stmtUpd = $this->conexao->prepare("UPDATE cursos_presenciais_inscricoes SET certificado_gerado = 1 WHERE id = ?");
                            $stmtUpd->bind_param("i", $aluno['id_inscricao']);
                            $stmtUpd->execute();
                            $stmtUpd->close();
                            $certificadosGerados++;
                        }
                    }
                } else {
                    $totalReprovados++;
                }
            }

            // Atualiza status do curso para encerrado
            $stmtStatus = $this->conexao->prepare("UPDATE cursos_presenciais SET status = 'encerrado', data_fim = COALESCE(data_fim, ?) WHERE id_curso_presencial = ?");
            $stmtStatus->bind_param("si", $hoje, $id_curso_presencial);
            $stmtStatus->execute();
            $stmtStatus->close();

            $this->conexao->commit();

            return [
                'sucesso' => true,
                'total_inscritos' => count($inscritos),
                'total_aptos' => $totalAptos,
                'total_reprovados' => $totalReprovados,
                'certificados_gerados' => $certificadosGerados
            ];
        } catch (Exception $e) {
            $this->conexao->rollback();
            error_log("Erro ao encerrar curso presencial e gerar certificados: " . $e->getMessage());
            return ['sucesso' => false, 'erro' => $e->getMessage()];
        }
    }

    public function listarCursosAtivosComFrequenciaFiliado($id_filiado): array
    {
        $dados = [];
        $query = "
            SELECT 
                c.id_curso_presencial,
                c.titulo,
                c.ministrante,
                c.local,
                c.total_aulas,
                c.carga_horaria,
                c.status,
                c.data_inicio,
                c.data_fim,
                COALESCE(SUM(CASE WHEN p.status = 'P' THEN 1 ELSE 0 END), 0) AS total_presencas,
                COALESCE(SUM(CASE WHEN p.status = 'F' THEN 1 ELSE 0 END), 0) AS total_faltas
            FROM cursos_presenciais c
            LEFT JOIN lista_presenca p 
                ON p.id_curso_presencial = c.id_curso_presencial AND p.id_filiado = ?
            WHERE c.status != 'encerrado'
            GROUP BY c.id_curso_presencial, c.titulo, c.ministrante, c.local, c.total_aulas, c.carga_horaria, c.status, c.data_inicio, c.data_fim
            ORDER BY c.status = 'em_andamento' DESC, c.data_inicio DESC
        ";
        try {
            $stmt = $this->conexao->prepare($query);
            $stmt->bind_param("i", $id_filiado);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $totalAulas = max(1, intval($row['total_aulas']));
                $presencas = intval($row['total_presencas']);
                $row['total_aulas'] = intval($row['total_aulas']);
                $row['total_presencas'] = $presencas;
                $row['total_faltas'] = intval($row['total_faltas']);
                $row['taxa_frequencia'] = min(100.0, round(($presencas / $totalAulas) * 100, 1));
                $dados[] = $row;
            }
            $stmt->close();
        } catch (Exception $e) {
            error_log("Erro ao listar cursos presenciais ativos com frequência do filiado: " . $e->getMessage());
        }
        return $dados;
    }

    public function contarTotalCursos(): int
    {
        try {
            $res = $this->conexao->query("SELECT COUNT(*) AS total FROM cursos_presenciais");
            if ($res) {
                $row = $res->fetch_assoc();
                $res->free();
                return intval($row['total'] ?? 0);
            }
        } catch (Exception $e) {
            error_log("Erro ao contar cursos presenciais: " . $e->getMessage());
        }
        return 0;
    }
}
