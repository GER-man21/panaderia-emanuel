<?php

use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistribucionController;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\InventarioProductoController;
use App\Http\Controllers\MovimientoInventarioController;
use App\Http\Controllers\MovimientoProductoController;
use App\Http\Controllers\OrdenProduccionController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\RecetaController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    return $request->user() !== null
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

// Rutas públicas
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
});

// Rutas para usuarios autenticados
Route::middleware(['auth', 'auditoria'])->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Panel principal
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Usuarios
    Route::middleware('permiso:ver_usuarios')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');

        Route::middleware('permiso:gestionar_usuarios')->group(function () {
            Route::get('/usuarios/crear', [UsuarioController::class, 'create'])->name('usuarios.create');
            Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
            Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'edit'])->name('usuarios.edit');
            Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])->name('usuarios.update');
            Route::patch('/usuarios/{usuario}/estado', [UsuarioController::class, 'cambiarEstado'])->name('usuarios.estado');
        });
    });

    // Roles y permisos
    Route::middleware('permiso:gestionar_roles')->group(function () {
        Route::get('/roles', [RolController::class, 'index'])->name('roles.index');
        Route::get('/roles/crear', [RolController::class, 'create'])->name('roles.create');
        Route::post('/roles', [RolController::class, 'store'])->name('roles.store');
        Route::get('/roles/{role}/editar', [RolController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}', [RolController::class, 'update'])->name('roles.update');
        Route::patch('/roles/{role}/estado', [RolController::class, 'cambiarEstado'])->name('roles.estado');
        Route::get('/roles/{role}/permisos', [RolController::class, 'permisos'])->name('roles.permisos');
        Route::put('/roles/{role}/permisos', [RolController::class, 'actualizarPermisos'])->name('roles.permisos.actualizar');
    });

    // Clientes
    Route::middleware('permiso:ver_clientes')->group(function () {
        Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');

        Route::middleware('permiso:gestionar_clientes')->group(function () {
            Route::get('/clientes/crear', [ClienteController::class, 'create'])->name('clientes.create');
            Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
            Route::get('/clientes/{cliente}/editar', [ClienteController::class, 'edit'])->name('clientes.edit');
            Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
            Route::patch('/clientes/{cliente}/estado', [ClienteController::class, 'cambiarEstado'])->name('clientes.estado');
        });
    });

    // Compras y proveedores
    Route::middleware('permiso:ver_compras')->group(function () {
        Route::get('/proveedores', [ProveedorController::class, 'index'])->name('proveedores.index');
        Route::get('/compras', [CompraController::class, 'index'])->name('compras.index');
        Route::get('/compras/{compra}', [CompraController::class, 'show'])
            ->whereNumber('compra')
            ->name('compras.show');

        Route::middleware('permiso:gestionar_compras')->group(function () {
            Route::get('/proveedores/crear', [ProveedorController::class, 'create'])->name('proveedores.create');
            Route::post('/proveedores', [ProveedorController::class, 'store'])->name('proveedores.store');
            Route::get('/proveedores/{proveedor}/editar', [ProveedorController::class, 'edit'])->name('proveedores.edit');
            Route::put('/proveedores/{proveedor}', [ProveedorController::class, 'update'])->name('proveedores.update');
            Route::patch('/proveedores/{proveedor}/estado', [ProveedorController::class, 'cambiarEstado'])->name('proveedores.estado');

            Route::get('/compras/crear', [CompraController::class, 'create'])->name('compras.create');
            Route::post('/compras', [CompraController::class, 'store'])->name('compras.store');
        });
    });

    // Pedidos
    Route::middleware('permiso:ver_pedidos')->group(function () {
        Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
        Route::get('/pedidos/{pedido}', [PedidoController::class, 'show'])
            ->whereNumber('pedido')
            ->name('pedidos.show');

        Route::middleware('permiso:gestionar_pedidos')->group(function () {
            Route::get('/pedidos/crear', [PedidoController::class, 'create'])->name('pedidos.create');
            Route::post('/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');
            Route::patch('/pedidos/{pedido}/cancelar', [PedidoController::class, 'cancelar'])->name('pedidos.cancelar');
            Route::post('/pedidos/{pedido}/venta', [PedidoController::class, 'convertirVenta'])->name('pedidos.venta');
        });
    });

    // Ventas y pagos
    Route::middleware('permiso:ver_ventas')->group(function () {
        Route::get('/ventas', [VentaController::class, 'index'])->name('ventas.index');
        Route::get('/ventas/{venta}', [VentaController::class, 'show'])
            ->whereNumber('venta')
            ->name('ventas.show');

        Route::middleware('permiso:gestionar_pagos')->group(function () {
            Route::post('/ventas/{venta}/pagos', [PagoController::class, 'store'])->name('ventas.pagos.store');
        });
    });

    Route::middleware('permiso:ver_pagos')->group(function () {
        Route::get('/pagos', [PagoController::class, 'index'])->name('pagos.index');
    });

    Route::middleware('permiso:ver_reportes')->group(function () {
        Route::get('/reportes', [ReportesController::class, 'index'])->name('reportes.index');
    });

    Route::middleware('permiso:ver_auditoria')->group(function () {
        Route::get('/auditoria', [AuditoriaController::class, 'index'])->name('auditoria.index');
    });

    // Distribución y entregas
    Route::middleware('permiso:ver_rutas')->group(function () {
        Route::get('/distribucion', [DistribucionController::class, 'index'])->name('distribucion.index');
        Route::get('/distribucion/{entrega}', [DistribucionController::class, 'show'])
            ->whereNumber('entrega')
            ->name('distribucion.show');
        Route::patch('/distribucion/{entrega}/estado', [DistribucionController::class, 'actualizarEstado'])
            ->name('distribucion.estado');

        Route::middleware('permiso:gestionar_rutas')->group(function () {
            Route::get('/distribucion/crear', [DistribucionController::class, 'create'])->name('distribucion.create');
            Route::post('/distribucion', [DistribucionController::class, 'store'])->name('distribucion.store');
        });
    });

    // Caja compartida
    Route::middleware('permiso:ver_caja')->group(function () {
        Route::get('/caja', [CajaController::class, 'index'])->name('caja.index');

        Route::middleware('permiso:gestionar_caja')->group(function () {
            Route::post('/caja/abrir', [CajaController::class, 'abrir'])->name('caja.abrir');
            Route::patch('/caja/{caja}/cerrar', [CajaController::class, 'cerrar'])->name('caja.cerrar');
        });
    });

    // Categorías
    Route::middleware('permiso:ver_categorias')->group(function () {
        Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');

        Route::middleware('permiso:gestionar_categorias')->group(function () {
            Route::get('/categorias/crear', [CategoriaController::class, 'create'])->name('categorias.create');
            Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
            Route::get('/categorias/{categoria}/editar', [CategoriaController::class, 'edit'])->name('categorias.edit');
            Route::put('/categorias/{categoria}', [CategoriaController::class, 'update'])->name('categorias.update');
            Route::patch('/categorias/{categoria}/estado', [CategoriaController::class, 'cambiarEstado'])->name('categorias.estado');
        });
    });

    // Productos
    Route::middleware('permiso:ver_productos')->group(function () {
        Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');

        Route::middleware('permiso:gestionar_productos')->group(function () {
            Route::get('/productos/crear', [ProductoController::class, 'create'])->name('productos.create');
            Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
            Route::get('/productos/{producto}/editar', [ProductoController::class, 'edit'])->name('productos.edit');
            Route::put('/productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
            Route::patch('/productos/{producto}/estado', [ProductoController::class, 'cambiarEstado'])->name('productos.estado');
        });
    });

    // Inventario de insumos
    Route::middleware('permiso:ver_inventario')->group(function () {
        Route::get('/insumos', [InsumoController::class, 'index'])->name('insumos.index');

        Route::middleware('permiso:gestionar_inventario')->group(function () {
            Route::get('/insumos/crear', [InsumoController::class, 'create'])->name('insumos.create');
            Route::post('/insumos', [InsumoController::class, 'store'])->name('insumos.store');
            Route::get('/insumos/{insumo}/editar', [InsumoController::class, 'edit'])->name('insumos.edit');
            Route::put('/insumos/{insumo}', [InsumoController::class, 'update'])->name('insumos.update');
            Route::patch('/insumos/{insumo}/estado', [InsumoController::class, 'cambiarEstado'])->name('insumos.estado');
        });
    });

    // Movimientos de inventario de insumos
    Route::middleware('permiso:ver_inventario')->group(function () {
        Route::get('/movimientos', [MovimientoInventarioController::class, 'index'])->name('movimientos.index');

        Route::middleware('permiso:gestionar_inventario')->group(function () {
            Route::get('/movimientos/crear', [MovimientoInventarioController::class, 'create'])->name('movimientos.create');
            Route::post('/movimientos', [MovimientoInventarioController::class, 'store'])->name('movimientos.store');
        });
    });

    // Inventario de productos terminados
    Route::middleware('permiso:ver_inventario')->group(function () {
        Route::get('/inventario-productos', [InventarioProductoController::class, 'index'])->name('inventario-productos.index');

        Route::middleware('permiso:gestionar_inventario')->group(function () {
            Route::get('/inventario-productos/crear', [InventarioProductoController::class, 'create'])->name('inventario-productos.create');
            Route::post('/inventario-productos', [InventarioProductoController::class, 'store'])->name('inventario-productos.store');
            Route::get('/inventario-productos/{inventarioProducto}/editar', [InventarioProductoController::class, 'edit'])->name('inventario-productos.edit');
            Route::put('/inventario-productos/{inventarioProducto}', [InventarioProductoController::class, 'update'])->name('inventario-productos.update');
        });
    });

    // Movimientos de productos terminados
    Route::middleware('permiso:ver_inventario')->group(function () {
        Route::get('/movimientos-productos', [MovimientoProductoController::class, 'index'])->name('movimientos-productos.index');

        Route::middleware('permiso:gestionar_inventario')->group(function () {
            Route::get('/movimientos-productos/crear', [MovimientoProductoController::class, 'create'])->name('movimientos-productos.create');
            Route::post('/movimientos-productos', [MovimientoProductoController::class, 'store'])->name('movimientos-productos.store');
        });
    });

    // Recetas de producción
    Route::middleware('permiso:ver_produccion')->group(function () {
        Route::get('/recetas', [RecetaController::class, 'index'])->name('recetas.index');

        Route::middleware('permiso:gestionar_produccion')->group(function () {
            Route::get('/recetas/crear', [RecetaController::class, 'create'])->name('recetas.create');
            Route::post('/recetas', [RecetaController::class, 'store'])->name('recetas.store');
            Route::get('/recetas/{receta}/editar', [RecetaController::class, 'edit'])->name('recetas.edit');
            Route::put('/recetas/{receta}', [RecetaController::class, 'update'])->name('recetas.update');
            Route::patch('/recetas/{receta}/estado', [RecetaController::class, 'cambiarEstado'])->name('recetas.estado');
        });
    });

    // Órdenes de producción
    Route::middleware('permiso:ver_produccion')->group(function () {
        Route::get('/ordenes-produccion', [OrdenProduccionController::class, 'index'])
            ->name('ordenes-produccion.index');

        Route::middleware('permiso:gestionar_produccion')->group(function () {
            Route::get('/ordenes-produccion/crear', [OrdenProduccionController::class, 'create'])
                ->name('ordenes-produccion.create');

            Route::post('/ordenes-produccion', [OrdenProduccionController::class, 'store'])
                ->name('ordenes-produccion.store');

            Route::get('/ordenes-produccion/{ordenProduccion}', [OrdenProduccionController::class, 'show'])
                ->name('ordenes-produccion.show');

            // Registrar consumo real de insumos
            Route::post('/ordenes-produccion/{ordenProduccion}/consumos', [OrdenProduccionController::class, 'agregarConsumo'])
                ->name('ordenes-produccion.consumos.store');

            // Iniciar producción
            Route::patch('/ordenes-produccion/{ordenProduccion}/iniciar', [OrdenProduccionController::class, 'iniciar'])
                ->name('ordenes-produccion.iniciar');

            // Finalizar producción
            Route::patch('/ordenes-produccion/{ordenProduccion}/finalizar', [OrdenProduccionController::class, 'finalizar'])
                ->name('ordenes-produccion.finalizar');
        });
    });

});
