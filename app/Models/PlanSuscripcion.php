<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlanSuscripcion extends Model
{
    protected $table = 'planes_suscripcion';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'frecuencia_dias',
        'cantidad_viandas',
        'precio',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
        ];
    }

    public function suscripciones(): HasMany
    {
        return $this->hasMany(SuscripcionUsuario::class, 'plan_id');
    }
}
