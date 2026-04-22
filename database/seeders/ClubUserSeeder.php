<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class ClubUserSeeder extends Seeder
{
    public function run()
    {
        // Crear el rol si no existe
        $role = Role::firstOrCreate(['name' => 'club']);

        // Crear el usuario
        $user = User::firstOrCreate(
            ['email' => 'clubbaloncestotorcal@gmail.com'], // Identificador único
            [
                'name' => 'Usuario Club',
                'password' => bcrypt('Ilucurro12#'),
            ]
        );

        // Asignar el rol
        $user->assignRole($role);
    }
}
