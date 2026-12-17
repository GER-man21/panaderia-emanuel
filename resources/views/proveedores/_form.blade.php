@csrf

<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label fw-medium">Razón social o nombre <span class="text-danger">*</span></label>
        <input name="razon_social" class="form-control @error('razon_social') is-invalid @enderror"
               value="{{ old('razon_social', $proveedor->razon_social ?? '') }}" maxlength="150" required>
        @error('razon_social')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-medium">Tipo de documento</label>
        <select name="tipo_documento" class="form-select">
            <option value="">Seleccionar</option>
            @foreach(['RUC', 'DNI', 'CE', 'Otro'] as $tipo)
                <option value="{{ $tipo }}"
                    {{ old('tipo_documento', $proveedor->tipo_documento ?? '') === $tipo ? 'selected' : '' }}>
                    {{ $tipo }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-medium">Número de documento</label>
        <input name="numero_documento" class="form-control @error('numero_documento') is-invalid @enderror"
               value="{{ old('numero_documento', $proveedor->numero_documento ?? '') }}" maxlength="20">
        @error('numero_documento')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-medium">Persona de contacto</label>
        <input name="contacto" class="form-control"
               value="{{ old('contacto', $proveedor->contacto ?? '') }}" maxlength="150">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-medium">Teléfono</label>
        <input name="telefono" class="form-control"
               value="{{ old('telefono', $proveedor->telefono ?? '') }}" maxlength="30">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-medium">Correo</label>
        <input type="email" name="correo" class="form-control @error('correo') is-invalid @enderror"
               value="{{ old('correo', $proveedor->correo ?? '') }}" maxlength="150">
        @error('correo')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label fw-medium">Dirección</label>
        <input name="direccion" class="form-control"
               value="{{ old('direccion', $proveedor->direccion ?? '') }}" maxlength="255">
    </div>
    <div class="col-12">
        <label class="form-label fw-medium">Observaciones</label>
        <textarea name="observaciones" class="form-control" rows="3">{{ old('observaciones', $proveedor->observaciones ?? '') }}</textarea>
    </div>
</div>
