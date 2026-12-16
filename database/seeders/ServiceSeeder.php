<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Crea los servicios de ejemplo.
     */
    public function run(): void
    {

        Service::updateOrCreate(
            ['slug' => 'armado-de-pc'],
            [
                'nombre' => 'Armado de PC',
                'descripcion' => 'Elegimos los componentes compatibles y armamos un equipo a medida para trabajar, estudiar o jugar.',
                'precio' => 35000,
                'duracion_estimada' => '2 a 3 días',
                'activo' => true,
                'imagen' => null,
            ]
        );
        Service::updateOrCreate(
            ['slug' => 'diagnostico-y-reparacion'],
            [
                'nombre' => 'Diagnóstico y reparación',
                'descripcion' => 'Revisamos el equipo, detectamos fallas y te explicamos el presupuesto antes de reparar.',
                'precio' => 18000,
                'duracion_estimada' => '24 a 48 horas',
                'activo' => true,
                'imagen' => null,
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'actualizacion-de-componentes'],
            [
                'nombre' => 'Actualización de componentes',
                'descripcion' => 'Mejoramos el rendimiento con memoria, almacenamiento o placa de video compatibles.',
                'precio' => 15000,
                'duracion_estimada' => '1 a 2 días',
                'activo' => true,
                'imagen' => null,
            ]
        );

        Service::updateOrCreate(
            ['slug' => 'limpieza-y-mantenimiento'],
            [
                'nombre' => 'Limpieza y mantenimiento',
                'descripcion' => 'Limpiamos el interior, renovamos la pasta térmica y comprobamos temperaturas y ventilación.',
                'precio' => 12000,
                'duracion_estimada' => '24 horas',
                'activo' => true,
                'imagen' => null,
            ]
        );
    }
}
