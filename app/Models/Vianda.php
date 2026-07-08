<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vianda extends Model
{
    protected $table = 'viandas';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'nombre',
        'descripcion',
        'calorias',
        'stock_disponible',
        'precio_unitario',
    ];

    protected function casts(): array
    {
        return [
            'precio_unitario' => 'decimal:2',
            'calorias' => 'integer',
            'stock_disponible' => 'integer',
        ];
    }

    public function menus(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class, 'menu_vianda', 'vianda_id', 'menu_id')
            ->withPivot('dia_semana', 'tipo_comida');
    }

    public function tagsNutricionales(): BelongsToMany
    {
        return $this->belongsToMany(TagNutricional::class, 'vianda_tag', 'vianda_id', 'tag_id');
    }

    public function menuViandas(): HasMany
    {
        return $this->hasMany(MenuVianda::class, 'vianda_id');
    }

    public function entregasDiarias(): HasMany
    {
        return $this->hasMany(EntregaDiaria::class, 'vianda_id');
    }

    public function ingredientes(): HasMany
    {
        return $this->hasMany(IngredienteVianda::class, 'vianda_id');
    }

    public function getTotalCaloriasAttribute(): float
    {
        return $this->ingredientes->sum(fn ($i) => ($i->calorias ?? 0) * $i->cantidad);
    }

    public function getTotalProteinasAttribute(): float
    {
        return $this->ingredientes->sum(fn ($i) => ($i->proteinas ?? 0) * $i->cantidad);
    }

    public function getTotalGrasasAttribute(): float
    {
        return $this->ingredientes->sum(fn ($i) => ($i->grasas ?? 0) * $i->cantidad);
    }

    public function getTotalCarbohidratosAttribute(): float
    {
        return $this->ingredientes->sum(fn ($i) => ($i->carbohidratos ?? 0) * $i->cantidad);
    }
}
