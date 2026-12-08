<?php
include_once __DIR__ . "/../db/conexao.php";

class DojoContasPagarModel
{
    private $conexao;

    public function __construct()
    {
        $c = new Conexao();
        $this->conexao = $c->conectar();
        $this->garantirEstrutura();
    }

    private function garantirEstrutura(): void
    {
        try {
            $this->conexao->query("
                CREATE TABLE IF NOT EXISTS dojo_contas_pagar (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    descricao VARCHAR(255) NOT NULL,
                    categoria VARCHAR(80) NOT NULL DEFAULT 'outros',
                    centro_custo VARCHAR(120) DEFAULT NULL,
                    valor DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                    data_vencimento DATE NOT NULL,
                    data_pagamento DATE DEFAULT NULL,
                    status ENUM('pendente','pago','atrasado') NOT NULL DEFAULT 'pendente',
                    recorrente TINYINT(1) NOT NULL DEFAULT 0,
                    comprovante VARCHAR(255) DEFAULT NULL,
                    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        } catch (Exception $e) {
            error_log("Erro ao garantir tabela dojo_contas_pagar: " . $e->getMessage());
        }
    }

    public function atualizarAtrasadas(): void
    {
        try {
            $hoje = date("Y-m-d");
            $stmt = $this->conexao->prepare("
                UPDATE dojo_contas_pagar
                SET status = 'atrasado'
                WHERE status = 'pendente' AND data_vencimento < ?
            ");
            $stmt->bind_param("s", $hoje);
            $stmt->execute();
            $stmt->close();
        } catch (Exception $e) {
            error_log("Erro ao atualizar contas atrasadas: " . $e->getMessage());
        }
    }

    public function criar($descricao, $categoria, $valor, $data_vencimento, $recorrente = 0, $centro_custo = null, $comprovante = null): bool
    {
        try {
            $status = ($data_vencimento < date("Y-m-d")) ? 'atrasado' : 'pendente';
            $stmt = $this->conexao->prepare("
                INSERT INTO dojo_contas_pagar (descricao, categoria, centro_custo, valor, data_vencimento, status, recorrente, comprovante)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("sssdssis", $descricao, $categoria, $centro_custo, $valor, $data_vencimento, $status, $recorrente, $comprovante);
            $res = $stmt->execute();
            $stmt->close();
            return $res;
        } catch (Exception $e) {
            error_log("Erro ao criar conta a pagar: " . $e->getMessage());
            return false;
        }
    }

    public function buscarPorId($id)
    {
        try {
            $stmt = $this->conexao->prepare("SELECT * FROM dojo_contas_pagar WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            return $res;
        } catch (Exception $e) {
            error_log("Erro ao buscar conta a pagar: " . $e->getMessage());
            return null;
        }
    }

    public function listarMes($referencia_mes): array
    {
        $dados = [];
        $data_inicio = $referencia_mes . '-01';
        $data_fim = date("Y-m-t", strtotime($data_inicio));
        try {
            $stmt = $this->conexao->prepare("
                SELECT * FROM dojo_contas_pagar
                WHERE data_vencimento BETWEEN ? AND ?
                ORDER BY FIELD(status, 'atrasado', 'pendente', 'pago'), data_vencimento ASC
            ");
            $stmt->bind_param("ss", $data_inicio, $data_fim);
            $stmt->execute();
            $dados = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } catch (Exception $e) {
            error_log("Erro ao listar contas a pagar: " . $e->getMessage());
        }
        return $dados;
    }

    public function listarVencendoProximosDias($dias = 7): array
    {
        $dados = [];
        $limite = date("Y-m-d", strtotime("+{$dias} days"));
        try {
            $stmt = $this->conexao->prepare("
                SELECT * FROM dojo_contas_pagar
                WHERE status IN ('pendente', 'atrasado') AND data_vencimento <= ?
                ORDER BY data_vencimento ASC
                LIMIT 10
            ");
            $stmt->bind_param("s", $limite);
            $stmt->execute();
            $dados = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } catch (Exception $e) {
            error_log("Erro ao listar contas próximas do vencimento: " . $e->getMessage());
        }
        return $dados;
    }

    public function buscarTotalPendenteMes($referencia_mes): float
    {
        $data_inicio = $referencia_mes . '-01';
        $data_fim = date("Y-m-t", strtotime($data_inicio));
        try {
            $stmt = $this->conexao->prepare("
                SELECT COALESCE(SUM(valor), 0) AS total
                FROM dojo_contas_pagar
                WHERE status IN ('pendente', 'atrasado') AND data_vencimento BETWEEN ? AND ?
            ");
            $stmt->bind_param("ss", $data_inicio, $data_fim);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            return floatval($row['total'] ?? 0);
        } catch (Exception $e) {
            error_log("Erro ao calcular total pendente de contas a pagar: " . $e->getMessage());
            return 0.0;
        }
    }

    public function marcarComoPago($id, $data_pagamento = null, $comprovante = null): bool
    {
        if (empty($data_pagamento)) {
            $data_pagamento = date("Y-m-d");
        }
        try {
            if (!empty($comprovante)) {
                $stmt = $this->conexao->prepare("
                    UPDATE dojo_contas_pagar
                    SET status = 'pago', data_pagamento = ?, comprovante = ?
                    WHERE id = ?
                ");
                $stmt->bind_param("ssi", $data_pagamento, $comprovante, $id);
            } else {
                $stmt = $this->conexao->prepare("
                    UPDATE dojo_contas_pagar
                    SET status = 'pago', data_pagamento = ?
                    WHERE id = ?
                ");
                $stmt->bind_param("si", $data_pagamento, $id);
            }
            $res = $stmt->execute();
            $stmt->close();
            return $res;
        } catch (Exception $e) {
            error_log("Erro ao marcar conta como paga: " . $e->getMessage());
            return false;
        }
    }

    public function gerarRecorrentesParaMes($referencia_mes): array
    {
        $stats = ['criadas' => 0, 'puladas' => 0];
        $mes_anterior = date("Y-m", strtotime($referencia_mes . "-01 -1 month"));
        $contas_ant = $this->listarMes($mes_anterior);

        foreach ($contas_ant as $c) {
            if ((int)$c['recorrente'] !== 1) {
                continue;
            }
            $dia = date("d", strtotime($c['data_vencimento']));
            $ultimo_dia = date("t", strtotime($referencia_mes . "-01"));
            $dia_validado = min((int)$dia, (int)$ultimo_dia);
            $novo_venc = $referencia_mes . "-" . str_pad((string)$dia_validado, 2, "0", STR_PAD_LEFT);

            // Evita duplicar
            $stmt = $this->conexao->prepare("
                SELECT id FROM dojo_contas_pagar
                WHERE descricao = ? AND data_vencimento = ? LIMIT 1
            ");
            $stmt->bind_param("ss", $c['descricao'], $novo_venc);
            $stmt->execute();
            $existe = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($existe) {
                $stats['puladas']++;
            } else {
                if ($this->criar($c['descricao'], $c['categoria'], $c['valor'], $novo_venc, 1, $c['centro_custo'])) {
                    $stats['criadas']++;
                }
            }
        }
        return $stats;
    }

    public function excluir($id): bool
    {
        try {
            $stmt = $this->conexao->prepare("DELETE FROM dojo_contas_pagar WHERE id = ?");
            $stmt->bind_param("i", $id);
            $res = $stmt->execute();
            $stmt->close();
            return $res;
        } catch (Exception $e) {
            error_log("Erro ao excluir conta a pagar: " . $e->getMessage());
            return false;
        }
    }
}
?>
