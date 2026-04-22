<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Size;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Crear productos
        Product::create([
            'name' => 'Camiseta oficial CBTorcal Local',
            'description' => 'Camiseta Morada con el escudo del club y tejido transpirable.',
            'price' => 20.00,
            'image' => 'camisetaL',
        ]);

        Product::create([
            'name' => 'Camiseta oficial CBTorcal Visitante',
            'description' => 'Camiseta Blanca con el escudo del club y tejido transpirable.',
            'price' => 20.00,
            'image' => 'camisetaV',
        ]);

        Product::create([
            'name' => 'Calcetines CBTorcal',
            'description' => 'Bufanda de invierno con los colores del equipo.',
            'price' => 8.00,
            'image' => 'calcetines',
        ]);

        Product::create([
            'name' => 'Sudadera CBTorcal',
            'description' => 'Sudadera oficial con capucha y logo bordado.',
            'price' => 37.00,
            'image' => 'sudadera',
        ]);

        // NUEVOS PRODUCTOS
        Product::create([
            'name' => 'Pantalón CBTorcal',
            'description' => 'Pantalón oficial del club, cómodo y transpirable.',
            'price' => 25.00,
            'image' => 'pantalon',
        ]);

        Product::create([
            'name' => 'Cubre CBTorcal',
            'description' => 'Cubre oficial del club, resistente al agua y viento.',
            'price' => 15.00,
            'image' => 'cubre',
        ]);

        // Obtener productos creados
        $camisetaL = Product::where('name', 'Camiseta oficial CBTorcal Local')->first();
        $camisetaV = Product::where('name', 'Camiseta oficial CBTorcal Visitante')->first();
        $sudadera = Product::where('name', 'Sudadera CBTorcal')->first();
        $calcetines = Product::where('name', 'Calcetines CBTorcal')->first();
        $pantalon = Product::where('name', 'Pantalón CBTorcal')->first();
        $cubre = Product::where('name', 'Cubre CBTorcal')->first();

        // Asociar tallas disponibles
        $tallas = Size::whereIn('name', ['6', '8', '10', '12', 'XS', 'S', 'M', 'L', 'XL'])->pluck('id')->toArray();

        foreach ([$camisetaL, $camisetaV, $sudadera, $pantalon, $cubre] as $productoConTallas) {
            if ($productoConTallas) {
                $productoConTallas->sizes()->sync($tallas);
            }
        }

        // Los calcetines y cubre no tienen tallas
    }
}
