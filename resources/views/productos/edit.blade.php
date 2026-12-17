@extends('layouts.app')

@section('title', 'Editar producto')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Editar producto</h2>
        <p class="text-muted mb-0">Actualiza la información del producto seleccionado.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('productos.update', $producto) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nombre" class="form-label fw-semibold">Nombre del producto</label>
                        <input
                            type="text"
                            name="nombre"
                            id="nombre"
                            class="form-control @error('nombre') is-invalid @enderror"
                            value="{{ old('nombre', $producto->nombre) }}"
                            required
                        >
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="categoria_id" class="form-label fw-semibold">Categoría</label>
                        <select
                            name="categoria_id"
                            id="categoria_id"
                            class="form-select @error('categoria_id') is-invalid @enderror"
                            required
                        >
                            @foreach($categorias as $categoria)
                                <option value="{{ $categoria->id }}"
                                    {{ old('categoria_id', $producto->categoria_id) == $categoria->id ? 'selected' : '' }}>
                                    {{ $categoria->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('categoria_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label fw-semibold">Descripción</label>
                    <textarea
                        name="descripcion"
                        id="descripcion"
                        class="form-control @error('descripcion') is-invalid @enderror"
                        rows="3"
                    >{{ old('descripcion', $producto->descripcion) }}</textarea>
                    @error('descripcion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="unidad_medida" class="form-label fw-semibold">Unidad de medida</label>
                        <select
                            name="unidad_medida"
                            id="unidad_medida"
                            class="form-select @error('unidad_medida') is-invalid @enderror"
                            required
                        >
                            @foreach(['unidad', 'bolsa', 'paquete', 'docena', 'kilogramo', 'caja'] as $unidad)
                                <option value="{{ $unidad }}"
                                    {{ old('unidad_medida', $producto->unidad_medida) == $unidad ? 'selected' : '' }}>
                                    {{ ucfirst($unidad) }}
                                </option>
                            @endforeach
                        </select>
                        @error('unidad_medida')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="precio_base" class="form-label fw-semibold">Precio base (S/)</label>
                        <input
                            type="number"
                            name="precio_base"
                            id="precio_base"
                            class="form-control @error('precio_base') is-invalid @enderror"
                            value="{{ old('precio_base', $producto->precio_base) }}"
                            min="0"
                            step="0.01"
                            required
                        >
                        @error('precio_base')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Actualizar producto
                    </button>

                    <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
