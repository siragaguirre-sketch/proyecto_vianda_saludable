<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $table = 'menus';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
        'imagen',
        'fecha_inicio',
        'fecha_fin',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
        ];
    }

    public function viandas(): BelongsToMany
    {
        return $this->belongsToMany(Vianda::class, 'menu_vianda', 'menu_id', 'vianda_id')
            ->withPivot('dia_semana', 'tipo_comida');
    }

    public function menuViandas(): HasMany
    {
        return $this->hasMany(MenuVianda::class, 'menu_id');
    }
}
