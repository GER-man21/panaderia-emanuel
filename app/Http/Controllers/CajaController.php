<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\CajaControl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CajaController extends Controller
{
    public function index()
    {
        $control = CajaControl::with('caja')->whereKey(1)->firstOrFail();
        $cajaAbierta = $control->caja;
        $montoEfectivo = 0;
        $montoDigital = 0;
        $montoEsperado = 0;

        if ($cajaAbierta) {
            $montoEfectivo = (float) $cajaAbierta->movimientos()
                ->where('medio_pago', 'efectivo')
                ->where('tipo', 'Ingreso')
                ->sum('monto');
            $montoDigital = (float) $cajaAbierta->movimientos()
                ->where('medio_pago', 'yape_plin')
                ->where('tipo', 'Ingreso')
                ->sum('monto');
            $montoEsperado = round((float) $cajaAbierta->monto_apertura + $montoEfectivo, 2);
        }

        $cajas = Caja::with(['usuarioApertura', 'usuarioCierre'])
            ->orderByDesc('abierta_en')
            ->paginate(15);

        return view('caja.index', compact(
            'cajaAbierta',
            'montoEfectivo',
            'montoDigital',
            'montoEsperado',
            'cajas'
        ));
    }

    public function abrir(Request $request)
    {
        $datos = $request->validate([
            'monto_apertura' => ['required', 'numeric', 'min:0', 'decimal:0,2', 'max:999999999999.99'],
        ]);

        DB::transaction(function () use ($datos, $request) {
            $control = CajaControl::whereKey(1)->lockForUpdate()->firstOrFail();

            if ($control->caja_id) {
                throw ValidationException::withMessages([
                    'caja' => 'Ya existe una caja abierta. Ciérrala antes de abrir otra.',
                ]);
            }

            $caja = Caja::create([
                'usuario_apertura_id' => $request->user()->id,
                'estado' => 'Abierta',
                'monto_apertura' => $datos['monto_apertura'],
                'abierta_en' => now(),
            ]);

            $control->update(['caja_id' => $caja->id]);
        });

        return redirect()->route('caja.index')
            ->with('success', 'Caja abierta. Ya se pueden registrar pagos.');
    }

    public function cerrar(Request $request, Caja $caja)
    {
        $datos = $request->validate([
            'monto_real' => ['required', 'numeric', 'min:0', 'decimal:0,2', 'max:999999999999.99'],
        ]);

        DB::transaction(function () use ($datos, $request, $caja) {
            $control = CajaControl::whereKey(1)->lockForUpdate()->firstOrFail();

            if ((int) $control->caja_id !== (int) $caja->id) {
                throw ValidationException::withMessages([
                    'caja' => 'Solo puedes cerrar la caja que está abierta.',
                ]);
            }

            $caja = Caja::whereKey($caja->id)->lockForUpdate()->firstOrFail();
            $ingresosEfectivo = (float) $caja->movimientos()
                ->where('medio_pago', 'efectivo')
                ->where('tipo', 'Ingreso')
                ->sum('monto');
            $egresosEfectivo = (float) $caja->movimientos()
                ->where('medio_pago', 'efectivo')
                ->where('tipo', 'Egreso')
                ->sum('monto');
            $esperado = round((float) $caja->monto_apertura + $ingresosEfectivo - $egresosEfectivo, 2);
            $real = round((float) $datos['monto_real'], 2);

            $caja->update([
                'usuario_cierre_id' => $request->user()->id,
                'estado' => 'Cerrada',
                'monto_esperado' => $esperado,
                'monto_real' => $real,
                'diferencia' => round($real - $esperado, 2),
                'cerrada_en' => now(),
            ]);

            $control->update(['caja_id' => null]);
        });

        return redirect()->route('caja.index')
            ->with('success', 'Caja cerrada y diferencia de efectivo calculada.');
    }
}
