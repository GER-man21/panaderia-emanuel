<?php

namespace App\Http\Controllers;

use App\Models\InventarioProducto;
use App\Models\MovimientoProducto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MovimientoProductoController extends Controller
{
    public function index()
    {
        $movimientos = MovimientoProducto::with([
            'inventarioProducto.producto',
            'usuario'
        ])
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('movimientos_productos.index', compact('movimientos'));
    }

    public function create()
    {
        $inventarios = InventarioProducto::with('producto')
            ->orderBy('id', 'desc')
            ->get();

        return view('movimientos_productos.create', compact('inventarios'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'inventario_producto_id' => [
                'required',
                'exists:inventario_productos,id',
            ],
            'tipo' => [
                'required',
                Rule::in(['entrada', 'salida']),
            ],
            'cantidad' => [
                'required',
                'numeric',
                'gt:0',
            ],
            'motivo' => [
                'required',
                'string',
                'max:255',
            ],
            'observaciones' => [
                'nullable',
                'string',
            ],
        ]);

        DB::transaction(function () use ($datos, $request) {

            $inventario = InventarioProducto::where(
                'id',
                $datos['inventario_producto_id']
            )
                ->lockForUpdate()
                ->firstOrFail();

            $stockAnterior = (float) $inventario->stock_actual;
            $cantidad = (float) $datos['cantidad'];

            if ($datos['tipo'] === 'salida' && $cantidad > $stockAnterior) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'cantidad' => 'No hay suficiente stock disponible para realizar esta salida.',
                ]);
            }

            if ($datos['tipo'] === 'entrada') {
                $stockResultante = $stockAnterior + $cantidad;
            } else {
                $stockResultante = $stockAnterior - $cantidad;
            }

            $inventario->update([
                'stock_actual' => $stockResultante,
            ]);

            MovimientoProducto::create([
                'inventario_producto_id' => $inventario->id,
                'usuario_id' => $request->user()->id,
                'tipo' => $datos['tipo'],
                'cantidad' => $cantidad,
                'stock_anterior' => $stockAnterior,
                'stock_resultante' => $stockResultante,
                'motivo' => $datos['motivo'],
                'observaciones' => $datos['observaciones'] ?? null,
            ]);
        });

        return redirect()->route('movimientos-productos.index')
            ->with('success', 'Movimiento de producto registrado correctamente.');
    }
}
