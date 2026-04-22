<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Limpia la caché de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permisos
        $permisos = [
            'ver documentos',
            'ver mejoras',
            'ver usuarios',
            'ver jugadores',
            'ver equipos',
            'ver horarios',
            'ver imágenes',
            'ver partidos',
            'ver inicio',
        ];

        // Crea los permisos
        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso]);
        }

        // Asignar todos los permisos al rol "admin"
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->syncPermissions(Permission::all());
        }

        // Asignar solo los permisos específicos a Ángel
        $angel = User::where('email', 'angel@ejemplo.com')->first(); // CAMBIA ESTE CORREO

        if ($angel) {
            // Remover todos los roles y permisos actuales
            $angel->syncRoles([]);
            $angel->syncPermissions([]);

            // Asignar solo los dos permisos
            $angel->givePermissionTo(['ver documentos', 'ver mejoras']);
        }
    }
}
