<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoProducto extends Model
{
    protected $table = 'movimientos_productos';

    protected $fillable = [
        'inventario_producto_id',
        'usuario_id',
        'venta_id',
        'tipo',
        'cantidad',
        'stock_anterior',
        'stock_resultante',
        'motivo',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'cantidad' => 'decimal:2',
            'stock_anterior' => 'decimal:2',
            'stock_resultante' => 'decimal:2',
        ];
    }

    public function inventarioProducto(): BelongsTo
    {
        return $this->belongsTo(InventarioProducto::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class);
    }
}
