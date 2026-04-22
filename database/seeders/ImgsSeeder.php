<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImgsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('imgs')->truncate();

        
        DB::table('imgs')->insert([
            [
                'path' => 'css/img/carrusel/c1.jpeg',
                'activa' => 1
            ],
            [
                'path' => 'css/img/carrusel/c2.jpeg',
                'activa' => 1
            ],
            [
                'path' => 'css/img/carrusel/c3.jpeg',
                'activa' => 1
            ],
            [
                'path' => 'css/img/carrusel/c4.jpeg',
                'activa' => 1
            ],
            [
                'path' => 'css/img/carrusel/c5.jpeg',
                'activa' => 1
            ],
            [
                'path' => 'css/img/carrusel/c6.jpeg',
                'activa' => 1
            ],
            [
                'path' => 'css/img/carrusel/c7.jpeg',
                'activa' => 0
            ],
            [
                'path' => 'css/img/carrusel/c8.jpeg',
                'activa' => 0
            ],
            [
                'path' => 'css/img/carrusel/w1.jpg',
                'activa' => 0
            ],
            [
                'path' => 'css/img/carrusel/w2.jpg',
                'activa' => 0
            ],
            [
                'path' => 'css/img/carrusel/w3.jpg',
                'activa' => 0
            ],
            [
                'path' => 'css/img/carrusel/w4.jpg',
                'activa' => 0
            ],
            [
                'path' => 'css/img/carrusel/w5.jpg',
                'activa' => 0
            ],
            [
                'path' => 'css/img/carrusel/w6.jpg',
                'activa' => 0
            ],
        ]);
    }
}
