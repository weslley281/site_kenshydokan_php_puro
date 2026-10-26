<?php
namespace App\Core;

use mysqli;
use RuntimeException;

class SchemaManager
{
    public static function ensure(mysqli $connection, string $migrationFile): void
    {
        $lockName = 'campeonatos_schema_bootstrap';
        $lockResult = $connection->query("SELECT GET_LOCK('{$lockName}', 10)")->fetch_row();
        if ((int)($lockResult[0] ?? 0) !== 1) {
            throw new RuntimeException('Não foi possível obter o bloqueio para preparar as tabelas do subdomínio.');
        }

        try {
            $sql = file_get_contents($migrationFile);
            if ($sql === false) {
                throw new RuntimeException("Não foi possível ler o esquema do banco: {$migrationFile}");
            }

            $sql = preg_replace(
                '/CREATE\s+DATABASE\s+IF\s+NOT\s+EXISTS\s+`?campeonatos`?.*?;/is',
                '',
                $sql,
                1,
                $databaseStatementsRemoved
            );
            $sql = preg_replace('/^\s*USE\s+`?campeonatos`?\s*;\s*/im', '', $sql, 1, $useStatementsRemoved);

            if ($sql === null || $databaseStatementsRemoved !== 1 || $useStatementsRemoved !== 1) {
                throw new RuntimeException('O arquivo de esquema do banco não possui o formato esperado.');
            }

            $connection->multi_query($sql);
            do {
                $result = $connection->store_result();
                if ($result !== false) {
                    $result->free();
                }
            } while ($connection->more_results() && $connection->next_result());

            self::ensureColumn(
                $connection,
                'campeonato_categorias',
                'status',
                "ENUM('ativa', 'inativa', 'cancelada') NOT NULL DEFAULT 'ativa'"
            );
            self::ensureColumn($connection, 'campeonato_lutas', 'ordem_fila', 'INT(5) DEFAULT NULL');
        } finally {
            $connection->query("SELECT RELEASE_LOCK('{$lockName}')");
        }
    }

    private static function ensureColumn(mysqli $connection, string $table, string $column, string $definition): void
    {
        $stmt = $connection->prepare(
            'SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?'
        );
        $stmt->bind_param('ss', $table, $column);
        $stmt->execute();
        $stmt->bind_result($columnCount);
        $stmt->fetch();
        $stmt->close();

        if ((int)$columnCount > 0) {
            return;
        }

        $connection->query("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}");
    }
}
