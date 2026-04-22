<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     

    public function run()
    {
        
        // Desactivar temporalmente la verificación de claves foráneas
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Vaciar la tabla (elimina todos los registros y reinicia el autoincremento)
        DB::table('users')->truncate();

        // Reactivar las restricciones de claves foráneas
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        
        $user = User::create([
            'name' => 'Antonio Crack',
            'email' => 'admin@example.com',
            'password' => Hash::make('12341234'),
            'rol' => 'entrenador',

        ]);
        $user->assignRole('entrenador');

        $user = User::create([
            'name' => 'Antonio Family',
            'email' => 'family@example.com',
            'password' => Hash::make('12341234'),
            'rol' => 'familiar',
            'equipo_id' => 13

        ]);
        $user->assignRole('familiar');
        

        
    }

}
