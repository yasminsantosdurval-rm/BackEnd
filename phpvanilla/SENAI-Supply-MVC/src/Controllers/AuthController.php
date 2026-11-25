<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Logger;
use App\Models\Usuario;

class AuthController extends Controller
{
    public function login(): void
    {
        $this->render('auth/login');
    }

    public function autenticar(): void
    {
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $senha = $_POST['senha'] ?? '';

        $modelo = new Usuario();
        $usuario = $email ? $modelo->buscarPorEmail($email) : false;

        if (
            !$usuario
            || !is_string($senha)
            || !password_verify($senha, $usuario['senha_hash'])
        ) {
            $this->falhaLogin($email);
        }

        session_regenerate_id(true);

        $_SESSION['usuario'] = [
            'id' => $usuario['id'],
            'nome' => $usuario['nome'],
            'email' => $usuario['email'],
            'perfil' => $usuario['perfil']
        ];

        Logger::registrar('INFO', 'Login realizado', [
            'usuario_id' => $usuario['id']
        ]);

        header('Location: /');
        exit;
    }

    private function falhaLogin(string|false|null $email): void
    {
        Logger::registrar('AVISO', 'Falha no login', [
            'email' => $email
        ]);

        $_SESSION['erro'] = 'E-mail ou senha invalidos.';
        header('Location: /login');
        exit;
    }

    public function sair(): void
    {
        $_SESSION = [];
        session_destroy();

        header('Location: /login');
        exit;
    }
}