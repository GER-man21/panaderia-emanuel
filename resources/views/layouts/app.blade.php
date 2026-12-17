<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Panel principal') | Panadería Emanuel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --marron: #713f2b;
            --marron-oscuro: #542c1e;
            --dorado: #d99a42;
            --crema: #fff8ed;
            --fondo: #f6f4f1;
            --blanco: #ffffff;
        }

        body {
            background: var(--fondo);
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--marron);
            color: white;
            overflow-y: auto;
            z-index: 1000;
        }

        .brand {
            padding: 24px 18px;
            border-bottom: 1px solid rgba(255,255,255,.15);
            text-align: center;
        }

        .brand h4 {
            font-weight: bold;
            margin: 0;
        }

        .brand small {
            color: #f0d6bd;
        }

        .menu-title {
            color: #e7c9aa;
            font-size: 11px;
            font-weight: bold;
            padding: 18px 20px 7px;
            text-transform: uppercase;
        }

        .sidebar .nav-link {
            color: #f5e9df;
            padding: 11px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 3px 12px;
            border-radius: 7px;
            text-decoration: none;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: var(--dorado);
            color: var(--marron-oscuro);
            font-weight: bold;
        }

        .sidebar .nav-link i {
            font-size: 17px;
        }

        .main-content {
            margin-left: 260px;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 16px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .content {
            padding: 28px;
        }

        .user-info {
            color: var(--marron);
            font-weight: bold;
        }

        .page-title {
            color: var(--marron);
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 75px;
            }

            .brand h4 {
                font-size: 13px;
            }

            .brand small,
            .menu-title,
            .sidebar .nav-link span {
                display: none;
            }

            .sidebar .nav-link {
                justify-content: center;
                padding: 13px 5px;
            }

            .sidebar .nav-link i {
                font-size: 21px;
            }

            .main-content {
                margin-left: 75px;
            }

            .content {
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <h4>Panadería Emanuel</h4>
            <small>Sistema de Gestión Integral</small>
        </div>

        <nav class="py-2">

            <div class="menu-title">Principal</div>

            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Panel principal</span>
            </a>

            <div class="menu-title">Gestión del negocio</div>

            @if(auth()->user()->hasPermission('ver_usuarios'))
                <a href="{{ route('usuarios.index') }}"
                   class="nav-link {{ request()->routeIs('usuarios.*') || request()->routeIs('roles.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock"></i>
                    <span>Seguridad</span>
                </a>
            @endif

            @if(auth()->user()->hasPermission('ver_clientes'))
                <a href="{{ route('clientes.index') }}"
                   class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Clientes</span>
                </a>
            @endif

            @if(auth()->user()->hasPermission('ver_productos'))
                <a href="{{ route('productos.index') }}"
                   class="nav-link {{ request()->routeIs('productos.*') || request()->routeIs('categorias.*') ? 'active' : '' }}">
                    <i class="bi bi-basket"></i>
                    <span>Productos y categorías</span>
                </a>
            @endif

            @if(auth()->user()->hasPermission('ver_inventario'))

                <a href="{{ route('insumos.index') }}"
                   class="nav-link {{ request()->routeIs('insumos.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Insumos</span>
                </a>

                <a href="{{ route('movimientos.index') }}"
                   class="nav-link {{ request()->routeIs('movimientos.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Movimientos de insumos</span>
                </a>

                <a href="{{ route('inventario-productos.index') }}"
                   class="nav-link {{ request()->routeIs('inventario-productos.*') ? 'active' : '' }}">
                    <i class="bi bi-boxes"></i>
                    <span>Inventario de productos</span>
                </a>

                <a href="{{ route('movimientos-productos.index') }}"
                   class="nav-link {{ request()->routeIs('movimientos-productos.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Movimientos de productos</span>
                </a>

            @endif

            @if(auth()->user()->hasPermission('ver_pedidos'))
                <a href="{{ route('pedidos.index') }}"
                   class="nav-link {{ request()->routeIs('pedidos.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i>
                    <span>Pedidos</span>
                </a>
            @endif

            @if(auth()->user()->hasPermission('ver_produccion'))
                <a href="{{ route('ordenes-produccion.index') }}"
                   class="nav-link {{ request()->routeIs('ordenes-produccion.*') || request()->routeIs('recetas.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i>
                    <span>Producción</span>
                </a>
            @endif

            @if(auth()->user()->hasPermission('ver_ventas'))
                <a href="{{ route('ventas.index') }}"
                   class="nav-link {{ request()->routeIs('ventas.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>
                    <span>Ventas</span>
                </a>
            @endif

            @if(auth()->user()->hasPermission('ver_pagos'))
                <a href="{{ route('pagos.index') }}"
                   class="nav-link {{ request()->routeIs('pagos.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-coin"></i>
                    <span>Pagos</span>
                </a>
            @endif

            @if(auth()->user()->hasPermission('ver_rutas'))
                <a href="{{ route('distribucion.index') }}"
                   class="nav-link {{ request()->routeIs('distribucion.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i>
                    <span>Distribución</span>
                </a>
            @endif

            @if(auth()->user()->hasPermission('ver_compras'))
                <a href="{{ route('compras.index') }}"
                   class="nav-link {{ request()->routeIs('compras.*') || request()->routeIs('proveedores.*') ? 'active' : '' }}">
                    <i class="bi bi-cart3"></i>
                    <span>Compras</span>
                </a>
            @endif

            @if(auth()->user()->hasPermission('ver_caja'))
                <a href="{{ route('caja.index') }}"
                   class="nav-link {{ request()->routeIs('caja.*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span>Caja</span>
                </a>
            @endif

            <div class="menu-title">Análisis y control</div>

            @if(auth()->user()->hasPermission('ver_reportes'))
                <a href="{{ route('reportes.index') }}"
                   class="nav-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart"></i>
                    <span>Reportes</span>
                </a>
            @endif

            @if(auth()->user()->hasPermission('ver_auditoria'))
                <a href="{{ route('auditoria.index') }}"
                   class="nav-link {{ request()->routeIs('auditoria.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i>
                    <span>Auditoría</span>
                </a>
            @endif

        </nav>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h5 class="mb-0 page-title">@yield('page-heading', 'Panel principal')</h5>
                <small class="text-muted">Panadería Emanuel · Cusco, Perú</small>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="user-info">
                    <i class="bi bi-person-circle"></i>
                    {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i>
                        Salir
                    </button>
                </form>
            </div>
        </header>

        <section class="content">
            @yield('content')
        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
