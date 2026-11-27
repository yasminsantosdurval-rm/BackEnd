<?php

declare(strict_types=1);

use App\Http\Controllers\AtivoController;
use App\Http\Controllers\ClienteController;
use Illuminate\Support\Facades\Route;

// Rota principal do painel de ativos.
Route::get("/", [AtivoController::class, "index"])
    ->name("ativos.index");

// Rota para consultar o status do servidor.
Route::get("/status", [AtivoController::class, "status"])
    ->name("ativos.status");

// Rota para consultar os setores da fábrica.
Route::get("/setores", [AtivoController::class, "setores"])
    ->name("ativos.setores");

// Rota para consultar um ativo pelo código.
Route::get("/ativos/{codigo}", [AtivoController::class, "detalhar"])
    ->name("ativos.detalhar");

// Rota para verificar a saúde da aplicação.
Route::get("/healthz", function () {
    return response()->json([
        "status" => "UP",
        "uptime_segundos" => defined("LARAVEL_START")
            ? round(microtime(true) - LARAVEL_START, 2)
            : 0,
        "memoria_mb" => round(
            memory_get_usage(true) / 1024 / 1024,
            2
        )
    ]);
})->name("healthz");

// Rota para buscar clientes por setor.
Route::get("/clientes/setor/{setor?}", [ClienteController::class, "filtrarPorSetor"])
    ->name("clientes.setor")
    ->whereAlphaNumeric("setor");

// Rotas RESTful de clientes.
Route::resource("clientes", ClienteController::class)
    ->whereNumber("clientes");