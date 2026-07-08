<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Interesado extends Model
{
    protected $table = 'interesados';

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'telefono',
        'plan_id',
        'mensaje',
        'estado',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PlanSuscripcion::class, 'plan_id');
    }

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellido}";
    }
}
