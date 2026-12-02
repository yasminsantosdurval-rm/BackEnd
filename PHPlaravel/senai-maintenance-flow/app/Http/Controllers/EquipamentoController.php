<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Equipamento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipamentoController extends Controller
{
    public function index(): View
    {
        $equipamentos = Equipamento::latest()->get();

        return view('equipamentos.index', compact('equipamentos'));
    }

    public function create(): View
    {
        return view('equipamentos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'tag' => 'required|unique:equipamentos,tag',
            'nome' => 'required',
            'setor' => 'required',
            'criticidade' => 'required',
            'status' => 'required',
        ]);

        Equipamento::create($dados);

        return redirect()->route('equipamentos.index')
            ->with('success', 'Equipamento cadastrado com sucesso!');
    }

    public function edit(Equipamento $equipamento): View
    {
        return view('equipamentos.edit', compact('equipamento'));
    }

    public function update(Request $request, Equipamento $equipamento): RedirectResponse
    {
        $dados = $request->validate([
            'tag' => 'required|unique:equipamentos,tag,' . $equipamento->id,
            'nome' => 'required',
            'setor' => 'required',
            'criticidade' => 'required',
            'status' => 'required',
        ]);

        $equipamento->update($dados);

        return redirect()->route('equipamentos.index')
            ->with('success', 'Equipamento atualizado com sucesso!');
    }

    public function destroy(Equipamento $equipamento): RedirectResponse
    {
        $equipamento->delete();

        return redirect()->route('equipamentos.index')
            ->with('success', 'Equipamento excluído com sucesso!');
    }
}