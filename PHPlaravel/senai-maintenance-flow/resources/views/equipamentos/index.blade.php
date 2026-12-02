@extends('layouts.app')

@section('titulo', 'Equipamentos')

@section('conteudo')

    <h2>Equipamentos</h2>

    <a href="{{ route('equipamentos.create') }}"
       style="display: inline-block; margin: 20px 0; padding: 10px 15px; background: #b42318; color: white; text-decoration: none;">
        Novo Equipamento
    </a>

    <table style="width: 100%; background: white; border-collapse: collapse;">

        <thead>
            <tr style="background: #eee;">
                <th style="padding: 12px;">TAG</th>
                <th style="padding: 12px;">Nome</th>
                <th style="padding: 12px;">Setor</th>
                <th style="padding: 12px;">Criticidade</th>
                <th style="padding: 12px;">Status</th>
                <th style="padding: 12px;">Ações</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($equipamentos as $equipamento)
                <tr>
                    <td style="padding: 12px;">{{ $equipamento->tag }}</td>
                    <td style="padding: 12px;">{{ $equipamento->nome }}</td>
                    <td style="padding: 12px;">{{ $equipamento->setor }}</td>
                    <td style="padding: 12px;">{{ $equipamento->criticidade }}</td>
                    <td style="padding: 12px;">
                        <x-badge-status :status="$equipamento->status" />
                    </td>
                    <td style="padding: 12px;">

                        <a href="{{ route('equipamentos.edit', $equipamento) }}">
                            Editar
                        </a>

                        <form action="{{ route('equipamentos.destroy', $equipamento) }}"
                              method="POST"
                              style="display: inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    onclick="return confirm('Deseja excluir este equipamento?')">
                                Excluir
                            </button>
                        </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 15px; text-align: center;">
                        Nenhum equipamento cadastrado.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

@endsection