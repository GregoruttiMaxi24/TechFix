<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre', 'slug', 'descripcion', 'precio', 'duracion_estimada', 'activo', 'imagen'])]
class Service extends Model
{
    /**
     * Conversión de tipos de las columnas.
     */
    protected function casts(): array
    {
        return [
            'precio' => 'integer',
            'activo' => 'boolean',
        ];
    }

    /**
     * Solicitudes asociadas al servicio.
     */
    public function serviceRequests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class);
    }
}