<?php

namespace App\Http\Controllers;

use App\Models\CajaControl;
use App\Models\Venta;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with(['cliente', 'pedido', 'usuario'])
            ->withSum('pagos', 'monto')
            ->orderByDesc('fecha_venta')
            ->orderByDesc('id')
            ->paginate(15);

        return view('ventas.index', compact('ventas'));
    }

    public function show(Venta $venta)
    {
        $venta->load([
            'cliente',
            'pedido',
            'usuario',
            'detalles.producto',
            'pagos.usuario',
            'pagos.caja',
        ]);

        $cajaAbierta = CajaControl::whereKey(1)->value('caja_id') !== null;

        return view('ventas.show', compact('venta', 'cajaAbierta'));
    }
}
