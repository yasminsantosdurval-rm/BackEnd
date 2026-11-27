<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class FornecedorController extends Controller
{
    // Lista os fornecedores.
    public function index(): JsonResponse
    {
        return response()->json([
            "mensagem" => "Lista de fornecedores."
        ]);
    }

    // Exibe um fornecedor específico.
    public function show(int $id): JsonResponse
    {
        return response()->json([
            "fornecedor_id" => $id
        ]);
    }
}