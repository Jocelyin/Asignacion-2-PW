<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Producto::create([
            'nombre' => 'Laptop',
            'descripcion' => 'Laptop de gama media',
            'precio' => 15999.99
        ]);

        Producto::create([
            'nombre' => 'Mouse Gamer',
            'descripcion' => 'Mouse con sensor óptico avanzado',
            'precio' => 499.50
        ]);

        Producto::create([
            'nombre' => 'Teclado Mecánico',
            'descripcion' => 'Switches azules, retroiluminación RGB',
            'precio' => 1299.00
        ]);
    }
}
