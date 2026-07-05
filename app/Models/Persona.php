<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Persona extends Model
{
    protected $table = 'personas';

    protected $fillable = [
        'nombre',
        'apellido',
        'dni',
        'telefono',
    ];

    public function usuario(): HasOne
    {
        return $this->hasOne(Usuario::class, 'persona_id');
    }

    public function domiciliosEntrega(): HasMany
    {
        return $this->hasMany(DomicilioEntrega::class, 'persona_id');
    }

    public function preferenciasUsuario(): HasMany
    {
        return $this->hasMany(PreferenciaUsuario::class, 'persona_id');
    }
}
