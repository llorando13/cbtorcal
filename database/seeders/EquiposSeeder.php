<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EquiposSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Desactivar temporalmente la verificación de claves foráneas
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Vaciar la tabla (elimina todos los registros y reinicia el autoincremento)
        DB::table('equipos')->truncate();

        // Reactivar las restricciones de claves foráneas
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $localizacion = 'https://www.google.es/maps/place/Pabell%C3%B3n+Municipal+Agust%C3%ADn+Rodr%C3%ADguez/@37.020425,-4.5756209,17z/data=!4m6!3m5!1s0xd7290176737bb8d:0xf07121c0f71caba0!8m2!3d37.020477!4d-4.5731161!16s%2Fg%2F11cmbp3y_q';

        DB::table('equipos')->insert([
            [
                'nombre_equipo' => 'Fertinagro CB Torcal Senior Masculino',
                'categoria' => 'seniormasculino',
                'localizacion' => $localizacion,
                'ruta_logo' => './public/css/img/equipos/torcal.png',
                'apodo' => 'Senior Masculino',
                'tipo' => 1,
            ],
            [
                'nombre_equipo' => 'Fertinagro CB Torcal Junior Femenino',
                'categoria' => 'juniorfemenino',
                'localizacion' => $localizacion,
                'ruta_logo' => './public/css/img/equipos/torcal.png',
                'apodo' => 'Junior Femenino',
                'tipo' => 1,
            ],
            [
                'nombre_equipo' => 'Fertinagro CB Torcal Junior Morado',
                'categoria' => 'juniormasculino',
                'localizacion' => $localizacion,
                'ruta_logo' => './public/css/img/equipos/torcal.png',
                'apodo' => 'Junior Masculino Morado',
                'tipo' => 1,
            ],
            [
                'nombre_equipo' => 'Fertinagro CB Torcal Junior Blanco',
                'categoria' => 'juniormasculino',
                'localizacion' => $localizacion,
                'ruta_logo' => './public/css/img/equipos/torcal.png',
                'apodo' => 'Junior Masculino Blanco',
                'tipo' => 1,
            ],
            [
                'nombre_equipo' => 'Fertinagro CB Torcal Cadete Femenino',
                'categoria' => 'cadetefemenino',
                'localizacion' => $localizacion,
                'ruta_logo' => './public/css/img/equipos/torcal.png',
                'apodo' => 'Cadete Femenino',
                'tipo' => 1,
            ],
            [
                'nombre_equipo' => 'Fertinagro CB Torcal Cadete Blanco',
                'categoria' => 'cadetemasculino',
                'localizacion' => $localizacion,
                'ruta_logo' => './public/css/img/equipos/torcal.png',
                'apodo' => 'Cadete Masculino Blanco',
                'tipo' => 1,
            ],
            [
                'nombre_equipo' => 'Fertinagro CB Torcal Cadete Morado',
                'categoria' => 'cadetemasculino',
                'localizacion' => $localizacion,
                'ruta_logo' => './public/css/img/equipos/torcal.png',
                'apodo' => 'Cadete Masculino Morado',
                'tipo' => 1,
            ],
            [
                'nombre_equipo' => 'Fertinagro CB Torcal Infantil Femenino',
                'categoria' => 'infantilfemenino',
                'localizacion' => $localizacion,
                'ruta_logo' => './public/css/img/equipos/torcal.png',
                'apodo' => 'Infantil Femenino',
                'tipo' => 1,
            ],
            [
                'nombre_equipo' => 'Fertinagro CB Torcal Infantil Masculino Blanco',
                'categoria' => 'infantilmasculino',
                'localizacion' => $localizacion,
                'ruta_logo' => './public/css/img/equipos/torcal.png',
                'apodo' => 'Infantil Masculino Blanco',
                'tipo' => 1,
            ],
            [
                'nombre_equipo' => 'Fertinagro CB Torcal Infantil Masculino Morado',
                'categoria' => 'infantilmasculino',
                'localizacion' => $localizacion,
                'ruta_logo' => './public/css/img/equipos/torcal.png',
                'apodo' => 'Infantil Masculino Morado',
                'tipo' => 1,
            ],
            [
                'nombre_equipo' => 'Fertinagro CB Torcal Mini 2º',
                'categoria' => 'mini2',
                'localizacion' => $localizacion,
                'ruta_logo' => './public/css/img/equipos/torcal.png',
                'apodo' => 'Mini 2º',
                'tipo' => 1,
            ],
            [
                'nombre_equipo' => 'Fertinagro CB Torcal Mini 1º',
                'categoria' => 'mini1',
                'localizacion' => $localizacion,
                'ruta_logo' => './public/css/img/equipos/torcal.png',
                'apodo' => 'Mini 1º',
                'tipo' => 1,
            ],
            [
                'nombre_equipo' => 'Fertinagro CB Torcal Premini 2',
                'categoria' => 'premini2',
                'localizacion' => $localizacion,
                'ruta_logo' => './public/css/img/equipos/torcal.png',
                'apodo' => 'Premini2',
                'tipo' => 1,
            ],
            [
                'nombre_equipo' => 'Fertinagro CB Torcal Premini 1',
                'categoria' => 'premini1',
                'localizacion' => $localizacion,
                'ruta_logo' => './public/css/img/equipos/torcal.png',
                'apodo' => 'Premini1',
                'tipo' => 1,
            ],
            [
                'nombre_equipo' => 'Fertinagro CB Torcal Baby 1º',
                'categoria' => 'baby',
                'localizacion' => $localizacion,
                'ruta_logo' => './public/css/img/equipos/torcal.png',
                'apodo' => 'Baby',
                'tipo' => 1,
            ],
        ]);
    }
}
