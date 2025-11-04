<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Debe estar aquí

class ProductoSeeder extends Seeder
{
    public function run()
    {
        DB::table('productos')->insert([
            [
                'nombre' => 'Collar Ajustable',
                'precio' => 15.50,
                'stock' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Bebedero Automático',
                'precio' => 45.99,
                'stock' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Agrega más productos si es necesario
        ]);
    }
}
