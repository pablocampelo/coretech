<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            return;
        }

        User::firstOrCreate(
            ['email' => 'admin@coretech.test'],
            [
                'name' => 'Administrador CoreTech',
                'password' => Hash::make('Admin2026!'),
                'rol' => 'admin'
            ]
        );

        User::firstOrCreate(
            ['email' => 'cliente@coretech.test'],
            [
                'name' => 'Cliente CoreTech',
                'password' => Hash::make('Cliente2026!'),
                'rol' => 'cliente'
            ]
        );
    }
}
