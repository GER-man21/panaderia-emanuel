@extends('layouts.app')

@section('title', 'Editar cliente')

@section('content')

@php
    $direccionPrincipal = $cliente->direcciones()
        ->where('es_principal', true)
        ->where('activo', true)
        ->first();
@endphp

<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('clientes.index') }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i> Volver a clientes
        </a>

        <h3 class="fw-bold mt-2 mb-1">Editar cliente</h3>
        <p class="text-muted mb-0">
            Modifica la información de {{ $cliente->nombre }}.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa los siguientes datos:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clientes.update', $cliente) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-person-vcard me-2"></i>
                    Información general
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tipo de cliente *</label>
                        <select name="tipo_cliente_id" class="form-select" required>
                            <option value="">Selecciona un tipo</option>
                            @foreach($tiposCliente as $tipo)
                                <option value="{{ $tipo->id }}"
                                    {{ old('tipo_cliente_id', $cliente->tipo_cliente_id) == $tipo->id ? 'selected' : '' }}>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nombre o razón social *</label>
                        <input type="text" name="nombre" class="form-control"
                               value="{{ old('nombre', $cliente->nombre) }}"
                               maxlength="150" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tipo de documento</label>
                        <select name="tipo_documento" class="form-select">
                            <option value="">Seleccionar</option>
                            @foreach(['DNI', 'RUC', 'CE', 'Otro'] as $documento)
                                <option value="{{ $documento }}"
                                    {{ old('tipo_documento', $cliente->tipo_documento) == $documento ? 'selected' : '' }}>
                                    {{ $documento }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Número de documento</label>
                        <input type="text" name="numero_documento" class="form-control"
                               value="{{ old('numero_documento', $cliente->numero_documento) }}"
                               maxlength="20">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Teléfono principal *</label>
                        <input type="text" name="telefono" class="form-control"
                               value="{{ old('telefono', $cliente->telefono) }}"
                               maxlength="20" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Teléfono secundario</label>
                        <input type="text" name="telefono_secundario" class="form-control"
                               value="{{ old('telefono_secundario', $cliente->telefono_secundario) }}"
                               maxlength="20">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Correo electrónico</label>
                        <input type="email" name="correo" class="form-control"
                               value="{{ old('correo', $cliente->correo) }}"
                               maxlength="150">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Observaciones</label>
                        <textarea name="observaciones" class="form-control"
                                  rows="3">{{ old('observaciones', $cliente->observaciones) }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-geo-alt me-2"></i>
                    Dirección principal de entrega
                </h5>
            </div>

            <div class="card-body">
                <p class="text-muted small">
                    Puedes actualizar la ubicación y los datos de entrega del cliente.
                </p>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Distrito</label>
                        <select name="distrito_id" class="form-select">
                            <option value="">Selecciona un distrito</option>

                            @foreach($distritos as $distrito)
                                <option value="{{ $distrito->id }}"
                                    {{ old('distrito_id', $direccionPrincipal?->distrito_id) == $distrito->id ? 'selected' : '' }}>
                                    {{ $distrito->nombre }} - {{ $distrito->provincia->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Dirección</label>
                        <input type="text" name="direccion" class="form-control"
                               value="{{ old('direccion', $direccionPrincipal?->direccion) }}"
                               maxlength="255"
                               placeholder="Ej. Av. principal S/N">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Referencia</label>
                        <input type="text" name="referencia" class="form-control"
                               value="{{ old('referencia', $direccionPrincipal?->referencia) }}"
                               maxlength="255"
                               placeholder="Ej. Frente al mercado, cerca de la plaza">
                    </div>

                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">
                Cancelar
            </a>

            <button type="submit" class="btn text-white"
                    style="background-color: #713F2B;">
                <i class="bi bi-save me-1"></i>
                Actualizar cliente
            </button>
        </div>

    </form>

</div>

@endsection
