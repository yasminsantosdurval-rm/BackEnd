<?php

declare(strict_types=1);

namespace App\Core;

class AuthGuard
{
    public static function exigir(array $perfisPermitidos): void
    {
        if (empty($_SESSION['usuario'])) {
            header('Location: /login');
            exit;
        }

        $perfil = $_SESSION['usuario']['perfil'] ?? '';

        if (!in_array($perfil, $perfisPermitidos, true)) {
            http_response_code(403);
            exit('Acesso negado.');
        }
    }
}