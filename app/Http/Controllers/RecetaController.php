<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use App\Models\Producto;
use App\Models\Receta;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class RecetaController extends Controller
{
    // Mostrar recetas con sus productos e ingredientes
    public function index()
    {
        $recetas = Receta::with([
            'producto',
            'detalles.insumo'
        ])
            ->withCount('detalles')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('recetas.index', compact('recetas'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        $productos = Producto::where('activo', true)
            ->whereDoesntHave('receta')
            ->orderBy('nombre')
            ->get();

        $insumos = Insumo::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('recetas.create', compact('productos', 'insumos'));
    }

    // Guardar receta e ingredientes
    public function store(Request $request)
    {
        $datos = $request->validate([
            'producto_id' => [
                'required',
                'exists:productos,id',
                'unique:recetas,producto_id',
            ],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string'],
            'cantidad_producida' => ['required', 'numeric', 'gt:0'],
            'unidad_produccion' => ['required', 'string', 'max:30'],
            'insumos' => ['required', 'array', 'min:1'],
            'insumos.*.insumo_id' => [
                'required',
                'distinct',
                'exists:insumos,id',
            ],
            'insumos.*.cantidad' => ['required', 'numeric', 'gt:0'],
            'insumos.*.unidad_medida' => [
                'required',
                'string',
                'max:30',
            ],
        ]);

        DB::transaction(function () use ($datos) {
            $receta = Receta::create([
                'producto_id' => $datos['producto_id'],
                'nombre' => $datos['nombre'],
                'descripcion' => $datos['descripcion'] ?? null,
                'cantidad_producida' => $datos['cantidad_producida'],
                'unidad_produccion' => $datos['unidad_produccion'],
                'activo' => true,
            ]);

            foreach ($datos['insumos'] as $ingrediente) {
                $receta->detalles()->create($ingrediente);
            }
        });

        return redirect()->route('recetas.index')
            ->with('success', 'Receta registrada correctamente.');
    }

    // Mostrar formulario de edición
    public function edit(Receta $receta)
    {
        $receta->load('detalles.insumo');

        $productos = Producto::where('id', $receta->producto_id)
            ->orWhere('activo', true)
            ->orderBy('nombre')
            ->get();

        $insumos = Insumo::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('recetas.edit', compact(
            'receta',
            'productos',
            'insumos'
        ));
    }

    // Actualizar receta e ingredientes
    public function update(Request $request, Receta $receta)
    {
        $datos = $request->validate([
            'producto_id' => [
                'required',
                'exists:productos,id',
                Rule::unique('recetas', 'producto_id')->ignore($receta->id),
            ],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string'],
            'cantidad_producida' => ['required', 'numeric', 'gt:0'],
            'unidad_produccion' => ['required', 'string', 'max:30'],
            'insumos' => ['required', 'array', 'min:1'],
            'insumos.*.insumo_id' => [
                'required',
                'distinct',
                'exists:insumos,id',
            ],
            'insumos.*.cantidad' => ['required', 'numeric', 'gt:0'],
            'insumos.*.unidad_medida' => [
                'required',
                'string',
                'max:30',
            ],
        ]);

        DB::transaction(function () use ($datos, $receta) {
            $receta->update([
                'producto_id' => $datos['producto_id'],
                'nombre' => $datos['nombre'],
                'descripcion' => $datos['descripcion'] ?? null,
                'cantidad_producida' => $datos['cantidad_producida'],
                'unidad_produccion' => $datos['unidad_produccion'],
            ]);

            $receta->detalles()->delete();

            foreach ($datos['insumos'] as $ingrediente) {
                $receta->detalles()->create($ingrediente);
            }
        });

        return redirect()->route('recetas.index')
            ->with('success', 'Receta actualizada correctamente.');
    }

    // Activar o desactivar receta
    public function cambiarEstado(Receta $receta)
    {
        $receta->update([
            'activo' => !$receta->activo,
        ]);

        return redirect()->route('recetas.index')
            ->with('success', 'Estado de la receta actualizado.');
    }
}
