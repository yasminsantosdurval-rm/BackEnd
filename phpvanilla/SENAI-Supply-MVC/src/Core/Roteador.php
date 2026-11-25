<?php

declare(strict_types=1);

namespace App\Core;

class Roteador
{
    private array $rotas = [];

    public function get(
        string $caminho,
        callable $acao,
        ?array $perfis = null
    ): void {
        $this->registrar('GET', $caminho, $acao, $perfis);
    }

    public function post(
        string $caminho,
        callable $acao,
        ?array $perfis = null
    ): void {
        $this->registrar('POST', $caminho, $acao, $perfis);
    }

    private function registrar(
        string $metodo,
        string $caminho,
        callable $acao,
        ?array $perfis
    ): void {
        $this->rotas[$metodo][$caminho] = [
            'acao' => $acao,
            'perfis' => $perfis
        ];
    }

    public function executar(): void
    {
        $metodo = $_SERVER['REQUEST_METHOD'];
        $caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $rota = $this->rotas[$metodo][$caminho] ?? null;

        if ($rota === null) {
            http_response_code(404);
            exit('Pagina nao encontrada.');
        }

        if ($rota['perfis'] !== null) {
            AuthGuard::exigir($rota['perfis']);
        }

        ($rota['acao'])();
    }
}