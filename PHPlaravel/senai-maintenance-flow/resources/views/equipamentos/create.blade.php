@extends('layouts.app')

@section('titulo', 'Novo Equipamento')

@section('conteudo')

    <h2>Novo Equipamento</h2>

    <form action="{{ route('equipamentos.store') }}" method="POST">

        @csrf

        <p>TAG:</p>
        <input type="text" name="tag" value="{{ old('tag') }}" required>

        <p>Nome:</p>
        <input type="text" name="nome" value="{{ old('nome') }}" required>

        <p>Setor:</p>
        <input type="text" name="setor" value="{{ old('setor') }}" required>

        <p>Criticidade:</p>
        <select name="criticidade" required>
            <option value="">Selecione</option>
            <option value="Baixa">Baixa</option>
            <option value="Média">Média</option>
            <option value="Alta">Alta</option>
            <option value="Crítica">Crítica</option>
        </select>

        <p>Status:</p>
        <select name="status" required>
            <option value="">Selecione</option>
            <option value="Ativo">Ativo</option>
            <option value="Inativo">Inativo</option>
        </select>

        <br><br>

        <button type="submit">Salvar Equipamento</button>

        <a href="{{ route('equipamentos.index') }}">Voltar</a>

    </form>

@endsection