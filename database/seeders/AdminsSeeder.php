<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
        {
            $user = User::firstOrCreate(
        ['email' => 'presidente@cbtorcal.es'], // condición de existencia
        [
            'name' => 'Presidente',
            'password' => Hash::make('Precbt12#'),
            'rol' => 'junta',
        ]
    );
    $user->assignRole('junta');
    
    $user = User::firstOrCreate(
        ['email' => 'vicepresidente@cbtorcal.es'],
        [
            'name' => 'Vicepresidente',
            'password' => Hash::make('VPrecbt12#'),
            'rol' => 'junta',
        ]
    );
    $user->assignRole('junta');

        
    }
}
