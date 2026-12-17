@extends('layouts.app')

@section('title', 'Registrar cliente')

@section('content')

<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('clientes.index') }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i> Volver a clientes
        </a>

        <h3 class="fw-bold mt-2 mb-1">Registrar nuevo cliente</h3>
        <p class="text-muted mb-0">
            Ingresa los datos del cliente de Panadería Emanuel.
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

    <form action="{{ route('clientes.store') }}" method="POST">
        @csrf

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
                                    {{ old('tipo_cliente_id') == $tipo->id ? 'selected' : '' }}>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nombre o razón social *</label>
                        <input type="text" name="nombre" class="form-control"
                               value="{{ old('nombre') }}" maxlength="150" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tipo de documento</label>
                        <select name="tipo_documento" class="form-select">
                            <option value="">Seleccionar</option>
                            <option value="DNI" {{ old('tipo_documento') == 'DNI' ? 'selected' : '' }}>DNI</option>
                            <option value="RUC" {{ old('tipo_documento') == 'RUC' ? 'selected' : '' }}>RUC</option>
                            <option value="CE" {{ old('tipo_documento') == 'CE' ? 'selected' : '' }}>Carné de extranjería</option>
                            <option value="Otro" {{ old('tipo_documento') == 'Otro' ? 'selected' : '' }}>Otro</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Número de documento</label>
                        <input type="text" name="numero_documento" class="form-control"
                               value="{{ old('numero_documento') }}" maxlength="20">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Teléfono principal *</label>
                        <input type="text" name="telefono" class="form-control"
                               value="{{ old('telefono') }}" maxlength="20" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Teléfono secundario</label>
                        <input type="text" name="telefono_secundario" class="form-control"
                               value="{{ old('telefono_secundario') }}" maxlength="20">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Correo electrónico</label>
                        <input type="email" name="correo" class="form-control"
                               value="{{ old('correo') }}" maxlength="150">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Observaciones</label>
                        <textarea name="observaciones" class="form-control"
                                  rows="3">{{ old('observaciones') }}</textarea>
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
                    Estos datos permiten identificar dónde se entregarán los pedidos.
                    La dirección es opcional al registrar el cliente.
                </p>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Distrito</label>
                        <select name="distrito_id" class="form-select">
                            <option value="">Selecciona un distrito</option>

                            @foreach($distritos as $distrito)
                                <option value="{{ $distrito->id }}"
                                    {{ old('distrito_id') == $distrito->id ? 'selected' : '' }}>
                                    {{ $distrito->nombre }} -
                                    {{ $distrito->provincia->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Dirección</label>
                        <input type="text" name="direccion" class="form-control"
                               value="{{ old('direccion') }}"
                               maxlength="255"
                               placeholder="Ej. Av. principal S/N, sector Huacarpay">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Referencia</label>
                        <input type="text" name="referencia" class="form-control"
                               value="{{ old('referencia') }}"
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
                Guardar cliente
            </button>
        </div>

    </form>

</div>

@endsection
