<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PreferenciaUsuario extends Model
{
    protected $table = 'preferencias_usuario';

    public $timestamps = false;

    protected $fillable = [
        'persona_id',
        'tag_id',
        'tipo_preferencia',
    ];

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }

    public function tagNutricional(): BelongsTo
    {
        return $this->belongsTo(TagNutricional::class, 'tag_id');
    }
}
