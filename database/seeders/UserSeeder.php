<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Crea el usuario administrador del panel.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@techfix.test'],
            [
                'name' => 'Administrador TechFix',
                'password' => 'ContraseñaSegura123',
            ]
        );
        $admin->forceFill(['is_admin' => true])->save();

        $user = User::updateOrCreate(
            ['email' => 'usuario@techfix.test'],
            [
                'name' => 'Usuario de prueba',
                'password' => 'Usuario123',
            ]
        );
        $user->forceFill(['is_admin' => false])->save();
    }
}