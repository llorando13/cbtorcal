<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EntrenadoresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'Antonio Entrenador',
            'email' => 'aantoniomartinez1303@gmail.com',
            'password' => Hash::make('12341234'),
            'rol' => 'entrenador',

        ]);
        $user->assignRole('entrenador');

    }
}
