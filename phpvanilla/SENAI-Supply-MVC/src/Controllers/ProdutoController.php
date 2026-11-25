<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\AuthGuard;
use App\Models\Produto;

class ProdutoController extends Controller
{
    public function index(): void
    {
        AuthGuard::exigir([
            'admin',
            'gestor',
            'almoxarife'
        ]);

        $modelo = new Produto();
        $produtos = $modelo->listarTodos();

        $this->render('produtos/index', [
            'produtos' => $produtos
        ]);
    }
}