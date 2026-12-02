@extends('layouts.app')

@section('titulo', 'Ordens de Serviço')

@section('conteudo')

    <h2>Ordens de Serviço</h2>

    <a href="{{ route('ordens.create') }}"
       style="display: inline-block; margin: 20px 0; padding: 10px 15px; background: #b42318; color: white; text-decoration: none;">
        Nova Ordem de Serviço
    </a>

    @include('partials._barra_filtro')

    <table style="width: 100%; background: white; border-collapse: collapse;">

        <thead>
            <tr style="background: #eee;">
                <th style="padding: 12px;">Código</th>
                <th style="padding: 12px;">Título</th>
                <th style="padding: 12px;">Equipamento</th>
                <th style="padding: 12px;">Prioridade</th>
                <th style="padding: 12px;">Status</th>
                <th style="padding: 12px;">Ações</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($ordens as $ordem)
                <tr>
                    <td style="padding: 12px;">{{ $ordem->codigo }}</td>
                    <td style="padding: 12px;">{{ $ordem->titulo }}</td>
                    <td style="padding: 12px;">{{ $ordem->equipamento->nome }}</td>

                    <td style="padding: 12px;">
                        <x-badge-prioridade :prioridade="$ordem->prioridade" />
                    </td>

                    <td style="padding: 12px;">
                        <x-badge-status :status="$ordem->status" />
                    </td>

                    <td style="padding: 12px;">
                        <a href="{{ route('ordens.show', $ordem) }}">Ver</a>
                        |
                        <a href="{{ route('ordens.edit', $ordem) }}">Editar</a>
                        |

                        <form action="{{ route('ordens.destroy', $ordem) }}"
                              method="POST"
                              style="display: inline;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                onclick="return confirm('Tem certeza que deseja excluir esta ordem?')">
                                Excluir
                            </button>

                        </form>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6" style="padding: 15px; text-align: center;">
                        Nenhuma ordem de serviço cadastrada.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

@endsection