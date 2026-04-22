<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class JuntaUserSeeder extends Seeder
{


    public function run(): void
    {
        $user = User::create([
        'name' => 'Javi Dominguez Vicepresidente',
        'email' => 'fjdomiv@gmail.com',
        'password' => bcrypt('javi1234'),
        ]);
        
        $user->assignRole('junta');


        $user = User::create([
        'name' => 'Junta General',
        'email' => 'clubbaloncestotorcal@gmail.com',
        'password' => bcrypt('12341234'),
        ]);
        
        $user->assignRole('junta');
    
    }
}
