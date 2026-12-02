@extends('layouts.app')

@section('titulo', 'Detalhes da Ordem')

@section('conteudo')

    <h2>Detalhes da Ordem de Serviço</h2>

    <div style="background: white; padding: 25px; margin-top: 20px; border-radius: 8px;">

        <p><strong>Código:</strong> {{ $ordem->codigo }}</p>

        <p><strong>Título:</strong> {{ $ordem->titulo }}</p>

        <p><strong>Equipamento:</strong> {{ $ordem->equipamento->nome }}</p>

        <p><strong>Tipo:</strong> {{ $ordem->tipo }}</p>

        <p><strong>Prioridade:</strong>
            <x-badge-prioridade :prioridade="$ordem->prioridade" />
        </p>

        <p><strong>Status:</strong>
            <x-badge-status :status="$ordem->status" />
        </p>

        <p><strong>Técnico:</strong> {{ $ordem->tecnico }}</p>

        <p><strong>Data de abertura:</strong> {{ $ordem->data_abertura }}</p>

        <p><strong>Prazo limite:</strong> {{ $ordem->prazo_limite }}</p>

    </div>

    <br>

    <a href="{{ route('ordens.edit', $ordem) }}">Editar</a>

    <a href="{{ route('ordens.index') }}">Voltar</a>

@endsection