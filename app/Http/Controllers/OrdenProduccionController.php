<?php

namespace App\Http\Controllers;

use App\Models\OrdenProduccion;
use App\Models\Producto;
use App\Models\Insumo;
use App\Models\ConsumoProduccion;
use App\Models\MovimientoInventario;
use App\Models\MovimientoProducto;
use App\Models\InventarioProducto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrdenProduccionController extends Controller
{
    public function index()
    {
        $ordenes = OrdenProduccion::with([
            'producto',
            'receta',
            'usuario'
        ])
            ->orderByDesc('id')
            ->paginate(10);

        return view('ordenes_produccion.index', compact('ordenes'));
    }

    public function create()
    {
        $productos = Producto::where('activo', true)
            ->whereHas('receta', function ($query) {
                $query->where('activo', true);
            })
            ->with('receta')
            ->orderBy('nombre')
            ->get();

        return view('ordenes_produccion.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'producto_id' => ['required', 'exists:productos,id'],
            'cantidad_programada' => ['required', 'numeric', 'gt:0'],
            'fecha_programada' => ['required', 'date'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $producto = Producto::with('receta')
            ->findOrFail($datos['producto_id']);

        if (!$producto->receta || !$producto->receta->activo) {
            return back()
                ->withInput()
                ->withErrors([
                    'producto_id' => 'El producto no tiene una receta activa.'
                ]);
        }

        OrdenProduccion::create([
            'producto_id' => $producto->id,
            'receta_id' => $producto->receta->id,
            'usuario_id' => auth()->id(),
            'cantidad_programada' => $datos['cantidad_programada'],
            'cantidad_producida' => 0,
            'fecha_programada' => $datos['fecha_programada'],
            'estado' => 'Pendiente',
            'observaciones' => $datos['observaciones'] ?? null,
        ]);

        return redirect()
            ->route('ordenes-produccion.index')
            ->with('success', 'Orden de producción registrada correctamente.');
    }

    public function show(OrdenProduccion $ordenProduccion)
    {
        $ordenProduccion->load([
            'producto',
            'receta.detalles.insumo',
            'usuario',
            'consumos.insumo',
            'consumos.usuario'
        ]);

        $insumos = Insumo::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('ordenes_produccion.show', [
            'orden' => $ordenProduccion,
            'insumos' => $insumos
        ]);
    }

    // Iniciar una orden de producción
    public function iniciar(OrdenProduccion $ordenProduccion)
    {
        $iniciada = DB::transaction(function () use ($ordenProduccion) {
            $orden = OrdenProduccion::whereKey($ordenProduccion->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($orden->estado !== 'Pendiente') {
                return false;
            }

            $orden->update([
                'estado' => 'En proceso',
                'fecha_inicio' => now(),
            ]);

            return true;
        });

        if (!$iniciada) {
            return back()->withErrors([
                'estado' => 'Solamente se pueden iniciar órdenes pendientes.'
            ]);
        }

        return back()->with(
            'success',
            'La producción se inició correctamente.'
        );
    }

    // Registrar el consumo real de un insumo
    public function agregarConsumo(
        Request $request,
        OrdenProduccion $ordenProduccion
    ) {
        $datos = $request->validate([
            'insumo_id' => ['required', 'exists:insumos,id'],
            'cantidad_utilizada' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,3'
            ],
            'observaciones' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($ordenProduccion, $datos) {
            $orden = OrdenProduccion::whereKey($ordenProduccion->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($orden->estado !== 'En proceso') {
                throw ValidationException::withMessages([
                    'estado' => 'La orden debe estar en proceso para registrar consumos.'
                ]);
            }

            $insumo = Insumo::where('activo', true)
                ->findOrFail($datos['insumo_id']);

            ConsumoProduccion::create([
                'orden_produccion_id' => $orden->id,
                'insumo_id' => $insumo->id,
                'usuario_id' => auth()->id(),
                'cantidad_utilizada' => $datos['cantidad_utilizada'],
                'unidad_medida' => $insumo->unidad_medida,
                'observaciones' => $datos['observaciones'] ?? null,
            ]);
        });

        return back()->with(
            'success',
            'Consumo real de insumo registrado correctamente.'
        );
    }

    // Finalizar producción y actualizar ambos inventarios
    public function finalizar(
        Request $request,
        OrdenProduccion $ordenProduccion
    ) {
        $datos = $request->validate([
            'cantidad_producida' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2'
            ],
        ]);

        DB::transaction(function () use ($ordenProduccion, $datos) {

            $orden = OrdenProduccion::whereKey($ordenProduccion->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($orden->estado !== 'En proceso') {
                throw ValidationException::withMessages([
                    'estado' => 'La orden debe estar en proceso para finalizarla.'
                ]);
            }

            $consumos = ConsumoProduccion::where(
                'orden_produccion_id',
                $orden->id
            )->get();

            if ($consumos->isEmpty()) {
                throw ValidationException::withMessages([
                    'consumos' => 'Registra al menos un consumo real antes de finalizar.'
                ]);
            }

            $numeroOrden = 'OP-' . str_pad($orden->id, 4, '0', STR_PAD_LEFT);

            // Agrupar los consumos por insumo
            $consumosAgrupados = $consumos->groupBy('insumo_id');

            foreach ($consumosAgrupados as $insumoId => $registros) {

                $insumo = Insumo::whereKey($insumoId)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Conservar tres decimales
                $cantidadTotal = round(
                    (float) $registros->sum('cantidad_utilizada'),
                    3
                );

                if ($cantidadTotal <= 0) {
                    continue;
                }

                if ((float) $insumo->stock_actual < $cantidadTotal) {
                    throw ValidationException::withMessages([
                        'stock' => "Stock insuficiente de {$insumo->nombre}. Disponible: {$insumo->stock_actual} {$insumo->unidad_medida}; utilizado: {$cantidadTotal}."
                    ]);
                }

                $stockAnterior = (float) $insumo->stock_actual;

                // Descontar con precisión de tres decimales
                $stockNuevo = round(
                    $stockAnterior - $cantidadTotal,
                    3
                );

                $insumo->update([
                    'stock_actual' => $stockNuevo
                ]);

                // Registrar salida en historial de insumos
                MovimientoInventario::create([
                    'insumo_id' => $insumo->id,
                    'usuario_id' => auth()->id(),
                    'tipo' => 'salida',
                    'cantidad' => $cantidadTotal,
                    'stock_anterior' => $stockAnterior,
                    'stock_resultante' => $stockNuevo,
                    'motivo' => "Producción {$numeroOrden}",
                    'observaciones' => 'Consumo real registrado por producción.'
                ]);
            }

            // Obtener o crear inventario de producto terminado
            $inventario = InventarioProducto::firstOrCreate(
                ['producto_id' => $orden->producto_id],
                ['stock_actual' => 0, 'stock_minimo' => 0]
            );

            $inventario = InventarioProducto::whereKey($inventario->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Producto terminado conserva dos decimales
            $cantidadProducida = round(
                (float) $datos['cantidad_producida'],
                2
            );

            $stockAnterior = (float) $inventario->stock_actual;

            $stockNuevo = round(
                $stockAnterior + $cantidadProducida,
                2
            );

            $inventario->update([
                'stock_actual' => $stockNuevo
            ]);

            // Registrar entrada de producto terminado
            MovimientoProducto::create([
                'inventario_producto_id' => $inventario->id,
                'usuario_id' => auth()->id(),
                'tipo' => 'entrada',
                'cantidad' => $cantidadProducida,
                'stock_anterior' => $stockAnterior,
                'stock_resultante' => $stockNuevo,
                'motivo' => "Producción {$numeroOrden}",
                'observaciones' => 'Ingreso de producto terminado por producción.'
            ]);

            // Cerrar la orden
            $orden->update([
                'cantidad_producida' => $cantidadProducida,
                'estado' => 'Finalizada',
                'fecha_fin' => now(),
            ]);
        });

        return redirect()
            ->route('ordenes-produccion.show', $ordenProduccion->id)
            ->with(
                'success',
                'Producción finalizada. Los inventarios fueron actualizados correctamente.'
            );
    }
}
