@extends('layouts.app')

@section('title', 'Reportes')
@section('page-heading', 'Reportes del negocio')

@section('content')
    <div class="card border-0 shadow-sm p-4 mb-4">
        <form method="GET" action="{{ route('reportes.index') }}" class="row g-3 align-items-end">
            <div class="col-sm-5 col-lg-3">
                <label for="desde" class="form-label">Desde</label>
                <input type="date" id="desde" name="desde" value="{{ $desde }}"
                       class="form-control @error('desde') is-invalid @enderror">
                @error('desde') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-sm-5 col-lg-3">
                <label for="hasta" class="form-label">Hasta</label>
                <input type="date" id="hasta" name="hasta" value="{{ $hasta }}"
                       class="form-control @error('hasta') is-invalid @enderror">
                @error('hasta') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-sm-2">
                <button class="btn btn-primary w-100" type="submit">
                    <i class="bi bi-funnel me-1"></i> Filtrar
                </button>
            </div>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="text-muted">Ventas registradas</div>
                <div class="fs-4 fw-bold">{{ number_format($cantidadVentas) }}</div>
                <small class="text-muted">S/ {{ number_format($totalVentas, 2) }} en ventas</small>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="text-muted">Pagos recibidos</div>
                <div class="fs-4 fw-bold">S/ {{ number_format($totalPagos, 2) }}</div>
                <small class="text-muted">Pagos registrados en el periodo</small>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="text-muted">Compras</div>
                <div class="fs-4 fw-bold">{{ number_format($cantidadCompras) }}</div>
                <small class="text-muted">S/ {{ number_format($totalCompras, 2) }} en compras</small>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="text-muted">Alertas de inventario</div>
                <div class="fs-4 fw-bold">
                    {{ number_format($insumosBajoStock->count() + $productosBajoStock->count()) }}
                </div>
                <small class="text-muted">Artículos en el mínimo o por debajo</small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h5 class="fw-bold mb-4">Ventas por día</h5>
                @forelse($ventasPorDia as $dia)
                    @php
                        $porcentaje = max(2, ($dia['total'] / $maxVentaDiaria) * 100);
                    @endphp
                    <div class="row align-items-center g-2 mb-3">
                        <div class="col-3 small text-muted">
                            {{ \Illuminate\Support\Carbon::parse($dia['date'])->locale('es')->translatedFormat('D d/m') }}
                        </div>
                        <div class="col">
                            <div class="progress" style="height: 16px">
                                <div class="progress-bar bg-warning" style="width: {{ $porcentaje }}%"></div>
                            </div>
                        </div>
                        <div class="col-3 text-end small fw-semibold">S/ {{ number_format($dia['total'], 2) }}</div>
                    </div>
                @empty
                    <p class="text-muted mb-0">No hay ventas registradas en este periodo.</p>
                @endforelse
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h5 class="fw-bold mb-3">Insumos bajo stock</h5>
                @forelse($insumosBajoStock as $insumo)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $insumo->nombre }}</span>
                        <span class="text-danger fw-semibold">
                            {{ $insumo->stock_actual }} / {{ $insumo->stock_minimo }} {{ $insumo->unidad_medida }}
                        </span>
                    </div>
                @empty
                    <p class="text-muted">No hay insumos bajo el mínimo.</p>
                @endforelse

                <h5 class="fw-bold mt-4 mb-3">Productos bajo stock</h5>
                @forelse($productosBajoStock as $inventario)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $inventario->producto->nombre }}</span>
                        <span class="text-danger fw-semibold">
                            {{ $inventario->stock_actual }} / {{ $inventario->stock_minimo }}
                        </span>
                    </div>
                @empty
                    <p class="text-muted mb-0">No hay productos bajo el mínimo.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
