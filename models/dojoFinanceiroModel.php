<?php
include_once __DIR__ . "/../db/conexao.php";

class DojoFinanceiroModel
{
    private $conexao;

    public function __construct()
    {
        $c = new Conexao();
        $this->conexao = $c->conectar();
        $this->garantirColunasExtras();
    }

    private function garantirColunasExtras(): void
    {
        try {
            $colunas = ['comprovante' => 'VARCHAR(255) NULL', 'centro_custo' => 'VARCHAR(120) NULL'];
            foreach ($colunas as $col => $def) {
                $res = $this->conexao->query("SHOW COLUMNS FROM dojo_financeiro LIKE '{$col}'");
                if ($res && $res->num_rows === 0) {
                    $this->conexao->query("ALTER TABLE dojo_financeiro ADD COLUMN {$col} {$def}");
                }
            }
        } catch (Exception $e) {
            error_log("Erro ao verificar colunas extras em dojo_financeiro: " . $e->getMessage());
        }
    }

    public function registrarMovimentacao($descricao, $tipo, $valor, $data_movimentacao, $categoria, $id_referencia = null, $comprovante = null, $centro_custo = null): bool
    {
        try {
            $stmt = $this->conexao->prepare("
                INSERT INTO dojo_financeiro (descricao, tipo, valor, data_movimentacao, categoria, id_referencia, comprovante, centro_custo)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("ssdssiss", $descricao, $tipo, $valor, $data_movimentacao, $categoria, $id_referencia, $comprovante, $centro_custo);
            $resultado = $stmt->execute();
            $stmt->close();
            return $resultado;
        } catch (Exception $e) {
            error_log("Erro ao registrar movimentação financeira: " . $e->getMessage());
            return false;
        }
    }

    public function excluirMovimentacao($id): bool
    {
        try {
            $stmt = $this->conexao->prepare("DELETE FROM dojo_financeiro WHERE id = ?");
            $stmt->bind_param("i", $id);
            $resultado = $stmt->execute();
            $stmt->close();
            return $resultado;
        } catch (Exception $e) {
            error_log("Erro ao excluir movimentação financeira: " . $e->getMessage());
            return false;
        }
    }

    public function buscarMovimentacoesMes($referencia_mes, $excluir_mensalidades = false): array
    {
        $movimentacoes = [];
        $data_inicio = $referencia_mes . '-01';
        $data_fim = date("Y-m-t", strtotime($data_inicio));

        $filtro = $excluir_mensalidades ? " AND (categoria != 'mensalidade' OR categoria IS NULL)" : "";
        $query = "
            SELECT * FROM dojo_financeiro 
            WHERE data_movimentacao BETWEEN ? AND ? {$filtro}
            ORDER BY data_movimentacao DESC, id DESC
        ";

        try {
            $stmt = $this->conexao->prepare($query);
            $stmt->bind_param("ss", $data_inicio, $data_fim);
            $stmt->execute();
            $result = $stmt->get_result();
            $movimentacoes = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } catch (Exception $e) {
            error_log("Erro ao buscar movimentações financeiras: " . $e->getMessage());
        }
        return $movimentacoes;
    }

    public function buscarResumoFinanceiroMes($referencia_mes, $excluir_mensalidades = false): array
    {
        $resumo = ['entradas' => 0.00, 'saidas' => 0.00, 'saldo' => 0.00];
        $data_inicio = $referencia_mes . '-01';
        $data_fim = date("Y-m-t", strtotime($data_inicio));

        $filtro = $excluir_mensalidades ? " AND (categoria != 'mensalidade' OR categoria IS NULL)" : "";
        $query = "
            SELECT tipo, SUM(valor) as total 
            FROM dojo_financeiro 
            WHERE data_movimentacao BETWEEN ? AND ? {$filtro}
            GROUP BY tipo
        ";

        try {
            $stmt = $this->conexao->prepare($query);
            $stmt->bind_param("ss", $data_inicio, $data_fim);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                if ($row['tipo'] == 'entrada') {
                    $resumo['entradas'] = floatval($row['total']);
                } elseif ($row['tipo'] == 'saida') {
                    $resumo['saidas'] = floatval($row['total']);
                }
            }
            $resumo['saldo'] = $resumo['entradas'] - $resumo['saidas'];
            $stmt->close();
        } catch (Exception $e) {
            error_log("Erro ao calcular resumo financeiro: " . $e->getMessage());
        }
        return $resumo;
    }

    public function buscarResumoAnual($ano, $excluir_mensalidades = false): array
    {
        $dados = [];
        $filtro = $excluir_mensalidades ? " AND (categoria != 'mensalidade' OR categoria IS NULL)" : "";
        $query = "
            SELECT 
                DATE_FORMAT(data_movimentacao, '%Y-%m') AS mes_ref,
                SUM(CASE WHEN tipo = 'entrada' THEN valor ELSE 0 END) AS entradas,
                SUM(CASE WHEN tipo = 'saida' THEN valor ELSE 0 END) AS saidas
            FROM dojo_financeiro
            WHERE YEAR(data_movimentacao) = ? {$filtro}
            GROUP BY DATE_FORMAT(data_movimentacao, '%Y-%m')
            ORDER BY mes_ref ASC
        ";
        try {
            $stmt = $this->conexao->prepare($query);
            $stmt->bind_param("i", $ano);
            $stmt->execute();
            $result = $stmt->get_result();
            $dados = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } catch (Exception $e) {
            error_log("Erro ao buscar resumo anual: " . $e->getMessage());
        }
        return $dados;
    }

    public function buscarResumoPorCategoriaMes($referencia_mes): array
    {
        $dados = [];
        $data_inicio = $referencia_mes . '-01';
        $data_fim = date("Y-m-t", strtotime($data_inicio));
        try {
            $stmt = $this->conexao->prepare("
                SELECT COALESCE(categoria, 'outros') AS categoria, tipo, SUM(valor) AS total
                FROM dojo_financeiro
                WHERE data_movimentacao BETWEEN ? AND ?
                GROUP BY categoria, tipo
                ORDER BY total DESC
            ");
            $stmt->bind_param("ss", $data_inicio, $data_fim);
            $stmt->execute();
            $dados = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } catch (Exception $e) {
            error_log("Erro ao buscar DRE mensal: " . $e->getMessage());
        }
        return $dados;
    }

    public function buscarResumoPorCategoriaAno($ano, $excluir_mensalidades = false): array
    {
        $dados = [];
        $filtro = $excluir_mensalidades ? " AND (categoria != 'mensalidade' OR categoria IS NULL)" : "";
        try {
            $stmt = $this->conexao->prepare("
                SELECT COALESCE(categoria, 'outros') AS categoria, tipo, SUM(valor) AS total
                FROM dojo_financeiro
                WHERE YEAR(data_movimentacao) = ? {$filtro}
                GROUP BY categoria, tipo
                ORDER BY total DESC
            ");
            $stmt->bind_param("i", $ano);
            $stmt->execute();
            $dados = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } catch (Exception $e) {
            error_log("Erro ao buscar DRE anual: " . $e->getMessage());
        }
        return $dados;
    }

    public function buscarResumoPorCentroCusto($ano, $excluir_mensalidades = false): array
    {
        $dados = [];
        $filtro = $excluir_mensalidades ? " AND (categoria != 'mensalidade' OR categoria IS NULL)" : "";
        try {
            $stmt = $this->conexao->prepare("
                SELECT 
                    COALESCE(NULLIF(TRIM(centro_custo), ''), 'Institucional Geral') AS centro_custo,
                    SUM(CASE WHEN tipo = 'entrada' THEN valor ELSE 0 END) AS entradas,
                    SUM(CASE WHEN tipo = 'saida' THEN valor ELSE 0 END) AS saidas,
                    COUNT(*) AS qtd_lancamentos
                FROM dojo_financeiro
                WHERE YEAR(data_movimentacao) = ? {$filtro}
                GROUP BY COALESCE(NULLIF(TRIM(centro_custo), ''), 'Institucional Geral')
                ORDER BY (SUM(CASE WHEN tipo = 'entrada' THEN valor ELSE 0 END) - SUM(CASE WHEN tipo = 'saida' THEN valor ELSE 0 END)) DESC
            ");
            $stmt->bind_param("i", $ano);
            $stmt->execute();
            $dados = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } catch (Exception $e) {
            error_log("Erro ao buscar resumo por centro de custo: " . $e->getMessage());
        }
        return $dados;
    }

    public function buscarResumoPorDojo($ano): array
    {
        $dados = [];
        try {
            $stmt = $this->conexao->prepare("
                SELECT 
                    COALESCE(NULLIF(TRIM(f.dojo), ''), 'Não informado') AS dojo_nome,
                    COUNT(DISTINCT f.id_filiado) AS total_atletas,
                    SUM(CASE WHEN m.status_pagamento = 'pago' THEN m.valor ELSE 0 END) AS total_pago,
                    SUM(CASE WHEN m.status_pagamento IN ('pendente', 'atrasado') THEN m.valor ELSE 0 END) AS total_aberto
                FROM filiados f
                LEFT JOIN dojo_mensalidades m ON m.id_filiado = f.id_filiado AND LEFT(m.referencia, 4) = ?
                WHERE f.confirmacao = 'sim'
                GROUP BY COALESCE(NULLIF(TRIM(f.dojo), ''), 'Não informado')
                ORDER BY total_pago DESC, total_atletas DESC
            ");
            $ano_str = (string)$ano;
            $stmt->bind_param("s", $ano_str);
            $stmt->execute();
            $dados = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } catch (Exception $e) {
            error_log("Erro ao buscar resumo por dojo: " . $e->getMessage());
        }
        return $dados;
    }
}
?>
