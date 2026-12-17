<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entrega extends Model
{
    protected $table = 'entregas';

    protected $fillable = [
        'venta_id',
        'direccion_cliente_id',
        'repartidor_id',
        'usuario_asignacion_id',
        'direccion_entrega',
        'referencia',
        'fecha_programada',
        'estado',
        'salida_en',
        'entregada_en',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_programada' => 'date',
            'salida_en' => 'datetime',
            'entregada_en' => 'datetime',
        ];
    }

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class);
    }

    public function direccionCliente(): BelongsTo
    {
        return $this->belongsTo(DireccionCliente::class);
    }

    public function repartidor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'repartidor_id');
    }

    public function usuarioAsignacion(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_asignacion_id');
    }
}
