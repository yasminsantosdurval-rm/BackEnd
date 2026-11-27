<?php

declare(strict_types=1);

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

// Comando padrão do Laravel.
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Comando para exibir o status da plataforma SENAI.
Artisan::command('senai:status', function () {
    $this->info('Plataforma SENAI Asset Manager');

    $this->line('Ambiente: ' . config('app.env'));

    $totalAtivos = 37;

    $this->line('Ativos operacionais: ' . $totalAtivos);
})->purpose('Exibe o status da plataforma SENAI');