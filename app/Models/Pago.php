<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    protected $table = 'pagos';

    public $timestamps = false;

    protected $fillable = [
        'suscripcion_id',
        'monto',
        'fecha_pago',
        'metodo_pago',
        'estado_pago',
        'transaccion_externa_id',
        'comprobante_url',
    ];

    protected function casts(): array
    {
        return [
            'monto' => 'decimal:2',
            'fecha_pago' => 'datetime',
        ];
    }

    public function suscripcion(): BelongsTo
    {
        return $this->belongsTo(SuscripcionUsuario::class, 'suscripcion_id');
    }
}
