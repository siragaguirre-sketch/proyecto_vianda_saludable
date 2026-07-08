<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IngredienteVianda extends Model
{
    protected $table = 'ingredientes_vianda';

    public $timestamps = false;

    protected $fillable = [
        'vianda_id',
        'food_id',
        'food_name',
        'calorias',
        'proteinas',
        'grasas',
        'carbohidratos',
        'cantidad',
        'unidad',
    ];

    public function vianda(): BelongsTo
    {
        return $this->belongsTo(Vianda::class, 'vianda_id');
    }
}
