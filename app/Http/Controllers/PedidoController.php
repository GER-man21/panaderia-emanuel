<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\DetalleVenta;
use App\Models\InventarioProducto;
use App\Models\MovimientoProducto;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with(['cliente', 'usuario', 'venta'])
            ->orderByDesc('fecha_pedido')
            ->orderByDesc('id')
            ->paginate(15);

        return view('pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        $clientes = Cliente::where('activo', true)->orderBy('nombre')->get();
        $productos = Producto::where('activo', true)->orderBy('nombre')->get();

        return view('pedidos.create', compact('clientes', 'productos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'cliente_id' => [
                'required',
                'integer',
                Rule::exists('clientes', 'id')->where('activo', true),
            ],
            'fecha_pedido' => ['required', 'date'],
            'fecha_entrega' => ['nullable', 'date', 'after_or_equal:fecha_pedido'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
            'productos' => ['required', 'array', 'min:1'],
            'productos.*.producto_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('productos', 'id')->where('activo', true),
            ],
            'productos.*.cantidad' => ['required', 'numeric', 'gt:0', 'decimal:0,2', 'max:9999999999.99'],
        ]);

        $pedido = DB::transaction(function () use ($datos, $request) {
            $pedido = Pedido::create([
                'cliente_id' => $datos['cliente_id'],
                'usuario_id' => $request->user()->id,
                'fecha_pedido' => $datos['fecha_pedido'],
                'fecha_entrega' => $datos['fecha_entrega'] ?? null,
                'estado' => 'Pendiente',
                'total' => 0,
                'observaciones' => $datos['observaciones'] ?? null,
            ]);

            $lineas = $datos['productos'];
            usort($lineas, fn ($a, $b) => (int) $a['producto_id'] <=> (int) $b['producto_id']);
            $total = 0;

            foreach ($lineas as $linea) {
                $producto = Producto::whereKey($linea['producto_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $producto->activo) {
                    throw ValidationException::withMessages([
                        'productos' => "El producto {$producto->nombre} está inactivo.",
                    ]);
                }

                $cantidad = (float) $linea['cantidad'];
                $precio = (float) $producto->precio_base;
                $subtotal = round($cantidad * $precio, 2);
                $total = round($total + $subtotal, 2);

                $pedido->detalles()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                    'subtotal' => $subtotal,
                ]);
            }

            $pedido->update(['total' => $total]);

            return $pedido;
        });

        return redirect()->route('pedidos.show', $pedido)
            ->with('success', 'Pedido registrado. El inventario no cambia hasta confirmar la venta.');
    }

    public function show(Pedido $pedido)
    {
        $pedido->load(['cliente', 'usuario', 'detalles.producto', 'venta']);

        return view('pedidos.show', compact('pedido'));
    }

    public function cancelar(Pedido $pedido)
    {
        DB::transaction(function () use ($pedido) {
            $pedido = Pedido::whereKey($pedido->id)->lockForUpdate()->firstOrFail();

            if ($pedido->estado !== 'Pendiente') {
                throw ValidationException::withMessages([
                    'estado' => 'Solo se pueden cancelar pedidos pendientes.',
                ]);
            }

            $pedido->update(['estado' => 'Cancelado']);
        });

        return redirect()->route('pedidos.show', $pedido)
            ->with('success', 'Pedido cancelado.');
    }

    public function convertirVenta(Request $request, Pedido $pedido)
    {
        $venta = DB::transaction(function () use ($request, $pedido) {
            $pedido = Pedido::whereKey($pedido->id)
                ->lockForUpdate()
                ->with('detalles')
                ->firstOrFail();

            if ($pedido->estado !== 'Pendiente') {
                throw ValidationException::withMessages([
                    'estado' => 'Solo se pueden confirmar pedidos pendientes.',
                ]);
            }

            $detalles = $pedido->detalles->sortBy('producto_id');
            $inventarios = [];

            foreach ($detalles as $detalle) {
                $producto = Producto::whereKey($detalle->producto_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $producto->activo) {
                    throw ValidationException::withMessages([
                        'stock' => "El producto {$producto->nombre} está inactivo.",
                    ]);
                }

                $inventario = InventarioProducto::where('producto_id', $producto->id)
                    ->lockForUpdate()
                    ->first();

                if (! $inventario || (float) $inventario->stock_actual < (float) $detalle->cantidad) {
                    $disponible = $inventario?->stock_actual ?? '0.00';
                    throw ValidationException::withMessages([
                        'stock' => "Stock insuficiente de {$producto->nombre}. Disponible: {$disponible}; solicitado: {$detalle->cantidad}.",
                    ]);
                }

                $inventarios[$detalle->id] = $inventario;
            }

            $venta = Venta::create([
                'pedido_id' => $pedido->id,
                'cliente_id' => $pedido->cliente_id,
                'usuario_id' => $request->user()->id,
                'fecha_venta' => now()->toDateString(),
                'estado_pago' => 'Pendiente',
                'total' => $pedido->total,
            ]);

            foreach ($detalles as $detalle) {
                $inventario = $inventarios[$detalle->id];
                $stockAnterior = (float) $inventario->stock_actual;
                $stockResultante = round($stockAnterior - (float) $detalle->cantidad, 2);

                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $detalle->producto_id,
                    'cantidad' => $detalle->cantidad,
                    'precio_unitario' => $detalle->precio_unitario,
                    'subtotal' => $detalle->subtotal,
                ]);

                $inventario->update(['stock_actual' => $stockResultante]);

                MovimientoProducto::create([
                    'inventario_producto_id' => $inventario->id,
                    'usuario_id' => $request->user()->id,
                    'venta_id' => $venta->id,
                    'tipo' => 'salida',
                    'cantidad' => $detalle->cantidad,
                    'stock_anterior' => $stockAnterior,
                    'stock_resultante' => $stockResultante,
                    'motivo' => 'Venta VEN-'.str_pad((string) $venta->id, 6, '0', STR_PAD_LEFT),
                    'observaciones' => 'Salida de inventario por confirmación de pedido.',
                ]);
            }

            $pedido->update(['estado' => 'Vendido']);

            return $venta;
        });

        return redirect()->route('ventas.show', $venta)
            ->with('success', 'Pedido confirmado como venta y stock actualizado.');
    }
}
