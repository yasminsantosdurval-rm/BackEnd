<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Logger;
use App\Models\Movimentacao;
use Throwable;

class MovimentacaoController extends Controller
{
    public function registrar(): void
    {
        try {
            $dados = $this->validarDados();

            $modelo = new Movimentacao();
            $modelo->registrar(
                $dados['produto_id'],
                (int) $_SESSION['usuario']['id'],
                $dados['tipo'],
                $dados['quantidade'],
                $dados['motivo']
            );

            $_SESSION['mensagem'] = 'Movimentacao realizada com sucesso.';
        } catch (Throwable $erro) {
            $_SESSION['erro'] = $erro->getMessage();

            Logger::registrar('ERRO', 'Erro no controlador de movimentacao');
        }

        header('Location: /produtos');
        exit;
    }

    private function validarDados(): array
    {
        $produto = filter_var(
            $_POST['produto_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $quantidade = filter_var(
            $_POST['quantidade'] ?? null,
            FILTER_VALIDATE_INT
        );

        $tipo = $_POST['tipo'] ?? '';
        $motivo = $_POST['motivo'] ?? '';

        if (
            !$produto || !$quantidade
            || !is_string($tipo)
            || !is_string($motivo)
        ) {
            throw new \RuntimeException('Dados invalidos.');
        }

        if (
            $produto <= 0 || $quantidade <= 0
            || !in_array($tipo, ['entrada', 'saida'], true)
            || trim($motivo) === ''
        ) {
            throw new \RuntimeException('Preencha os campos corretamente.');
        }

        return [
            'produto_id' => $produto,
            'quantidade' => $quantidade,
            'tipo' => $tipo,
            'motivo' => trim($motivo)
        ];
    }
}