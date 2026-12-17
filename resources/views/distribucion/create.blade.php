@extends('layouts.app')

@section('title', 'Asignar entrega')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('distribucion.index') }}" class="link-secondary text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i>Volver a distribución
        </a>
        <h3 class="fw-bold mt-2 mb-1">Asignar entrega</h3>
        <p class="text-muted mb-0">Selecciona una venta, su dirección guardada y un repartidor activo.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa los datos:</strong>
            <ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if($ventas->isEmpty() || $direcciones->isEmpty() || $repartidores->isEmpty())
        <div class="alert alert-warning">
            <i class="bi bi-info-circle me-2"></i>
            @if($ventas->isEmpty()) No hay ventas sin entrega asignada. @endif
            @if($direcciones->isEmpty()) Registra una dirección activa para el cliente antes de asignar la entrega. @endif
            @if($repartidores->isEmpty()) Crea un usuario activo y asígnale el rol Repartidor. @endif
        </div>
    @endif

    <form action="{{ route('distribucion.store') }}" method="POST">
        @csrf
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-semibold mb-1"><i class="bi bi-geo-alt text-primary me-2"></i>Información de entrega</h5>
                <small class="text-muted">Se conserva una copia de la dirección para este envío.</small>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Venta <span class="text-danger">*</span></label>
                        <select name="venta_id" id="sale-select" class="form-select @error('venta_id') is-invalid @enderror" required>
                            <option value="">Selecciona una venta</option>
                            @foreach($ventas as $venta)
                                <option value="{{ $venta->id }}" data-customer="{{ $venta->cliente_id }}"
                                    @selected(old('venta_id') == $venta->id)>
                                    VEN-{{ str_pad((string) $venta->id, 6, '0', STR_PAD_LEFT) }} · {{ $venta->cliente->nombre }} · S/ {{ number_format((float) $venta->total, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('venta_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Dirección del cliente <span class="text-danger">*</span></label>
                        <select name="direccion_cliente_id" id="address-select" class="form-select @error('direccion_cliente_id') is-invalid @enderror" required>
                            <option value="">Primero selecciona una venta</option>
                            @foreach($direcciones as $direccion)
                                <option value="{{ $direccion->id }}" data-customer="{{ $direccion->cliente_id }}"
                                    @selected(old('direccion_cliente_id') == $direccion->id)>
                                    {{ $direccion->cliente->nombre }} · {{ $direccion->direccion }}
                                    @if($direccion->distrito)
                                        · {{ $direccion->distrito->nombre }}
                                        @if($direccion->distrito->provincia) ({{ $direccion->distrito->provincia->nombre }}) @endif
                                    @endif
                                    {{ $direccion->es_principal ? ' · Principal' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('direccion_cliente_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Repartidor <span class="text-danger">*</span></label>
                        <select name="repartidor_id" class="form-select @error('repartidor_id') is-invalid @enderror" required>
                            <option value="">Selecciona un repartidor</option>
                            @foreach($repartidores as $repartidor)
                                <option value="{{ $repartidor->id }}" @selected(old('repartidor_id') == $repartidor->id)>
                                    {{ $repartidor->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('repartidor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Fecha programada</label>
                        <input type="date" name="fecha_programada" class="form-control @error('fecha_programada') is-invalid @enderror"
                               value="{{ old('fecha_programada') }}">
                        @error('fecha_programada')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Indicaciones para el repartidor</label>
                        <textarea name="observaciones" class="form-control @error('observaciones') is-invalid @enderror"
                                  rows="3" maxlength="2000">{{ old('observaciones') }}</textarea>
                        @error('observaciones')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="alert alert-info small mt-3 mb-0">
                    <i class="bi bi-info-circle me-2"></i>La entrega no registra pagos. Los cobros se realizan desde el módulo de ventas y caja.
                </div>
                <div class="d-grid d-sm-flex justify-content-sm-end gap-2 mt-4">
                    <a href="{{ route('distribucion.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button class="btn btn-primary" type="submit"
                        @disabled($ventas->isEmpty() || $direcciones->isEmpty() || $repartidores->isEmpty())>
                        <i class="bi bi-person-check me-1"></i>Asignar al repartidor
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    (() => {
        const sale = document.getElementById('sale-select');
        const address = document.getElementById('address-select');
        const filterAddresses = () => {
            const customerId = sale.selectedOptions[0]?.dataset.customer || '';
            let selectedStillValid = false;

            Array.from(address.options).forEach((option, index) => {
                if (index === 0) {
                    option.hidden = false;
                    return;
                }
                const matches = customerId !== '' && option.dataset.customer === customerId;
                option.hidden = !matches;
                option.disabled = !matches;
                if (matches && option.selected) selectedStillValid = true;
            });

            if (!selectedStillValid) address.value = '';
            address.options[0].textContent = customerId
                ? (Array.from(address.options).some((option, index) => index > 0 && !option.disabled)
                    ? 'Selecciona la dirección'
                    : 'Este cliente no tiene direcciones activas')
                : 'Primero selecciona una venta';
        };

        sale.addEventListener('change', filterAddresses);
        filterAddresses();
    })();
</script>
@endpush
@endsection
