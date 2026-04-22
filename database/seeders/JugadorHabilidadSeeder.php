<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JugadorHabilidadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $faker = Faker::create();

        // Llenar aproximadamente 12 jugadores
        for ($i = 0; $i < 12; $i++) {
            DB::table('jugador_habilidads')->insert([
                'nombre' => $faker->firstName,
                'apellidos' => $faker->lastName,
                'dorsal' => $faker->numberBetween(1, 99),
                'Entrada_izquierda' => $faker->numberBetween(1, 10),
                'Entrada_derecha' => $faker->numberBetween(1, 10),
                'Tiro_en_estatico' => $faker->numberBetween(1, 10),
                'Manejo' => $faker->numberBetween(1, 10),
                'Fisico' => $faker->numberBetween(1, 10),
                'Pase' => $faker->numberBetween(1, 10),
                'Toma_desicion' => $faker->numberBetween(1, 10),
                'Defensa' => $faker->numberBetween(1, 10),
                'Nota_MEdia' => $faker->randomFloat(1, 1, 10),
            ]);
        }
    }
}
