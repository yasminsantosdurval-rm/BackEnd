<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function render(string $view, array $dados = []): void
    {
        extract($dados);

        $caminho = dirname(__DIR__) . '/Views/' . $view . '.php';

        require $caminho;
    }
}