<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InsumoController extends Controller
{
    public function index()
    {
        $insumos = Insumo::orderBy('nombre')->paginate(10);

        return view('insumos.index', compact('insumos'));
    }

    public function create()
    {
        return view('insumos.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150', 'unique:insumos,nombre'],
            'unidad_medida' => ['required', 'string', 'max:30'],
            'stock_minimo' => ['required', 'numeric', 'min:0'],
            'precio_compra' => ['required', 'numeric', 'min:0'],
            'descripcion' => ['nullable', 'string'],
        ]);

        // Todo insumo nuevo empieza con stock cero.
        $datos['stock_actual'] = 0;
        $datos['activo'] = true;

        Insumo::create($datos);

        return redirect()->route('insumos.index')
            ->with('success', 'Insumo registrado correctamente. Registra sus existencias mediante un movimiento de entrada.');
    }

    public function edit(Insumo $insumo)
    {
        return view('insumos.edit', compact('insumo'));
    }

    public function update(Request $request, Insumo $insumo)
    {
        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:150',
                Rule::unique('insumos', 'nombre')->ignore($insumo->id),
            ],
            'unidad_medida' => ['required', 'string', 'max:30'],
            'stock_minimo' => ['required', 'numeric', 'min:0'],
            'precio_compra' => ['required', 'numeric', 'min:0'],
            'descripcion' => ['nullable', 'string'],
        ]);

        // No se modifica stock_actual desde este formulario.
        $insumo->update($datos);

        return redirect()->route('insumos.index')
            ->with('success', 'Datos del insumo actualizados correctamente.');
    }

    public function cambiarEstado(Insumo $insumo)
    {
        $insumo->update([
            'activo' => !$insumo->activo,
        ]);

        return redirect()->route('insumos.index')
            ->with('success', 'Estado del insumo actualizado correctamente.');
    }
}
