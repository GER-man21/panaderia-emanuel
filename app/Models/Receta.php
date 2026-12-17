<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Receta extends Model
{
    protected $table = 'recetas';

    protected $fillable = [
        'producto_id',
        'nombre',
        'descripcion',
        'cantidad_producida',
        'unidad_produccion',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'cantidad_producida' => 'decimal:2',
            'activo' => 'boolean',
        ];
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleReceta::class);
    }
}
