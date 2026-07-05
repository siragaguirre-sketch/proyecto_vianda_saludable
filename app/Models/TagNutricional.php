<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TagNutricional extends Model
{
    protected $table = 'tags_nutricionales';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function viandas(): BelongsToMany
    {
        return $this->belongsToMany(Vianda::class, 'vianda_tag', 'tag_id', 'vianda_id');
    }

    public function preferenciasUsuario(): HasMany
    {
        return $this->hasMany(PreferenciaUsuario::class, 'tag_id');
    }
}
