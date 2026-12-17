<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CajaControl extends Model
{
    protected $table = 'caja_control';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'caja_id',
    ];

    public function caja(): BelongsTo
    {
        return $this->belongsTo(Caja::class);
    }
}
