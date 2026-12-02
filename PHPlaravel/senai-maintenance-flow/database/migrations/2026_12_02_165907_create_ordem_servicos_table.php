<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordens_servico', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('titulo');
            $table->foreignId('equipamento_id')
                ->constrained('equipamentos')
                ->restrictOnDelete();
            $table->string('tipo');
            $table->string('prioridade');
            $table->string('status')->default('Aberta');
            $table->string('tecnico');
            $table->date('data_abertura');
            $table->date('prazo_limite');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordens_servico');
    }
};