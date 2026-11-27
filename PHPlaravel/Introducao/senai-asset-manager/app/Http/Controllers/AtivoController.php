<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class AtivoController extends Controller
{
    /**
     * Retorna a view com as métricas dos ativos.
     */
    public function index(): View
    {
        $metricas = [
            "totalAtivos" => 42,
            "emOperacao" => 37,
            "emManutencao" => 4,
            "parados" => 1,
            "taxaEficiencia" => 88.5
        ];

        return view("ativos.index", [
            "metricas" => $metricas,
            "titulo" => "Painel Geral de Ativos Industriais"
        ]);
    }

    /**
     * Retorna o status do servidor em JSON.
     */
    public function status(): JsonResponse
    {
        return response()->json([
            "plataforma" => config("app.name"),
            "ambiente" => config("app.env"),
            "version_php" => PHP_VERSION,
            "status" => "ONLINE",
            "timestamp" => now()->toIso8601String()
        ]);
    }

    /**
     * Retorna os setores da fábrica em JSON.
     */
    public function setores(): JsonResponse
    {
        $setores = [
            [
                "nome" => "Usinagem",
                "quantidade_maquinas" => 15,
                "eficiencia_media" => 92.5
            ],
            [
                "nome" => "Estamparia",
                "quantidade_maquinas" => 12,
                "eficiencia_media" => 87.0
            ],
            [
                "nome" => "Montagem Robótica",
                "quantidade_maquinas" => 7,
                "eficiencia_media" => 94.2
            ]
        ];

        return response()->json(["setores" => $setores]);
    }

    /**
     * Retorna os detalhes técnicos de um ativo.
     */
    public function detalhar(string $codigo): JsonResponse
    {
        if (!preg_match('/^PAT-\d{3}$/', $codigo)) {
            return response()->json([
                "erro" => "Código de patrimônio inválido."
            ], 400);
        }

        $ativos = [
            "PAT-001" => [
                "codigo" => "PAT-001",
                "nome" => "Torno Industrial",
                "tensao" => "220V",
                "horas_uso" => 1200
            ],
            "PAT-002" => [
                "codigo" => "PAT-002",
                "nome" => "Prensa Hidráulica",
                "tensao" => "380V",
                "horas_uso" => 950
            ]
        ];

        if (!isset($ativos[$codigo])) {
            return response()->json([
                "erro" => "Ativo não encontrado."
            ], 404);
        }

        return response()->json($ativos[$codigo]);
    }
}