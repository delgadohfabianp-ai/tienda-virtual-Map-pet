<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrador Mappet',
            'email' => 'admin@mappet.com',
            'password' => Hash::make('passwordsegura'), // Contraseña HASHED
            'rol' => 1, // Rol Administrador
        ]);
    }
}
