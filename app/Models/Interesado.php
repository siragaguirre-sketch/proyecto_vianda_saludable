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
        'menu_id',
        'mensaje',
        'metodo_pago',
        'datos_pago',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'datos_pago' => 'array',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PlanSuscripcion::class, 'plan_id');
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellido}";
    }
}
