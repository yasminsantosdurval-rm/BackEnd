<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\ConexaoBanco;
use App\Core\Logger;
use PDO;
use RuntimeException;
use Throwable;

class Movimentacao
{
    public function registrar(
        int $produtoId,
        int $usuarioId,
        string $tipo,
        int $quantidade,
        string $motivo
    ): void {
        $pdo = ConexaoBanco::conectar();

        try {
            $pdo->beginTransaction();

            $estoque = $this->buscarEstoque($pdo, $produtoId);
            $novoEstoque = $this->calcularEstoque(
                $estoque,
                $tipo,
                $quantidade
            );

            $this->atualizarEstoque($pdo, $produtoId, $novoEstoque);
            $this->salvarMovimentacao(
                $pdo,
                $produtoId,
                $usuarioId,
                $tipo,
                $quantidade,
                $motivo
            );

            $pdo->commit();

            Logger::registrar('INFO', 'Movimentacao realizada', [
                'produto_id' => $produtoId,
                'usuario_id' => $usuarioId
            ]);
        } catch (Throwable $erro) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            Logger::registrar('ERRO', 'Falha na movimentacao');
            throw $erro;
        }
    }

    private function buscarEstoque(PDO $pdo, int $produtoId): int
    {
        $sql = "SELECT estoque FROM produtos WHERE id = :id FOR UPDATE";

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $produtoId, PDO::PARAM_INT);
        $stmt->execute();

        $estoque = $stmt->fetchColumn();

        if ($estoque === false) {
            throw new RuntimeException('Produto nao encontrado.');
        }

        return (int) $estoque;
    }

    private function calcularEstoque(
        int $estoque,
        string $tipo,
        int $quantidade
    ): int {
        if ($quantidade <= 0) {
            throw new RuntimeException('Quantidade invalida.');
        }

        if (!in_array($tipo, ['entrada', 'saida'], true)) {
            throw new RuntimeException('Tipo invalido.');
        }

        $novoEstoque = $tipo === 'entrada'
            ? $estoque + $quantidade
            : $estoque - $quantidade;

        if ($novoEstoque < 0) {
            throw new RuntimeException('Estoque insuficiente.');
        }

        return $novoEstoque;
    }

    private function atualizarEstoque(
        PDO $pdo,
        int $produtoId,
        int $estoque
    ): void {
        $sql = "UPDATE produtos SET estoque = :estoque WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':estoque' => $estoque,
            ':id' => $produtoId
        ]);
    }

    private function salvarMovimentacao(
        PDO $pdo,
        int $produtoId,
        int $usuarioId,
        string $tipo,
        int $quantidade,
        string $motivo
    ): void {
        $sql = "INSERT INTO movimentacoes
                (produto_id, usuario_id, tipo, quantidade, motivo, criado_em)
                VALUES
                (:produto, :usuario, :tipo, :quantidade, :motivo, NOW())";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':produto' => $produtoId,
            ':usuario' => $usuarioId,
            ':tipo' => strtoupper($tipo),
            ':quantidade' => $quantidade,
            ':motivo' => $motivo
        ]);
    }
}