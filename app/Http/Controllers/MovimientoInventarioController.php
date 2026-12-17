<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MovimientoInventarioController extends Controller
{
    // Mostrar historial de movimientos
    public function index()
    {
        $movimientos = MovimientoInventario::with(['insumo', 'usuario', 'compra'])
            ->latest()
            ->paginate(15);

        return view('movimientos.index', compact('movimientos'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        $insumos = Insumo::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('movimientos.create', compact('insumos'));
    }

    // Registrar entrada o salida
    public function store(Request $request)
    {
        $datos = $request->validate([
            'insumo_id' => ['required', 'exists:insumos,id'],
            'tipo' => ['required', Rule::in(['entrada', 'salida'])],
            'cantidad' => ['required', 'numeric', 'gt:0'],
            'motivo' => ['nullable', 'string', 'max:255'],
            'observaciones' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($datos) {

            $insumo = Insumo::whereKey($datos['insumo_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (! $insumo->activo) {
                throw ValidationException::withMessages([
                    'insumo_id' => 'No se puede mover un insumo inactivo.',
                ]);
            }

            $stockAnterior = (float) $insumo->stock_actual;
            $cantidad = (float) $datos['cantidad'];

            if ($datos['tipo'] === 'salida' && $cantidad > $stockAnterior) {
                throw ValidationException::withMessages([
                    'cantidad' => 'No hay suficiente stock para realizar esta salida.',
                ]);
            }

            $stockResultante = $datos['tipo'] === 'entrada'
                ? $stockAnterior + $cantidad
                : $stockAnterior - $cantidad;

            $insumo->update([
                'stock_actual' => $stockResultante,
            ]);

            MovimientoInventario::create([
                'insumo_id' => $insumo->id,
                'usuario_id' => auth()->id(),
                'tipo' => $datos['tipo'],
                'cantidad' => $cantidad,
                'stock_anterior' => $stockAnterior,
                'stock_resultante' => $stockResultante,
                'motivo' => $datos['motivo'] ?? null,
                'observaciones' => $datos['observaciones'] ?? null,
            ]);
        });

        return redirect()
            ->route('movimientos.index')
            ->with('success', 'Movimiento de inventario registrado correctamente.');
    }
}
