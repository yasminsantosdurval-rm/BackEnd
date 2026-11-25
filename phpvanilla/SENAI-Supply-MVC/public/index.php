<?php

declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Roteador;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\ProdutoController;
use App\Controllers\MovimentacaoController;

require dirname(__DIR__) . '/vendor/autoload.php';

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && !Csrf::validar()
) {
    http_response_code(403);
    exit('Token de seguranca invalido.');
}

$rotas = new Roteador();

$auth = new AuthController();
$home = new HomeController();
$produto = new ProdutoController();
$movimentacao = new MovimentacaoController();

$rotas->get('/login', [$auth, 'login']);
$rotas->post('/login', [$auth, 'autenticar']);

$rotas->post('/sair', [$auth, 'sair'], [
    'gestor',
    'almoxarife',
    'admin'
]);

$rotas->get('/', [$home, 'index'], [
    'gestor',
    'almoxarife',
    'admin'
]);

$rotas->get('/produtos', [$produto, 'index'], [
    'gestor',
    'almoxarife',
    'admin'
]);

$rotas->post('/movimentacoes', [$movimentacao, 'registrar'], [
    'almoxarife',
    'admin'
]);

$rotas->executar();