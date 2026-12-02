<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Equipamento;
use App\Models\OrdemServico;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalEquipamentos = Equipamento::count();

        $ordensAbertas = OrdemServico::where('status', 'Aberta')->count();

        $ordensAtrasadas = OrdemServico::whereDate('prazo_limite', '<', now())
            ->where('status', '!=', 'Concluída')
            ->count();

        $ultimasOrdens = OrdemServico::with('equipamento')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalEquipamentos',
            'ordensAbertas',
            'ordensAtrasadas',
            'ultimasOrdens'
        ));
    }
}