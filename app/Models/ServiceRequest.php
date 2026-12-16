<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'nombre', 'email', 'telefono', 'service_id', 'mensaje', 'estado', 'precio', 'estado_pago', 'mp_order_id', 'mp_payment_id','mp_checkout_url',])]
class ServiceRequest extends Model
{
    /**
     * Convierte los atributos a sus tipos correspondientes.
     */
    protected function casts(): array
    {
        return [
            'precio' => 'integer',
        ];
    }

    /**
     * Obtiene el servicio al que corresponde la solicitud.
     *
     * @return BelongsTo Relación con el servicio.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Obtiene el usuario que realizó la solicitud.
     *
     * @return BelongsTo Relación con el usuario.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
