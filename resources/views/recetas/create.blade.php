@extends('layouts.app')

@section('title', 'Nueva receta')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Registrar nueva receta</h3>
        <p class="text-muted mb-0">
            Define el producto terminado y los insumos necesarios para producirlo.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa los siguientes errores:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('recetas.store') }}" method="POST">
        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Información de la receta</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Producto terminado *</label>
                        <select name="producto_id" class="form-select" required>
                            <option value="">Selecciona un producto</option>
                            @foreach($productos as $producto)
                                <option value="{{ $producto->id }}"
                                    {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                                    {{ $producto->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nombre de la receta *</label>
                        <input type="text"
                               name="nombre"
                               class="form-control"
                               value="{{ old('nombre') }}"
                               maxlength="150"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Cantidad producida *</label>
                        <input type="number"
                               name="cantidad_producida"
                               class="form-control"
                               value="{{ old('cantidad_producida', 1) }}"
                               min="0.01"
                               step="0.01"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Unidad de producción *</label>
                        <select name="unidad_produccion" class="form-select" required>
                            <option value="bolsa">Bolsa</option>
                            <option value="unidad">Unidad</option>
                            <option value="lote">Lote</option>
                            <option value="kilogramo">Kilogramo</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion"
                                  class="form-control"
                                  rows="2">{{ old('descripcion') }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Ingredientes e insumos</h5>
                <small class="text-muted">
                    Agrega los insumos y las cantidades necesarias para esta receta.
                </small>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table align-middle" id="tablaIngredientes">
                        <thead class="table-light">
                            <tr>
                                <th>Insumo</th>
                                <th style="width: 180px;">Cantidad</th>
                                <th style="width: 180px;">Unidad</th>
                                <th style="width: 80px;">Acción</th>
                            </tr>
                        </thead>

                        <tbody id="ingredientes">
                            <tr>
                                <td>
                                    <select name="insumos[0][insumo_id]"
                                            class="form-select"
                                            required>
                                        <option value="">Selecciona un insumo</option>
                                        @foreach($insumos as $insumo)
                                            <option value="{{ $insumo->id }}">
                                                {{ $insumo->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <input type="number"
                                           name="insumos[0][cantidad]"
                                           class="form-control"
                                           min="0.001"
                                           step="0.001"
                                           required>
                                </td>

                                <td>
                                    <select name="insumos[0][unidad_medida]"
                                            class="form-select"
                                            required>
                                        <option value="">Selecciona</option>
                                        <option value="kg">Kilogramo</option>
                                        <option value="g">Gramo</option>
                                        <option value="litro">Litro</option>
                                        <option value="ml">Mililitro</option>
                                        <option value="unidad">Unidad</option>
                                    </select>
                                </td>

                                <td>
                                    <button type="button"
                                            class="btn btn-outline-danger btn-sm"
                                            onclick="eliminarIngrediente(this)"
                                            disabled>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <button type="button"
                        class="btn btn-outline-primary"
                        onclick="agregarIngrediente()">
                    <i class="bi bi-plus-circle me-1"></i>
                    Agregar ingrediente
                </button>

            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('recetas.index') }}" class="btn btn-secondary">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Guardar receta
            </button>
        </div>

    </form>
</div>

<script>
    let indiceIngrediente = 1;

    function agregarIngrediente() {
        const tbody = document.getElementById('ingredientes');

        const fila = document.createElement('tr');

        fila.innerHTML = `
            <td>
                <select name="insumos[${indiceIngrediente}][insumo_id]"
                        class="form-select" required>
                    <option value="">Selecciona un insumo</option>
                    @foreach($insumos as $insumo)
                        <option value="{{ $insumo->id }}">
                            {{ $insumo->nombre }}
                        </option>
                    @endforeach
                </select>
            </td>

            <td>
                <input type="number"
                       name="insumos[${indiceIngrediente}][cantidad]"
                       class="form-control"
                       min="0.001"
                       step="0.001"
                       required>
            </td>

            <td>
                <select name="insumos[${indiceIngrediente}][unidad_medida]"
                        class="form-select" required>
                    <option value="">Selecciona</option>
                    <option value="kg">Kilogramo</option>
                    <option value="g">Gramo</option>
                    <option value="litro">Litro</option>
                    <option value="ml">Mililitro</option>
                    <option value="unidad">Unidad</option>
                </select>
            </td>

            <td>
                <button type="button"
                        class="btn btn-outline-danger btn-sm"
                        onclick="eliminarIngrediente(this)">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        tbody.appendChild(fila);
        indiceIngrediente++;
    }

    function eliminarIngrediente(boton) {
        const filas = document.querySelectorAll('#ingredientes tr');

        if (filas.length > 1) {
            boton.closest('tr').remove();
        }
    }
</script>
@endsection
