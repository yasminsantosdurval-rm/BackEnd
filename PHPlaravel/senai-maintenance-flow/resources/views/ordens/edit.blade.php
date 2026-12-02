@extends('layouts.app')

@section('titulo', 'Editar Ordem de Serviço')

@section('conteudo')

    <h2>Editar Ordem de Serviço</h2>

    <form action="{{ route('ordens.update', $ordem) }}" method="POST">

        @csrf
        @method('PUT')

        <p>Título:</p>
        <input type="text" name="titulo"
            value="{{ old('titulo', $ordem->titulo) }}" required>

        <p>Equipamento:</p>
        <select name="equipamento_id" required>
            @foreach ($equipamentos as $equipamento)
                <option value="{{ $equipamento->id }}"
                    {{ old('equipamento_id', $ordem->equipamento_id) == $equipamento->id ? 'selected' : '' }}>
                    {{ $equipamento->nome }}
                </option>
            @endforeach
        </select>

        <p>Tipo:</p>
        <select name="tipo" required>
            <option value="Preventiva">Preventiva</option>
            <option value="Corretiva">Corretiva</option>
        </select>

        <p>Prioridade:</p>
        <select name="prioridade" required>
            <option value="Baixa">Baixa</option>
            <option value="Média">Média</option>
            <option value="Alta">Alta</option>
            <option value="Crítica">Crítica</option>
        </select>

        <p>Status:</p>
        <select name="status" required>
            <option value="Aberta">Aberta</option>
            <option value="Em andamento">Em andamento</option>
            <option value="Concluída">Concluída</option>
        </select>

        <p>Técnico responsável:</p>
        <input type="text" name="tecnico"
            value="{{ old('tecnico', $ordem->tecnico) }}" required>

        <p>Data de Abertura:</p>
        <input type="date" name="data_abertura"
            value="{{ old('data_abertura', \Carbon\Carbon::parse($ordem->data_abertura)->format('Y-m-d')) }}"
            required>

        <p>Prazo limite:</p>
        <input type="date" name="prazo_limite"
            value="{{ old('prazo_limite', \Carbon\Carbon::parse($ordem->prazo_limite)->format('Y-m-d')) }}"
            required>

        <br><br>

        <button type="submit">Atualizar Ordem</button>

        <a href="{{ route('ordens.index') }}">Voltar</a>

    </form>

@endsection