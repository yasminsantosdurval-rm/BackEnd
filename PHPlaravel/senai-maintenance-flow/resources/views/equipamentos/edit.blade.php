@extends('layouts.app')

@section('titulo', 'Editar Equipamento')

@section('conteudo')

    <h2>Editar Equipamento</h2>

    <form action="{{ route('equipamentos.update', $equipamento) }}" method="POST">

        @csrf
        @method('PUT')

        <p>TAG:</p>
        <input type="text" name="tag" value="{{ old('tag', $equipamento->tag) }}" required>

        <p>Nome:</p>
        <input type="text" name="nome" value="{{ old('nome', $equipamento->nome) }}" required>

        <p>Setor:</p>
        <input type="text" name="setor" value="{{ old('setor', $equipamento->setor) }}" required>

        <p>Criticidade:</p>
        <select name="criticidade" required>
            <option value="Baixa" {{ old('criticidade', $equipamento->criticidade) == 'Baixa' ? 'selected' : '' }}>Baixa</option>
            <option value="Média" {{ old('criticidade', $equipamento->criticidade) == 'Média' ? 'selected' : '' }}>Média</option>
            <option value="Alta" {{ old('criticidade', $equipamento->criticidade) == 'Alta' ? 'selected' : '' }}>Alta</option>
            <option value="Crítica" {{ old('criticidade', $equipamento->criticidade) == 'Crítica' ? 'selected' : '' }}>Crítica</option>
        </select>

        <p>Status:</p>
        <select name="status" required>
            <option value="Ativo"
                {{ old('status', $equipamento->status) == 'Ativo' ? 'selected' : '' }}>
                Ativo
            </option>

            <option value="Inativo"
                {{ old('status', $equipamento->status) == 'Inativo' ? 'selected' : '' }}>
                Inativo
            </option>
        </select>

        <br><br>

        <button type="submit">Atualizar Equipamento</button>

        <a href="{{ route('equipamentos.index') }}">Voltar</a>

    </form>

@endsection