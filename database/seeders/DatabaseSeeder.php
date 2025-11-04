<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,      // Para insertar al Administrador (Rol 1)
            ProductoSeeder::class,  // Para insertar los productos
        ]);
    }
}
