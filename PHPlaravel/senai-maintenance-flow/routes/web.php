<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipamentoController;
use App\Http\Controllers\OrdemServicoController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('equipamentos', EquipamentoController::class)
    ->except(['show']);

Route::resource('ordens', OrdemServicoController::class)
    ->parameters(['ordens' => 'ordem']);