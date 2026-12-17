<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsumoProduccion extends Model
{
    protected $table = 'consumos_produccion';

    protected $fillable = [
        'orden_produccion_id',
        'insumo_id',
        'usuario_id',
        'cantidad_utilizada',
        'unidad_medida',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'cantidad_utilizada' => 'decimal:3',
        ];
    }

    public function ordenProduccion(): BelongsTo
    {
        return $this->belongsTo(OrdenProduccion::class);
    }

    public function insumo(): BelongsTo
    {
        return $this->belongsTo(Insumo::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
