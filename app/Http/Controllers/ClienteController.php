<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\TipoCliente;
use App\Models\Distrito;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::with([
            'tipoCliente',
            'direcciones.distrito.provincia'
        ])
            ->orderByDesc('id')
            ->paginate(10);

        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        $tiposCliente = TipoCliente::where('activo', true)->get();

        $distritos = Distrito::with('provincia')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('clientes.create', compact(
            'tiposCliente',
            'distritos'
        ));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'tipo_cliente_id' => [
                'required',
                Rule::exists('tipos_cliente', 'id')->where('activo', true),
            ],
            'nombre' => ['required', 'string', 'max:150'],
            'tipo_documento' => ['nullable', 'string', 'max:20'],
            'numero_documento' => [
                'nullable',
                'string',
                'max:20',
                'unique:clientes,numero_documento'
            ],
            'telefono' => ['required', 'string', 'max:20'],
            'telefono_secundario' => ['nullable', 'string', 'max:20'],
            'correo' => ['nullable', 'email', 'max:150'],
            'observaciones' => ['nullable', 'string'],

            'distrito_id' => [
                'nullable',
                Rule::exists('distritos', 'id')->where('activo', true),
            ],
            'direccion' => ['nullable', 'string', 'max:255'],
            'referencia' => ['nullable', 'string', 'max:255'],
        ]);

        $cliente = Cliente::create(collect($datos)->only([
            'tipo_cliente_id',
            'nombre',
            'tipo_documento',
            'numero_documento',
            'telefono',
            'telefono_secundario',
            'correo',
            'observaciones',
        ])->toArray());

        if (!empty($datos['distrito_id']) && !empty($datos['direccion'])) {
            $cliente->direcciones()->create([
                'distrito_id' => $datos['distrito_id'],
                'direccion' => $datos['direccion'],
                'referencia' => $datos['referencia'] ?? null,
                'es_principal' => true,
                'activo' => true,
            ]);
        }

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente registrado correctamente.');
    }

    public function edit(Cliente $cliente)
    {
        $tiposCliente = TipoCliente::where('activo', true)->get();

        $distritos = Distrito::with('provincia')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('clientes.edit', compact(
            'cliente',
            'tiposCliente',
            'distritos'
        ));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $datos = $request->validate([
            'tipo_cliente_id' => [
                'required',
                Rule::exists('tipos_cliente', 'id')->where('activo', true),
            ],
            'nombre' => ['required', 'string', 'max:150'],
            'tipo_documento' => ['nullable', 'string', 'max:20'],
            'numero_documento' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('clientes', 'numero_documento')->ignore($cliente->id),
            ],
            'telefono' => ['required', 'string', 'max:20'],
            'telefono_secundario' => ['nullable', 'string', 'max:20'],
            'correo' => ['nullable', 'email', 'max:150'],
            'observaciones' => ['nullable', 'string'],

            'distrito_id' => [
                'nullable',
                Rule::exists('distritos', 'id')->where('activo', true),
            ],
            'direccion' => ['nullable', 'string', 'max:255'],
            'referencia' => ['nullable', 'string', 'max:255'],
        ]);

        $cliente->update(collect($datos)->only([
            'tipo_cliente_id',
            'nombre',
            'tipo_documento',
            'numero_documento',
            'telefono',
            'telefono_secundario',
            'correo',
            'observaciones',
        ])->toArray());

        if (!empty($datos['distrito_id']) && !empty($datos['direccion'])) {
            $cliente->direcciones()->updateOrCreate(
                ['es_principal' => true],
                [
                    'distrito_id' => $datos['distrito_id'],
                    'direccion' => $datos['direccion'],
                    'referencia' => $datos['referencia'] ?? null,
                    'activo' => true,
                ]
            );
        }

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function cambiarEstado(Cliente $cliente)
    {
        $cliente->update([
            'activo' => !$cliente->activo,
        ]);

        return redirect()->route('clientes.index')
            ->with('success', 'Estado del cliente actualizado correctamente.');
    }
}
