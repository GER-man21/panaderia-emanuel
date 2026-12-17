@extends('layouts.app')

@section('title', 'Auditoría')
@section('page-heading', 'Auditoría de operaciones')

@section('content')
    <div class="alert alert-info">
        Se registran cambios exitosos realizados por usuarios autenticados. No se guardan contraseñas ni datos enviados en formularios.
    </div>

    <div class="card border-0 shadow-sm p-4 mb-4">
        <form method="GET" action="{{ route('auditoria.index') }}" class="row g-3 align-items-end">
            <div class="col-sm-4 col-lg-3">
                <label for="desde" class="form-label">Desde</label>
                <input type="date" id="desde" name="desde" value="{{ $filtros['desde'] ?? '' }}"
                       class="form-control @error('desde') is-invalid @enderror">
                @error('desde') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-sm-4 col-lg-3">
                <label for="hasta" class="form-label">Hasta</label>
                <input type="date" id="hasta" name="hasta" value="{{ $filtros['hasta'] ?? '' }}"
                       class="form-control @error('hasta') is-invalid @enderror">
                @error('hasta') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-sm-4 col-lg-3">
                <label for="usuario_id" class="form-label">ID de usuario</label>
                <input type="number" min="1" id="usuario_id" name="usuario_id"
                       value="{{ $filtros['usuario_id'] ?? '' }}"
                       class="form-control @error('usuario_id') is-invalid @enderror">
                @error('usuario_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-lg-3">
                <button class="btn btn-primary w-100" type="submit">
                    <i class="bi bi-funnel me-1"></i> Filtrar
                </button>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Fecha y hora</th>
                        <th>Usuario</th>
                        <th>Operación</th>
                        <th>Método</th>
                        <th>Entidad</th>
                        <th>Respuesta</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registros as $registro)
                        <tr>
                            <td>{{ $registro->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>{{ $registro->usuario?->name ?? 'Usuario eliminado' }}</td>
                            <td><code>{{ $registro->ruta }}</code></td>
                            <td>{{ $registro->metodo }}</td>
                            <td>
                                {{ $registro->entidad ?? '—' }}
                                @if($registro->entidad_id)
                                    #{{ $registro->entidad_id }}
                                @endif
                            </td>
                            <td><span class="badge text-bg-success">{{ $registro->codigo_respuesta }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Aún no hay operaciones registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $registros->links() }}
        </div>
    </div>
@endsection
