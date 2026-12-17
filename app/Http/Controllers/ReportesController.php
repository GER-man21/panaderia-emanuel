<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Insumo;
use App\Models\InventarioProducto;
use App\Models\Pago;
use App\Models\Venta;
use Illuminate\Http\Request;

class ReportesController extends Controller
{
    public function index(Request $request)
    {
        $fechas = $request->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ]);

        $desde = $fechas['desde'] ?? now()->subDays(6)->toDateString();
        $hasta = $fechas['hasta'] ?? now()->toDateString();
        $ventas = Venta::whereDate('fecha_venta', '>=', $desde)
            ->whereDate('fecha_venta', '<=', $hasta);
        $pagos = Pago::whereDate('pagado_en', '>=', $desde)
            ->whereDate('pagado_en', '<=', $hasta);

        $ventasPorDia = Venta::query()
            ->whereDate('fecha_venta', '>=', $desde)
            ->whereDate('fecha_venta', '<=', $hasta)
            ->selectRaw('DATE(fecha_venta) AS fecha, SUM(total) AS total')
            ->groupByRaw('DATE(fecha_venta)')
            ->orderBy('fecha')
            ->get()
            ->map(fn (Venta $venta) => [
                'date' => $venta->fecha,
                'total' => (float) $venta->total,
            ]);

        return view('reportes.index', [
            'desde' => $desde,
            'hasta' => $hasta,
            'cantidadVentas' => (clone $ventas)->count(),
            'totalVentas' => (float) (clone $ventas)->sum('total'),
            'totalPagos' => (float) (clone $pagos)->sum('monto'),
            'cantidadCompras' => Compra::whereDate('fecha_compra', '>=', $desde)
                ->whereDate('fecha_compra', '<=', $hasta)
                ->count(),
            'totalCompras' => (float) Compra::whereDate('fecha_compra', '>=', $desde)
                ->whereDate('fecha_compra', '<=', $hasta)
                ->sum('total'),
            'insumosBajoStock' => Insumo::where('activo', true)
                ->whereColumn('stock_actual', '<=', 'stock_minimo')
                ->orderBy('nombre')
                ->get(),
            'productosBajoStock' => InventarioProducto::with('producto')
                ->whereColumn('stock_actual', '<=', 'stock_minimo')
                ->whereHas('producto', fn ($query) => $query->where('activo', true))
                ->orderBy('stock_actual')
                ->get(),
            'ventasPorDia' => $ventasPorDia,
            'maxVentaDiaria' => max(1, (float) $ventasPorDia->max('total')),
        ]);
    }
}
