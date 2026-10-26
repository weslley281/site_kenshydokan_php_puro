<?php
namespace App\Models;

use App\Core\Database;
use RuntimeException;

/**
 * Model de Usuários e Operadores do Sistema de Campeonatos
 */
class UsuarioModel
{
    public static function ensureDefaultAdmin(): bool
    {
        $conn = Database::getConnection();
        $lockName = 'campeonatos_default_admin';
        $lockResult = $conn->query("SELECT GET_LOCK('{$lockName}', 10)")->fetch_row();

        if ((int)($lockResult[0] ?? 0) !== 1) {
            throw new RuntimeException('Não foi possível obter o bloqueio para configurar o administrador inicial.');
        }

        try {
            $result = $conn->query("SELECT id_usuario FROM campeonato_usuarios WHERE papel = 'admin' LIMIT 1");
            if ($result->fetch_assoc()) {
                return false;
            }

            $email = trim((string)(getenv('ADMIN_EMAIL') ?: ''));
            $password = (string)(getenv('ADMIN_PASSWORD') ?: '');
            $name = trim((string)(getenv('ADMIN_NAME') ?: 'Administrador Kenshydokan'));

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new RuntimeException('ADMIN_EMAIL não está definido ou não contém um e-mail válido no .env.');
            }
            if (mb_strlen($password, 'UTF-8') < 12) {
                throw new RuntimeException('ADMIN_PASSWORD precisa estar definido e conter pelo menos 12 caracteres no .env.');
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            if ($passwordHash === false) {
                throw new RuntimeException('Não foi possível gerar o hash da senha do administrador inicial.');
            }

            $stmt = $conn->prepare(
                "INSERT INTO campeonato_usuarios (nome, email, senha_hash, papel, status)
                 VALUES (?, ?, ?, 'admin', 'ativo')"
            );
            $stmt->bind_param('sss', $name, $email, $passwordHash);
            $stmt->execute();
            $stmt->close();

            return true;
        } finally {
            $conn->query("SELECT RELEASE_LOCK('{$lockName}')");
        }
    }

    public static function findByEmail(string $email): ?array
    {
        $conn = Database::getConnection();
        $stmt = $conn->prepare("SELECT * FROM campeonato_usuarios WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();
        $stmt->close();
        return $user ?: null;
    }

    public static function findById(int $id): ?array
    {
        $conn = Database::getConnection();
        $stmt = $conn->prepare("SELECT id_usuario, nome, email, papel, status, ultimo_acesso, data_criacao FROM campeonato_usuarios WHERE id_usuario = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();
        $stmt->close();
        return $user ?: null;
    }

    public static function updateLastLogin(int $id): void
    {
        $conn = Database::getConnection();
        $stmt = $conn->prepare("UPDATE campeonato_usuarios SET ultimo_acesso = NOW() WHERE id_usuario = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    public static function all(): array
    {
        $conn = Database::getConnection();
        $res = $conn->query("SELECT id_usuario, nome, email, papel, status, ultimo_acesso, data_criacao FROM campeonato_usuarios ORDER BY nome ASC");
        return $res->fetch_all(MYSQLI_ASSOC);
    }
}
