@extends('layouts.app')

@section('title', 'Caja')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-wallet2 text-primary me-2"></i>Caja</h3>
            <p class="text-muted mb-0">Caja compartida del negocio: apertura, cobros y cierre de turno.</p>
        </div>
        @if($cajaAbierta)
            <span class="badge text-bg-success fs-6"><i class="bi bi-unlock me-1"></i>Abierta</span>
        @else
            <span class="badge text-bg-secondary fs-6"><i class="bi bi-lock me-1"></i>Cerrada</span>
        @endif
    </div>
    @if(session('success'))<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    @if($cajaAbierta)
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">Fondo inicial</div><div class="fs-4 fw-bold">S/ {{ number_format((float) $cajaAbierta->monto_apertura, 2) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">Cobros en efectivo</div><div class="fs-4 fw-bold text-success">S/ {{ number_format($montoEfectivo, 2) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">Cobros Yape / Plin</div><div class="fs-4 fw-bold text-primary">S/ {{ number_format($montoDigital, 2) }}</div></div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">Efectivo esperado</div><div class="fs-4 fw-bold">S/ {{ number_format($montoEsperado, 2) }}</div></div></div></div>
        </div>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4"><h5 class="fw-semibold mb-1">Turno actual</h5><small class="text-muted">Abrió {{ $cajaAbierta->usuarioApertura->name }} el {{ $cajaAbierta->abierta_en->format('d/m/Y H:i') }}.</small></div>
            <div class="card-body px-4 pb-4">
                @if(auth()->user()->hasPermission('gestionar_caja'))
                    <form action="{{ route('caja.cerrar', $cajaAbierta) }}" method="POST" class="row g-3 align-items-end">
                        @csrf
                        @method('PATCH')
                        <div class="col-md-5">
                            <label class="form-label fw-medium">Efectivo contado al cierre (S/)</label>
                            <input type="number" name="monto_real" class="form-control" min="0" step="0.01" required>
                        </div>
                        <div class="col-md-7">
                            <button class="btn btn-outline-danger" type="submit" onclick="return confirm('¿Cerrar la caja? No se podrán registrar más pagos hasta abrir otra.')">
                                <i class="bi bi-lock me-1"></i>Cerrar caja y cuadrar
                            </button>
                        </div>
                    </form>
                @else
                    <p class="text-muted mb-0">La caja está abierta y acepta pagos.</p>
                @endif
            </div>
        </div>
    @elseif(auth()->user()->hasPermission('gestionar_caja'))
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4"><h5 class="fw-semibold mb-1">Abrir caja</h5><small class="text-muted">Indica el efectivo inicial disponible en caja.</small></div>
            <div class="card-body px-4 pb-4">
                <form action="{{ route('caja.abrir') }}" method="POST" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-md-5">
                        <label class="form-label fw-medium">Fondo inicial (S/)</label>
                        <input type="number" name="monto_apertura" class="form-control" min="0" step="0.01" value="{{ old('monto_apertura', '0.00') }}" required>
                    </div>
                    <div class="col-md-7"><button class="btn btn-primary" type="submit"><i class="bi bi-unlock me-1"></i>Abrir caja</button></div>
                </form>
            </div>
        </div>
    @else
        <div class="alert alert-warning">La caja está cerrada. Solicita a un usuario autorizado que la abra antes de cobrar ventas.</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-4 px-4"><h5 class="fw-semibold mb-0">Historial de turnos</h5></div>
        <div class="card-body px-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light"><tr><th>Apertura</th><th>Abrió</th><th>Cierre</th><th>Estado</th><th class="text-end">Fondo</th><th class="text-end">Esperado</th><th class="text-end">Contado</th><th class="text-end">Diferencia</th></tr></thead>
                    <tbody>
                        @forelse($cajas as $caja)
                            <tr>
                                <td class="text-nowrap">{{ $caja->abierta_en->format('d/m/Y H:i') }}</td>
                                <td>{{ $caja->usuarioApertura->name }}</td>
                                <td class="text-nowrap">{{ $caja->cerrada_en?->format('d/m/Y H:i') ?? '—' }}</td>
                                <td><span class="badge {{ $caja->estado === 'Abierta' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $caja->estado }}</span></td>
                                <td class="text-end text-nowrap">S/ {{ number_format((float) $caja->monto_apertura, 2) }}</td>
                                <td class="text-end text-nowrap">{{ $caja->monto_esperado !== null ? 'S/ '.number_format((float) $caja->monto_esperado, 2) : '—' }}</td>
                                <td class="text-end text-nowrap">{{ $caja->monto_real !== null ? 'S/ '.number_format((float) $caja->monto_real, 2) : '—' }}</td>
                                <td class="text-end text-nowrap {{ $caja->diferencia !== null && (float) $caja->diferencia != 0 ? 'text-danger fw-semibold' : '' }}">{{ $caja->diferencia !== null ? 'S/ '.number_format((float) $caja->diferencia, 2) : '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">Todavía no hay turnos de caja.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $cajas->links() }}
        </div>
    </div>
</div>
@endsection
