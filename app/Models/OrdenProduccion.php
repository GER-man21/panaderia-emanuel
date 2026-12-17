<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrdenProduccion extends Model
{
    protected $table = 'ordenes_produccion';

    protected $fillable = [
        'producto_id',
        'receta_id',
        'usuario_id',
        'cantidad_programada',
        'cantidad_producida',
        'fecha_programada',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'cantidad_programada' => 'decimal:2',
            'cantidad_producida' => 'decimal:2',
            'fecha_programada' => 'date',
            'fecha_inicio' => 'datetime',
            'fecha_fin' => 'datetime',
        ];
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function receta(): BelongsTo
    {
        return $this->belongsTo(Receta::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function consumos(): HasMany
    {
        return $this->hasMany(ConsumoProduccion::class, 'orden_produccion_id');
    }
}
