<?php

namespace App\Http\Controllers;

use App\Models\DireccionCliente;
use App\Models\Entrega;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DistribucionController extends Controller
{
    public function index(Request $request)
    {
        $entregas = Entrega::with(['venta.cliente', 'repartidor'])
            ->when(
                ! $request->user()->hasPermission('gestionar_rutas'),
                fn ($query) => $query->where('repartidor_id', $request->user()->id)
            )
            ->orderByRaw("CASE WHEN estado = 'Pendiente' THEN 0 WHEN estado = 'En camino' THEN 1 ELSE 2 END")
            ->orderBy('fecha_programada')
            ->orderByDesc('id')
            ->paginate(15);

        return view('distribucion.index', compact('entregas'));
    }

    public function create()
    {
        $ventas = Venta::with('cliente')
            ->whereDoesntHave('entrega')
            ->orderByDesc('fecha_venta')
            ->get();
        $direcciones = DireccionCliente::with(['cliente', 'distrito.provincia'])
            ->where('activo', true)
            ->whereHas('cliente', fn ($query) => $query->where('activo', true))
            ->orderByDesc('es_principal')
            ->orderBy('id')
            ->get();
        $repartidores = User::where('activo', true)
            ->whereHas('roles', fn ($query) => $query
                ->where('roles.nombre', 'Repartidor')
                ->where('roles.activo', true))
            ->orderBy('name')
            ->get();

        return view('distribucion.create', compact('ventas', 'direcciones', 'repartidores'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'venta_id' => ['required', 'integer', Rule::exists('ventas', 'id')],
            'direccion_cliente_id' => [
                'required',
                'integer',
                Rule::exists('direcciones_cliente', 'id')->where('activo', true),
            ],
            'repartidor_id' => ['required', 'integer', Rule::exists('users', 'id')],
            'fecha_programada' => ['nullable', 'date'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
        ]);

        $entrega = DB::transaction(function () use ($datos, $request) {
            $venta = Venta::whereKey($datos['venta_id'])->lockForUpdate()->firstOrFail();

            if (Entrega::where('venta_id', $venta->id)->exists()) {
                throw ValidationException::withMessages([
                    'venta_id' => 'Esta venta ya tiene una entrega asignada.',
                ]);
            }

            $direccion = DireccionCliente::with('distrito')
                ->whereKey($datos['direccion_cliente_id'])
                ->where('activo', true)
                ->firstOrFail();

            if ((int) $direccion->cliente_id !== (int) $venta->cliente_id) {
                throw ValidationException::withMessages([
                    'direccion_cliente_id' => 'La dirección seleccionada no pertenece al cliente de esta venta.',
                ]);
            }

            $repartidor = User::whereKey($datos['repartidor_id'])
                ->where('activo', true)
                ->whereHas('roles', fn ($query) => $query
                    ->where('roles.nombre', 'Repartidor')
                    ->where('roles.activo', true))
                ->first();

            if (! $repartidor) {
                throw ValidationException::withMessages([
                    'repartidor_id' => 'Selecciona un usuario activo con el rol Repartidor.',
                ]);
            }

            $direccionCompleta = $direccion->direccion;
            if ($direccion->distrito) {
                $direccionCompleta .= ', '.$direccion->distrito->nombre;
            }

            return Entrega::create([
                'venta_id' => $venta->id,
                'direccion_cliente_id' => $direccion->id,
                'repartidor_id' => $repartidor->id,
                'usuario_asignacion_id' => $request->user()->id,
                'direccion_entrega' => $direccionCompleta,
                'referencia' => $direccion->referencia,
                'fecha_programada' => $datos['fecha_programada'] ?? null,
                'estado' => 'Pendiente',
                'observaciones' => $datos['observaciones'] ?? null,
            ]);
        });

        return redirect()->route('distribucion.show', $entrega)
            ->with('success', 'Entrega asignada al repartidor.');
    }

    public function show(Request $request, Entrega $entrega)
    {
        $this->authorizeDeliveryAccess($request, $entrega);

        $entrega->load([
            'venta.cliente',
            'venta.detalles.producto',
            'repartidor',
            'usuarioAsignacion',
        ]);

        return view('distribucion.show', compact('entrega'));
    }

    public function actualizarEstado(Request $request, Entrega $entrega)
    {
        $datos = $request->validate([
            'estado' => ['required', Rule::in(['En camino', 'Entregada', 'Incidencia'])],
            'observaciones' => ['nullable', 'required_if:estado,Incidencia', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $entrega, $datos) {
            $entrega = Entrega::whereKey($entrega->id)->lockForUpdate()->firstOrFail();
            $esRepartidorAsignado = (int) $entrega->repartidor_id === (int) $request->user()->id
                && $request->user()->hasPermission('actualizar_estado_entrega');

            if (! $request->user()->hasPermission('gestionar_rutas') && ! $esRepartidorAsignado) {
                abort(403, 'Solo el repartidor asignado o un usuario de distribución puede actualizar esta entrega.');
            }

            $transiciones = [
                'Pendiente' => ['En camino'],
                'En camino' => ['Entregada', 'Incidencia'],
                'Incidencia' => ['En camino'],
            ];

            if (! in_array($datos['estado'], $transiciones[$entrega->estado] ?? [], true)) {
                throw ValidationException::withMessages([
                    'estado' => 'El cambio de estado solicitado no es válido.',
                ]);
            }

            $actualizacion = [
                'estado' => $datos['estado'],
                'observaciones' => $datos['observaciones'] ?? $entrega->observaciones,
            ];

            if ($datos['estado'] === 'En camino' && ! $entrega->salida_en) {
                $actualizacion['salida_en'] = now();
            }

            if ($datos['estado'] === 'Entregada') {
                $actualizacion['entregada_en'] = now();
            }

            $entrega->update($actualizacion);
        });

        return redirect()->route('distribucion.show', $entrega)
            ->with('success', 'Estado de entrega actualizado.');
    }

    private function authorizeDeliveryAccess(Request $request, Entrega $entrega): void
    {
        if (
            ! $request->user()->hasPermission('gestionar_rutas')
            && (int) $entrega->repartidor_id !== (int) $request->user()->id
        ) {
            abort(403, 'No tienes acceso a esta entrega.');
        }
    }
}
