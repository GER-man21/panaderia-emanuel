<?php

namespace App\Http\Controllers;

use App\Models\InventarioProducto;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioProductoController extends Controller
{
    public function index()
    {
        $inventarios = InventarioProducto::with('producto.categoria')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('inventario_productos.index', compact('inventarios'));
    }

    public function create()
    {
        $productos = Producto::where('activo', true)
            ->whereDoesntHave('inventario')
            ->orderBy('nombre')
            ->get();

        return view('inventario_productos.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'producto_id' => ['required', 'exists:productos,id', 'unique:inventario_productos,producto_id'],
            'stock_actual' => ['required', 'numeric', 'min:0'],
            'stock_minimo' => ['required', 'numeric', 'min:0'],
        ]);

        InventarioProducto::create($datos);

        return redirect()->route('inventario-productos.index')
            ->with('success', 'Inventario del producto registrado correctamente.');
    }

    public function edit(InventarioProducto $inventarioProducto)
    {
        $inventarioProducto->load('producto');

        return view('inventario_productos.edit', compact('inventarioProducto'));
    }

    public function update(Request $request, InventarioProducto $inventarioProducto)
    {
        $datos = $request->validate([
            'stock_minimo' => ['required', 'numeric', 'min:0'],
        ]);

        $inventarioProducto->update($datos);

        return redirect()->route('inventario-productos.index')
            ->with('success', 'Stock mínimo actualizado correctamente.');
    }
}
