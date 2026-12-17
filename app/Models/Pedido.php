<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pedido extends Model
{
    protected $fillable = [
        'cliente_id',
        'usuario_id',
        'fecha_pedido',
        'fecha_entrega',
        'estado',
        'total',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_pedido' => 'date',
            'fecha_entrega' => 'date',
            'total' => 'decimal:2',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetallePedido::class);
    }

    public function venta(): HasOne
    {
        return $this->hasOne(Venta::class);
    }
}
