<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EntregaDiaria extends Model
{
    protected $table = 'entregas_diarias';

    public $timestamps = false;

    protected $fillable = [
        'suscripcion_id',
        'vianda_id',
        'domicilio_id',
        'fecha_entrega',
        'bloque_horario',
        'estado',
        'notas_repartidor',
    ];

    protected function casts(): array
    {
        return [
            'fecha_entrega' => 'date',
        ];
    }

    public function suscripcion(): BelongsTo
    {
        return $this->belongsTo(SuscripcionUsuario::class, 'suscripcion_id');
    }

    public function vianda(): BelongsTo
    {
        return $this->belongsTo(Vianda::class, 'vianda_id');
    }

    public function domicilio(): BelongsTo
    {
        return $this->belongsTo(DomicilioEntrega::class, 'domicilio_id');
    }
}
