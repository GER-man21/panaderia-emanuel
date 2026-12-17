<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Insumo;
use App\Models\MovimientoInventario;
use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CompraController extends Controller
{
    public function index()
    {
        $compras = Compra::with(['proveedor', 'usuario'])
            ->orderByDesc('fecha_compra')
            ->orderByDesc('id')
            ->paginate(15);

        return view('compras.index', compact('compras'));
    }

    public function create()
    {
        $proveedores = Proveedor::where('activo', true)
            ->orderBy('razon_social')
            ->get();
        $insumos = Insumo::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('compras.create', compact('proveedores', 'insumos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'proveedor_id' => [
                'required',
                'integer',
                Rule::exists('proveedores', 'id')->where('activo', true),
            ],
            'fecha_compra' => ['required', 'date'],
            'numero_comprobante' => ['nullable', 'string', 'max:100'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
            'insumos' => ['required', 'array', 'min:1'],
            'insumos.*.insumo_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('insumos', 'id')->where('activo', true),
            ],
            'insumos.*.cantidad' => ['required', 'numeric', 'gt:0', 'decimal:0,3', 'max:999999999.999'],
            'insumos.*.precio_unitario' => ['required', 'numeric', 'min:0', 'decimal:0,2', 'max:9999999999.99'],
        ]);

        $compra = DB::transaction(function () use ($datos, $request) {
            $compra = Compra::create([
                'proveedor_id' => $datos['proveedor_id'],
                'usuario_id' => $request->user()->id,
                'fecha_compra' => $datos['fecha_compra'],
                'numero_comprobante' => $datos['numero_comprobante'] ?? null,
                'total' => 0,
                'observaciones' => $datos['observaciones'] ?? null,
            ]);

            $total = 0;
            $lineas = $datos['insumos'];
            usort($lineas, fn ($a, $b) => (int) $a['insumo_id'] <=> (int) $b['insumo_id']);

            foreach ($lineas as $linea) {
                $insumo = Insumo::whereKey($linea['insumo_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $insumo->activo) {
                    throw ValidationException::withMessages([
                        'insumos' => "El insumo {$insumo->nombre} está inactivo.",
                    ]);
                }

                $cantidad = (float) $linea['cantidad'];
                $precioUnitario = (float) $linea['precio_unitario'];
                $subtotal = round($cantidad * $precioUnitario, 2);
                $stockAnterior = (float) $insumo->stock_actual;
                $stockResultante = round($stockAnterior + $cantidad, 3);
                $total = round($total + $subtotal, 2);

                $compra->detalles()->create([
                    'insumo_id' => $insumo->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $subtotal,
                ]);

                $insumo->update([
                    'stock_actual' => $stockResultante,
                ]);

                MovimientoInventario::create([
                    'insumo_id' => $insumo->id,
                    'usuario_id' => $request->user()->id,
                    'compra_id' => $compra->id,
                    'tipo' => 'entrada',
                    'cantidad' => $cantidad,
                    'stock_anterior' => $stockAnterior,
                    'stock_resultante' => $stockResultante,
                    'motivo' => 'Compra COMP-'.str_pad((string) $compra->id, 6, '0', STR_PAD_LEFT),
                    'observaciones' => $datos['numero_comprobante']
                        ? 'Comprobante: '.$datos['numero_comprobante']
                        : null,
                ]);
            }

            $compra->update(['total' => $total]);

            return $compra;
        });

        return redirect()->route('compras.show', $compra)
            ->with('success', 'Compra registrada y existencias actualizadas.');
    }

    public function show(Compra $compra)
    {
        $compra->load(['proveedor', 'usuario', 'detalles.insumo']);

        return view('compras.show', compact('compra'));
    }
}
