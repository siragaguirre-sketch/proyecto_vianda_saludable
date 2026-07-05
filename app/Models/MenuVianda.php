<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuVianda extends Model
{
    protected $table = 'menu_vianda';

    public $timestamps = false;

    protected $fillable = [
        'menu_id',
        'vianda_id',
        'dia_semana',
        'tipo_comida',
    ];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }

    public function vianda(): BelongsTo
    {
        return $this->belongsTo(Vianda::class, 'vianda_id');
    }
}
