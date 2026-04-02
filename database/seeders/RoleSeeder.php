<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // firstOrCreate evita el error si ya existen
        Role::firstOrCreate(['name' => 'admin',   'guard_name' => 'api']);
        Role::firstOrCreate(['name' => 'soporte', 'guard_name' => 'api']);
        Role::firstOrCreate(['name' => 'usuario', 'guard_name' => 'api']);

        // Crear admin solo si no existe
        $user = User::firstOrCreate(
            ['email' => 'admin@helpdesk.com'],
            [
                'name'     => 'Admin Principal',
                'password' => Hash::make('password'),
            ]
        );

        $user->syncRoles(['admin']);
    }
}
