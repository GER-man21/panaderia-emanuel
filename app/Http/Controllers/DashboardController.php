<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Venta;
use Carbon\CarbonPeriod;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $today = now()->toDateString();
        $from = now()->subDays(6)->toDateString();
        $dailyTotals = Venta::query()
            ->whereDate('fecha_venta', '>=', $from)
            ->whereDate('fecha_venta', '<=', $today)
            ->selectRaw('DATE(fecha_venta) AS fecha, SUM(total) AS total')
            ->groupByRaw('DATE(fecha_venta)')
            ->pluck('total', 'fecha');

        $salesByDay = collect(CarbonPeriod::create($from, $today))
            ->map(function ($date) use ($dailyTotals) {
                $key = $date->format('Y-m-d');

                return [
                    'date' => $date,
                    'total' => (float) ($dailyTotals[$key] ?? 0),
                ];
            });

        return view('dashboard', [
            'ventasHoy' => (float) Venta::whereDate('fecha_venta', $today)->sum('total'),
            'pedidosPendientes' => Pedido::where('estado', 'Pendiente')->count(),
            'clientesRegistrados' => Cliente::count(),
            'productosRegistrados' => Producto::count(),
            'ventasPorDia' => $salesByDay,
            'maxVentaDiaria' => max(1, (float) $salesByDay->max('total')),
        ]);
    }
}
