<?php

declare(strict_types=1);

use App\Http\Controllers\AtivoController;
use App\Http\Controllers\ClienteController;
use Illuminate\Support\Facades\Route;

// Rotas do painel de ativos.
Route::get("/", [AtivoController::class, "index"])
    ->name("ativos.index");

Route::get("/status", [AtivoController::class, "status"])
    ->name("ativos.status");

Route::get("/setores", [AtivoController::class, "setores"])
    ->name("ativos.setores");

Route::get("/ativos/{codigo}", [AtivoController::class, "detalhar"])
    ->name("ativos.detalhar");

// Verifica a saúde da aplicação.
Route::get("/healthz", function () {
    return response()->json([
        "status" => "UP",
        "uptime_segundos" => defined("LARAVEL_START")
            ? round(microtime(true) - LARAVEL_START, 2)
            : 0,
        "memoria_mb" => round(memory_get_usage(true) / 1024 / 1024, 2)
    ]);
})->name("healthz");

// Exercício 1: contratos por cliente e ano.
Route::get(
    "/clientes/{cliente}/contratos/{ano}",
    [ClienteController::class, "contratosPorAno"]
)
    ->whereNumber("cliente")
    ->where("ano", "[0-9]{4}")
    ->name("clientes.contratos");

// Exercício 3: origem da requisição.
Route::get(
    "/clientes/origem",
    [ClienteController::class, "origemRequisicao"]
)->name("clientes.origem");

// Filtro de clientes por setor.
Route::get(
    "/clientes/setor/{setor?}",
    [ClienteController::class, "filtrarPorSetor"]
)
    ->whereAlphaNumeric("setor")
    ->name("clientes.setor");

// Exercício 5: alteração de status.
Route::patch(
    "/clientes/{id}/status",
    [ClienteController::class, "alterarStatus"]
)
    ->whereNumber("id")
    ->name("clientes.status");

// Exercício 4: auditoria.
Route::prefix("admin")
    ->name("admin.")
    ->group(function () {
        Route::get(
            "/auditoria/clientes",
            [ClienteController::class, "auditoriaClientes"]
        )->name("auditoria.clientes");
    });

// CRUD de clientes.
Route::resource("clientes", ClienteController::class)
    ->whereNumber("cliente");

// Fornecedores: somente listagem e detalhes.
Route::resource("fornecedores", \App\Http\Controllers\FornecedorController::class)
    ->only(["index", "show"]);