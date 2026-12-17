@extends('layouts.app')

@section('title', 'Editar receta')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Editar receta</h3>
        <p class="text-muted mb-0">
            Modifica los datos y los ingredientes de la receta.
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

    <form action="{{ route('recetas.update', $receta) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Información de la receta</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Producto terminado *</label>
                        <select name="producto_id" class="form-select" required>
                            @foreach($productos as $producto)
                                <option value="{{ $producto->id }}"
                                    {{ old('producto_id', $receta->producto_id) == $producto->id ? 'selected' : '' }}>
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
                               value="{{ old('nombre', $receta->nombre) }}"
                               maxlength="150"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Cantidad producida *</label>
                        <input type="number"
                               name="cantidad_producida"
                               class="form-control"
                               value="{{ old('cantidad_producida', $receta->cantidad_producida) }}"
                               min="0.01"
                               step="0.01"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Unidad de producción *</label>
                        <select name="unidad_produccion" class="form-select" required>
                            @foreach(['bolsa', 'unidad', 'lote', 'kilogramo'] as $unidad)
                                <option value="{{ $unidad }}"
                                    {{ old('unidad_produccion', $receta->unidad_produccion) == $unidad ? 'selected' : '' }}>
                                    {{ ucfirst($unidad) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion"
                                  class="form-control"
                                  rows="2">{{ old('descripcion', $receta->descripcion) }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Ingredientes e insumos</h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Insumo</th>
                                <th style="width: 180px;">Cantidad</th>
                                <th style="width: 180px;">Unidad</th>
                                <th style="width: 80px;">Acción</th>
                            </tr>
                        </thead>

                        <tbody id="ingredientes">
                            @forelse($receta->detalles as $indice => $detalle)
                                <tr>
                                    <td>
                                        <select name="insumos[{{ $indice }}][insumo_id]"
                                                class="form-select" required>
                                            <option value="">Selecciona un insumo</option>
                                            @foreach($insumos as $insumo)
                                                <option value="{{ $insumo->id }}"
                                                    {{ $detalle->insumo_id == $insumo->id ? 'selected' : '' }}>
                                                    {{ $insumo->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <td>
                                        <input type="number"
                                               name="insumos[{{ $indice }}][cantidad]"
                                               class="form-control"
                                               value="{{ $detalle->cantidad }}"
                                               min="0.001"
                                               step="0.001"
                                               required>
                                    </td>

                                    <td>
                                        <select name="insumos[{{ $indice }}][unidad_medida]"
                                                class="form-select" required>
                                            @foreach(['kg' => 'Kilogramo', 'g' => 'Gramo', 'litro' => 'Litro', 'ml' => 'Mililitro', 'unidad' => 'Unidad'] as $valor => $texto)
                                                <option value="{{ $valor }}"
                                                    {{ $detalle->unidad_medida == $valor ? 'selected' : '' }}>
                                                    {{ $texto }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <td>
                                        <button type="button"
                                                class="btn btn-outline-danger btn-sm"
                                                onclick="eliminarIngrediente(this)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td>
                                        <select name="insumos[0][insumo_id]" class="form-select" required>
                                            <option value="">Selecciona un insumo</option>
                                            @foreach($insumos as $insumo)
                                                <option value="{{ $insumo->id }}">{{ $insumo->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="insumos[0][cantidad]" class="form-control" min="0.001" step="0.001" required>
                                    </td>
                                    <td>
                                        <select name="insumos[0][unidad_medida]" class="form-select" required>
                                            <option value="">Selecciona</option>
                                            <option value="kg">Kilogramo</option>
                                            <option value="g">Gramo</option>
                                            <option value="litro">Litro</option>
                                            <option value="ml">Mililitro</option>
                                            <option value="unidad">Unidad</option>
                                        </select>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="eliminarIngrediente(this)" disabled>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <button type="button" class="btn btn-outline-primary" onclick="agregarIngrediente()">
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
                Actualizar receta
            </button>
        </div>
    </form>
</div>

<script>
    let indiceIngrediente = {{ $receta->detalles->count() > 0 ? $receta->detalles->count() : 1 }};

    function agregarIngrediente() {
        const tbody = document.getElementById('ingredientes');
        const fila = document.createElement('tr');

        fila.innerHTML = `
            <td>
                <select name="insumos[${indiceIngrediente}][insumo_id]" class="form-select" required>
                    <option value="">Selecciona un insumo</option>
                    @foreach($insumos as $insumo)
                        <option value="{{ $insumo->id }}">{{ $insumo->nombre }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="insumos[${indiceIngrediente}][cantidad]" class="form-control" min="0.001" step="0.001" required>
            </td>
            <td>
                <select name="insumos[${indiceIngrediente}][unidad_medida]" class="form-select" required>
                    <option value="">Selecciona</option>
                    <option value="kg">Kilogramo</option>
                    <option value="g">Gramo</option>
                    <option value="litro">Litro</option>
                    <option value="ml">Mililitro</option>
                    <option value="unidad">Unidad</option>
                </select>
            </td>
            <td>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="eliminarIngrediente(this)">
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
