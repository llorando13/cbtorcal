<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HorariosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('horarios')->truncate();

        
        DB::table('horarios')->insert([
            [
                'dia' => 'Lunes',
                'hora_entrada' => '16:00',
                'hora_salida' => '17:00',
                'equipo_id' => 14
            ],
            [
                'dia' => 'Miercoles',
                'hora_entrada' => '16:00',
                'hora_salida' => '17:00',
                'equipo_id' => 14
            ],
            [
                'dia' => 'Viernes',
                'hora_entrada' => '16:00',
                'hora_salida' => '17:00',
                'equipo_id' => 14
            ],
            
            //Premini
            [
                'dia' => 'Lunes',
                'hora_entrada' => '17:00',
                'hora_salida' => '18:30',
                'equipo_id' => 13
            ],
            [
                'dia' => 'Martes',
                'hora_entrada' => '17:00',
                'hora_salida' => '18:30',
                'equipo_id' => 13
            ],
            [
                'dia' => 'Jueves',
                'hora_entrada' => '17:00',
                'hora_salida' => '18:00',
                'equipo_id' => 13
            ],
            
            //Mini1
            [
                'dia' => 'Lunes',
                'hora_entrada' => '16:00',
                'hora_salida' => '17:00',
                'equipo_id' => 12
            ],
            [
                'dia' => 'Martes',
                'hora_entrada' => '17:00',
                'hora_salida' => '18:30',
                'equipo_id' => 12
            ],
            [
                'dia' => 'Viernes',
                'hora_entrada' => '16:00',
                'hora_salida' => '17:15',
                'equipo_id' => 12
            ],
            
            
            //mini2
            [
                'dia' => 'Lunes',
                'hora_entrada' => '17:30',
                'hora_salida' => '19:00',
                'equipo_id' => 11
            ],
            [
                'dia' => 'Martes',
                'hora_entrada' => '17:00',
                'hora_salida' => '18:30',
                'equipo_id' => 11
            ],
            [
                'dia' => 'Viernes',
                'hora_entrada' => '16:30',
                'hora_salida' => '18:00',
                'equipo_id' => 11
            ],
            
            //Infantil 1
            [
                'dia' => 'Lunes',
                'hora_entrada' => '18:30',
                'hora_salida' => '20:00',
                'equipo_id' => 10
            ],
            [
                'dia' => 'Miercoles',
                'hora_entrada' => '18:30',
                'hora_salida' => '20:00',
                'equipo_id' => 10
            ],
            [
                'dia' => 'Jueves',
                'hora_entrada' => '18:30',
                'hora_salida' => '20:00',
                'equipo_id' => 10
            ],
            
            //Infantil 2
            [
                'dia' => 'Lunes',
                'hora_entrada' => '17:00',
                'hora_salida' => '18:30',
                'equipo_id' => 9
            ],
            [
                'dia' => 'Martes',
                'hora_entrada' => '17:00',
                'hora_salida' => '18:30',
                'equipo_id' => 9
            ],[
                'dia' => 'Jueves',
                'hora_entrada' => '17:00',
                'hora_salida' => '18:30',
                'equipo_id' => 9
            ],
            //Cadete 1
            [
                'dia' => 'Lunes',
                'hora_entrada' => '18:30',
                'hora_salida' => '20:00',
                'equipo_id' => 9
            ],
            //Cadete 1
            [
                'dia' => 'Lunes',
                'hora_entrada' => '18:30',
                'hora_salida' => '20:00',
                'equipo_id' => 6
            ],
            [
                'dia' => 'Miercoles',
                'hora_entrada' => '18:30',
                'hora_salida' => '20:00',
                'equipo_id' => 6
            ],
            [
                'dia' => 'Viernes',
                'hora_entrada' => '18:30',
                'hora_salida' => '20:00',
                'equipo_id' => 6
            ],
            //Cadete 2
            [
                'dia' => 'Lunes',
                'hora_entrada' => '19:00',
                'hora_salida' => '20:30',
                'equipo_id' => 7
            ],
            [
                'dia' => 'Martes',
                'hora_entrada' => '18:30',
                'hora_salida' => '20:00',
                'equipo_id' => 7
            ],[
                'dia' => 'Jueves',
                'hora_entrada' => '17:00',
                'hora_salida' => '18:30',
                'equipo_id' => 7
            ],
            //Cadete Femenino
            [
                'dia' => 'Lunes',
                'hora_entrada' => '17:00',
                'hora_salida' => '18:30',
                'equipo_id' => 5
            ],
            [
                'dia' => 'Martes',
                'hora_entrada' => '17:00',
                'hora_salida' => '18:30',
                'equipo_id' => 5
            ],[
                'dia' => 'Jueves',
                'hora_entrada' => '17:00',
                'hora_salida' => '18:30',
                'equipo_id' => 5
            ],
        ]);
    }
}
