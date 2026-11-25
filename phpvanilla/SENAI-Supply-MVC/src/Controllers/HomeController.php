<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\ConexaoBanco;
use PDO;

class HomeController extends Controller
{
    public function index(): void
    {
        $pdo = ConexaoBanco::conectar();

        $sql = "SELECT COUNT(*) FROM produtos";
        $totalProdutos = (int) $pdo->query($sql)->fetchColumn();

        $sql = "SELECT COALESCE(SUM(estoque), 0) FROM produtos";
        $totalEstoque = (int) $pdo->query($sql)->fetchColumn();

        $this->render('home/index', [
            'totalProdutos' => $totalProdutos,
            'totalEstoque' => $totalEstoque
        ]);
    }
}