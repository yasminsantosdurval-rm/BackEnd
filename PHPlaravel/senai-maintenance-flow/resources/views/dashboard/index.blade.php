@extends('layouts.app')

@section('titulo', 'Dashboard')

@section('conteudo')

    <h2>Dashboard</h2>
    <p>Visão geral da manutenção industrial.</p>

    <div style="display: flex; gap: 20px; margin-top: 25px; flex-wrap: wrap;">

        <x-card-kpi
            titulo="Total de Equipamentos"
            :valor="$totalEquipamentos"
        />

        <x-card-kpi
            titulo="Ordens Abertas"
            :valor="$ordensAbertas"
        />

        <x-card-kpi
            titulo="Ordens Atrasadas"
            :valor="$ordensAtrasadas"
        />

    </div>

    <h3 style="margin-top: 35px;">Últimas Ordens de Serviço</h3>

    <table style="width: 100%; background: white; margin-top: 15px; border-collapse: collapse;">

        <thead>
            <tr style="background: #eee;">
                <th style="padding: 12px;">Código</th>
                <th style="padding: 12px;">Título</th>
                <th style="padding: 12px;">Prioridade</th>
                <th style="padding: 12px;">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($ultimasOrdens as $ordem)
                <tr>
                    <td style="padding: 12px;">{{ $ordem->codigo }}</td>
                    <td style="padding: 12px;">{{ $ordem->titulo }}</td>
                    <td style="padding: 12px;">
                        <x-badge-prioridade :prioridade="$ordem->prioridade" />
                    </td>
                    <td style="padding: 12px;">
                        <x-badge-status :status="$ordem->status" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="padding: 15px; text-align: center;">
                        Nenhuma ordem de serviço cadastrada.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

@endsection