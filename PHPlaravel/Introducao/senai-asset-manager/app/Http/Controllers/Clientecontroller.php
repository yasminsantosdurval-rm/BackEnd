<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // Lista todos os clientes.
    public function index(): View
    {
        return view("clientes.index", [
            "clientes" => Cliente::all(),
            "titulo" => "Parceiros e Clientes Industriais"
        ]);
    }

    // Exibe o formulário de cadastro.
    public function create(): View
    {
        return view("clientes.create", [
            "titulo" => "Novo Cadastro de Cliente"
        ]);
    }

    // Salva um novo cliente.
    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            "razao_social" => "required|min:3",
            "cnpj" => "required|unique:clientes,cnpj",
            "setor" => "required"
        ]);

        Cliente::create($dados + ["status" => "ATIVO"]);

        return redirect()->route("clientes.index")
            ->with("sucesso", "Cliente cadastrado com sucesso!");
    }

    // Exibe os detalhes de um cliente.
    public function show(int $id): View
    {
        $cliente = Cliente::findOrFail($id);

        return view("clientes.show", [
            "cliente" => $cliente,
            "titulo" => "Ficha Técnica: {$cliente->razao_social}"
        ]);
    }

    // Exibe o formulário de edição.
    public function edit(int $id): View
    {
        $cliente = Cliente::findOrFail($id);

        return view("clientes.edit", [
            "cliente" => $cliente,
            "titulo" => "Editar Cliente"
        ]);
    }

    // Atualiza os dados do cliente.
    public function update(Request $request, int $id): RedirectResponse
    {
        $dados = $request->validate([
            "razao_social" => "required|min:3",
            "setor" => "required"
        ]);

        Cliente::findOrFail($id)->update($dados);

        return redirect()->route("clientes.show", $id)
            ->with("sucesso", "Dados atualizados com sucesso!");
    }

    // Remove um cliente.
    public function destroy(int $id): RedirectResponse
    {
        Cliente::findOrFail($id)->delete();

        return redirect()->route("clientes.index")
            ->with("sucesso", "Cliente removido com sucesso!");
    }

    // Filtra clientes por setor.
    public function filtrarPorSetor(?string $setor = null): View
    {
        $consulta = Cliente::query();

        if ($setor !== null) {
            $consulta->where("setor", "like", $setor);
        }

        return view("clientes.index", [
            "clientes" => $consulta->get(),
            "titulo" => $setor ? "Setor: " . ucfirst($setor) : "Todos os Setores"
        ]);
    }

    // Lista os contratos de um cliente em determinado ano.
    public function contratosPorAno(int $cliente, int $ano): mixed
    {
        return response()->json([
            "cliente_id" => $cliente,
            "ano" => $ano,
            "mensagem" => "Consulta de contratos realizada."
        ]);
    }

    // Retorna informações da requisição.
    public function origemRequisicao(Request $request): mixed
    {
        return response()->json([
            "ip" => $request->ip(),
            "user_agent" => $request->userAgent()
        ]);
    }

   
// Alterna o status entre ATIVO e SUSPENSO.
public function alterarStatus(int $id): RedirectResponse
{
    $cliente = Cliente::findOrFail($id);
    $novoStatus = $cliente->status === "ATIVO" ? "SUSPENSO" : "ATIVO";

    $cliente->update(["status" => $novoStatus]);

    return redirect()->route("clientes.index")
        ->with("sucesso", "Status atualizado!");
}


    // Exibe o total de clientes ativos para auditoria.
    public function auditoriaClientes(): mixed
    {
        return response()->json([
            "total_ativos" => Cliente::where("status", "ATIVO")->count()
        ]);
    }
}