<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DomicilioEntrega extends Model
{
    protected $table = 'domicilios_entrega';

    public $timestamps = false;

    protected $fillable = [
        'persona_id',
        'calle',
        'numero',
        'piso_depto',
        'localidad',
        'indicaciones',
        'es_principal',
    ];

    protected function casts(): array
    {
        return [
            'es_principal' => 'boolean',
        ];
    }

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }

    public function entregasDiarias(): HasMany
    {
        return $this->hasMany(EntregaDiaria::class, 'domicilio_id');
    }
}
