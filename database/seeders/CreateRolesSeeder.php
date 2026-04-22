<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class CreateRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Crear roles
         Role::create(['name' => 'admin']);
         Role::create(['name' => 'entrenador']);
         Role::create(['name' => 'familiar']);
         Role::create(['name' => 'angel']);
         Role::create(['name'=> 'junta']);
    }
}
