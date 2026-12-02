<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Equipamento;
use App\Models\OrdemServico;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrdemServicoController extends Controller
{
    public function index(): View
    {
        $consulta = OrdemServico::with('equipamento');

        if (request('busca')) {
            $consulta->where(function ($query) {
                $query->where('codigo', 'like', '%' . request('busca') . '%')
                    ->orWhere('titulo', 'like', '%' . request('busca') . '%');
            });
        }

        if (request('status')) {
            $consulta->where('status', request('status'));
        }

        $ordens = $consulta->latest()->get();

        return view('ordens.index', compact('ordens'));
    }

    public function create(): View
    {
        $equipamentos = Equipamento::all();

        return view('ordens.create', compact('equipamentos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'titulo' => 'required',
            'equipamento_id' => 'required|exists:equipamentos,id',
            'tipo' => 'required',
            'prioridade' => 'required',
            'tecnico' => 'required',
            'data_abertura' => 'required|date',
            'prazo_limite' => 'required|date|after_or_equal:data_abertura',
        ]);

        $dados['codigo'] = 'OS-' . time();
        $dados['status'] = 'Aberta';

        $ordem = OrdemServico::create($dados);

        return redirect()->route('ordens.show', $ordem)
            ->with('success', 'Ordem cadastrada com sucesso!');
    }

    public function show(OrdemServico $ordem): View
    {
        $ordem->load('equipamento');

        return view('ordens.show', compact('ordem'));
    }

    public function edit(OrdemServico $ordem): View
    {
        $equipamentos = Equipamento::all();

        return view('ordens.edit', compact('ordem', 'equipamentos'));
    }

    public function update(Request $request, OrdemServico $ordem): RedirectResponse
    {
        $dados = $request->validate([
            'titulo' => 'required',
            'equipamento_id' => 'required|exists:equipamentos,id',
            'tipo' => 'required',
            'prioridade' => 'required',
            'status' => 'required',
            'tecnico' => 'required',
            'data_abertura' => 'required|date',
            'prazo_limite' => 'required|date|after_or_equal:data_abertura',
        ]);

        $ordem->update($dados);

        return redirect()->route('ordens.index')
            ->with('success', 'Ordem atualizada com sucesso!');
    }

    public function destroy(OrdemServico $ordem): RedirectResponse
    {
        $ordem->delete();

        return redirect()->route('ordens.index')
            ->with('success', 'Ordem excluída com sucesso!');
    }
}