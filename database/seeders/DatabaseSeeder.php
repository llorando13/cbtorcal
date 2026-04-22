<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CreateRolesSeeder::class,
            PermissionSeeder::class,
            AdminsSeeder::class,
            UserSeeder::class,
            ClubUserSeeder::class,
            JuntaUserSeeder::class,

            EquiposSeeder::class,
            EntrenadoresSeeder::class,
            JugadorHabilidadSeeder::class,
            ActividadesSeeder::class,
            HorariosSeeder::class,
            AsistenciasSeeder::class,

            ProductSeeder::class,
            SizeSeeder::class,
            ImgsSeeder::class,
        ]);
    }
}
