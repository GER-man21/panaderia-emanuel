<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\CajaControl;
use App\Models\MovimientoCaja;
use App\Models\Pago;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PagoController extends Controller
{
    public function index()
    {
        $pagos = Pago::with(['venta.cliente', 'usuario', 'caja'])
            ->orderByDesc('pagado_en')
            ->orderByDesc('id')
            ->paginate(20);

        return view('pagos.index', compact('pagos'));
    }

    public function store(Request $request, Venta $venta)
    {
        $datos = $request->validate([
            'metodo' => ['required', Rule::in(['efectivo', 'yape_plin'])],
            'monto' => ['required', 'numeric', 'gt:0', 'decimal:0,2', 'max:999999999999.99'],
            'referencia' => ['nullable', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($datos, $request, $venta) {
            $control = CajaControl::whereKey(1)->lockForUpdate()->firstOrFail();

            if (! $control->caja_id) {
                throw ValidationException::withMessages([
                    'caja' => 'Abre la caja antes de registrar pagos.',
                ]);
            }

            $venta = Venta::whereKey($venta->id)->lockForUpdate()->firstOrFail();
            $pagado = (int) round((float) $venta->pagos()->sum('monto') * 100);
            $total = (int) round((float) $venta->total * 100);
            $monto = (int) round((float) $datos['monto'] * 100);
            $saldo = $total - $pagado;

            if ($saldo <= 0) {
                throw ValidationException::withMessages([
                    'monto' => 'Esta venta ya está pagada.',
                ]);
            }

            if ($monto > $saldo) {
                throw ValidationException::withMessages([
                    'monto' => 'El monto supera el saldo pendiente de la venta.',
                ]);
            }

            $caja = Caja::whereKey($control->caja_id)->lockForUpdate()->firstOrFail();

            if ($caja->estado !== 'Abierta') {
                throw ValidationException::withMessages([
                    'caja' => 'La caja activa no está abierta.',
                ]);
            }

            $pago = Pago::create([
                'venta_id' => $venta->id,
                'caja_id' => $caja->id,
                'usuario_id' => $request->user()->id,
                'metodo' => $datos['metodo'],
                'monto' => $datos['monto'],
                'referencia' => $datos['referencia'] ?? null,
                'pagado_en' => now(),
            ]);

            MovimientoCaja::create([
                'caja_id' => $caja->id,
                'pago_id' => $pago->id,
                'usuario_id' => $request->user()->id,
                'tipo' => 'Ingreso',
                'medio_pago' => $datos['metodo'],
                'monto' => $datos['monto'],
                'motivo' => 'Pago de VEN-'.str_pad((string) $venta->id, 6, '0', STR_PAD_LEFT),
            ]);

            $nuevoPagado = $pagado + $monto;
            $venta->update([
                'estado_pago' => $nuevoPagado >= $total ? 'Pagada' : 'Parcial',
            ]);
        });

        return redirect()->route('ventas.show', $venta)
            ->with('success', 'Pago registrado en caja.');
    }
}
