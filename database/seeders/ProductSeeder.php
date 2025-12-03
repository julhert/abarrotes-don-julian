<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('productos')->insert([
            [
                'nombre' => 'Coca Cola 600ml',
                'categoria' => 'Bebidas',
                'precio' => 15.50,
                'stock' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Galletas Marías',
                'categoria' => 'Snacks',
                'precio' => 12.00,
                'stock' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}