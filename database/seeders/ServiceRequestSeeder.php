<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class ServiceRequestSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'usuario@techfix.test')->firstOrFail();
        $service = Service::where('slug', 'diagnostico-y-reparacion')->firstOrFail();

        ServiceRequest::updateOrCreate(
            [
                'user_id' => $user->id,
                'service_id' => $service->id,
            ],
            [
                'nombre' => $user->name,
                'email' => $user->email,
                'telefono' => null,
                'mensaje' => 'Contratación de demostración cargada mediante el seeder.',
                'precio' => $service->precio,
                'estado' => 'confirmado',
                'estado_pago' => 'aprobado',
            ]
        );
    }
}