@extends('layouts.app')

@section('title', 'Editar proveedor')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('proveedores.index') }}" class="link-secondary text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i> Volver a proveedores
        </a>
        <h3 class="fw-bold mt-2"><i class="bi bi-pencil-square text-primary me-2"></i>Editar proveedor</h3>
    </div>
    @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form action="{{ route('proveedores.update', $proveedor) }}" method="POST" class="card border-0 shadow-sm">
        @method('PUT')
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-semibold mb-1">Información del proveedor</h5>
            <small class="text-muted">Actualiza los datos de contacto y facturación.</small>
        </div>
        <div class="card-body px-4 pb-4">
            @include('proveedores._form')
            <div class="d-grid d-sm-flex justify-content-sm-end gap-2 mt-4">
                <a href="{{ route('proveedores.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                <button class="btn btn-primary" type="submit">Actualizar proveedor</button>
            </div>
        </div>
    </form>
</div>
@endsection
