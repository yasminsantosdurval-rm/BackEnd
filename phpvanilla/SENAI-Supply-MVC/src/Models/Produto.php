<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\ConexaoBanco;
use PDO;

class Produto
{
    public function listarTodos(): array
    {
        $pdo = ConexaoBanco::conectar();

        $sql = "SELECT * FROM produtos ORDER BY nome";
        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId(int $id): array|false
    {
        $pdo = ConexaoBanco::conectar();

        $sql = "SELECT * FROM produtos WHERE id = :id";
        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cadastrar(
        string $nome,
        int $estoque
    ): void {
        $pdo = ConexaoBanco::conectar();

        $sql = "INSERT INTO produtos (nome, estoque)
                VALUES (:nome, :estoque)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':nome' => $nome,
            ':estoque' => $estoque
        ]);
    }
}