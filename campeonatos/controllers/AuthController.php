<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Models\UsuarioModel;
use App\Models\AuditoriaModel;
use Exception;

/**
 * Controlador de Autenticação e Sessão
 */
class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect('/dashboard');
        }

        $databaseError = null;
        $databaseConnected = false;
        $adminCreated = false;
        $adminAlreadyExists = false;
        $adminSetupError = null;
        try {
            Database::getConnection();
            $databaseConnected = true;
        } catch (Exception $exception) {
            $databaseError = $this->databaseErrorMessage($exception);
        }

        if ($databaseConnected) {
            try {
                $adminCreated = UsuarioModel::ensureDefaultAdmin();
                $adminAlreadyExists = !$adminCreated;
            } catch (Exception $exception) {
                $adminSetupError = $this->adminSetupErrorMessage($exception);
            }
        }

        $this->render('auth/login', [
            'title' => 'Acesso ao Sistema | Kenshydokan',
            'databaseConnected' => $databaseConnected,
            'databaseError' => $databaseError,
            'adminCreated' => $adminCreated,
            'adminAlreadyExists' => $adminAlreadyExists,
            'adminSetupError' => $adminSetupError,
        ], null);
    }

    public function login(): void
    {
        $this->validateCsrf();

        $email = trim($this->post('email', ''));
        $senha = $this->post('senha', '');

        if (empty($email) || empty($senha)) {
            Session::flash('error', 'Preencha o e-mail e a senha.');
            $this->redirect('/login');
        }

        try {
            $user = UsuarioModel::findByEmail($email);
        } catch (Exception $exception) {
            Session::flash('error', $this->databaseErrorMessage($exception));
            $this->redirect('/login');
        }

        if (!$user || !password_verify($senha, $user['senha_hash'])) {
            Session::flash('error', 'Credenciais inválidas. Verifique os dados informados.');
            $this->redirect('/login');
        }

        if ($user['status'] !== 'ativo') {
            Session::flash('error', 'Usuário inativo. Entre em contato com a administração.');
            $this->redirect('/login');
        }

        // Sucesso: Regenera ID da sessão para prevenir Session Fixation
        Session::regenerate();
        Session::set('user_id', (int)$user['id_usuario']);
        Session::set('user_role', $user['papel']);
        Session::set('user', [
            'id' => $user['id_usuario'],
            'nome' => $user['nome'],
            'email' => $user['email'],
            'papel' => $user['papel']
        ]);

        UsuarioModel::updateLastLogin((int)$user['id_usuario']);
        AuditoriaModel::log('LOGIN_SUCESSO', 'campeonato_usuarios', (int)$user['id_usuario'], null, ['email' => $email]);

        Session::flash('success', "Bem-vindo de volta, {$user['nome']}!");
        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        if (Session::isLoggedIn()) {
            AuditoriaModel::log('LOGOUT', 'campeonato_usuarios', (int)Session::userId());
        }
        Session::destroy();
        $this->redirect('/login');
    }

    private function databaseErrorMessage(Exception $exception): string
    {
        $config = require dirname(__DIR__) . '/config/app.php';
        if (!empty($config['debug'])) {
            return 'Erro ao acessar o banco de campeonatos: ' . $exception->getMessage();
        }

        return 'Não foi possível acessar o banco de dados. Para ver o erro técnico durante o diagnóstico local, defina APP_DEBUG=true no .env; mantenha essa opção desativada em produção.';
    }

    private function adminSetupErrorMessage(Exception $exception): string
    {
        $config = require dirname(__DIR__) . '/config/app.php';
        if (!empty($config['debug'])) {
            return 'Erro ao preparar o administrador inicial: ' . $exception->getMessage();
        }

        return 'Não foi possível preparar o administrador inicial. Confira ADMIN_EMAIL e ADMIN_PASSWORD no .env e confirme que as tabelas do banco foram criadas. Ative APP_DEBUG=true temporariamente para ver o erro técnico.';
    }
}
