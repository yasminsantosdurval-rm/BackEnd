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
            <option value="Preventiva" {{ old('tipo', $ordem->tipo) == 'Preventiva' ? 'selected' : '' }}>Preventiva</option>
            <option value="Corretiva" {{ old('tipo', $ordem->tipo) == 'Corretiva' ? 'selected' : '' }}>Corretiva</option>
        </select>

        <p>Prioridade:</p>
        <select name="prioridade" required>
            <option value="Baixa" {{ old('prioridade', $ordem->prioridade) == 'Baixa' ? 'selected' : '' }}>Baixa</option>
            <option value="Média" {{ old('prioridade', $ordem->prioridade) == 'Média' ? 'selected' : '' }}>Média</option>
            <option value="Alta" {{ old('prioridade', $ordem->prioridade) == 'Alta' ? 'selected' : '' }}>Alta</option>
            <option value="Crítica" {{ old('prioridade', $ordem->prioridade) == 'Crítica' ? 'selected' : '' }}>Crítica</option>
        </select>

        <p>Status:</p>
        <select name="status" required>
            <option value="Aberta" {{ old('status', $ordem->status) == 'Aberta' ? 'selected' : '' }}>Aberta</option>
            <option value="Em andamento" {{ old('status', $ordem->status) == 'Em andamento' ? 'selected' : '' }}>Em andamento</option>
            <option value="Concluída" {{ old('status', $ordem->status) == 'Concluída' ? 'selected' : '' }}>Concluída</option>
        </select>

        <p>Técnico responsável:</p>
        <input type="text" name="tecnico"
            value="{{ old('tecnico', $ordem->tecnico) }}" required>

        <p>Data de Abertura:</p>
        <input type="date" name="data_abertura"
            value="{{ old('data_abertura', $ordem->data_abertura) }}" required>

        <p>Prazo limite:</p>
        <input type="date" name="prazo_limite"
            value="{{ old('prazo_limite', $ordem->prazo_limite) }}" required>

        <br><br>

        <button type="submit">Salvar Alterações</button>

        <a href="{{ route('ordens.index') }}">Voltar</a>

    </form>

@endsection