@extends('layouts.app')

@section('title', 'Proveedores')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-truck text-primary me-2"></i>Proveedores</h3>
            <p class="text-muted mb-0">Administra los proveedores de insumos.</p>
        </div>
        <div class="d-grid d-sm-flex gap-2">
            <a href="{{ route('compras.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-cart-check me-1"></i> Compras
            </a>
            @if(auth()->user()->hasPermission('gestionar_compras'))
                <a href="{{ route('proveedores.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Nuevo proveedor
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center pt-4 px-4">
            <div>
                <h5 class="fw-semibold mb-1">Directorio de proveedores</h5>
                <small class="text-muted">Los proveedores inactivos no aparecerán en nuevas compras.</small>
            </div>
            <span class="badge rounded-pill text-bg-light border">{{ $proveedores->total() }} registros</span>
        </div>
        <div class="card-body px-4">
            <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Proveedor</th>
                        <th>Documento</th>
                        <th>Contacto</th>
                        <th>Compras</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proveedores as $proveedor)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $proveedor->razon_social }}</div>
                                <small class="text-muted">{{ $proveedor->correo ?? 'Sin correo' }}</small>
                            </td>
                            <td>
                                {{ $proveedor->tipo_documento ? $proveedor->tipo_documento . ': ' : '' }}
                                {{ $proveedor->numero_documento ?? 'Sin documento' }}
                            </td>
                            <td>
                                {{ $proveedor->contacto ?? 'Sin contacto' }}
                                <div class="small text-muted">{{ $proveedor->telefono ?? 'Sin teléfono' }}</div>
                            </td>
                            <td>{{ $proveedor->compras_count }}</td>
                            <td>
                                <span class="badge {{ $proveedor->activo ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $proveedor->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="text-end">
                                @if(auth()->user()->hasPermission('gestionar_compras'))
                                    <a href="{{ route('proveedores.edit', $proveedor) }}"
                                       class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('proveedores.estado', $proveedor) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-secondary" type="submit"
                                                title="Cambiar estado"
                                                onclick="return confirm('¿Deseas cambiar el estado de este proveedor?')">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-truck display-6 d-block mb-2 text-body-tertiary"></i>
                                No hay proveedores registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            {{ $proveedores->links() }}
        </div>
    </div>
</div>
@endsection
