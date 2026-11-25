<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\ConexaoBanco;
use PDO;

class Usuario
{
    public function buscarPorEmail(string $email): array|false
    {
        $pdo = ConexaoBanco::conectar();

        $sql = "SELECT * FROM usuarios WHERE email = :email";

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function verificarSenha(
        array $usuario,
        string $senha
    ): bool {
        return isset($usuario['senha'])
            && password_verify($senha, $usuario['senha']);
    }
}