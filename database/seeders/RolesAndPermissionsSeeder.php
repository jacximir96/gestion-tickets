<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Resetear roles y permisos en caché
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos para tickets
        $ticketPermissions = [
            'ver tickets',
            'crear tickets',
            'editar tickets',
            'eliminar tickets',
            'asignar tickets',
            'cambiar estado tickets',
        ];

        foreach ($ticketPermissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Crear permisos para comentarios
        $commentPermissions = [
            'ver comentarios',
            'crear comentarios',
            'editar comentarios',
            'eliminar comentarios',
            'mencionar usuarios',
        ];

        foreach ($commentPermissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Crear permisos para usuarios
        $userPermissions = [
            'ver usuarios',
            'crear usuarios',
            'editar usuarios',
            'eliminar usuarios',
            'asignar roles',
        ];

        foreach ($userPermissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Crear roles y asignar permisos
        $adminRole = Role::create(['name' => 'administrador']);
        $adminRole->givePermissionTo(Permission::all());

        $supervisorRole = Role::create(['name' => 'supervisor']);
        $supervisorRole->givePermissionTo([
            'ver tickets', 'crear tickets', 'editar tickets', 'asignar tickets', 'cambiar estado tickets',
            'ver comentarios', 'crear comentarios', 'editar comentarios', 'mencionar usuarios',
            'ver usuarios'
        ]);

        $tecnicoRole = Role::create(['name' => 'tecnico']);
        $tecnicoRole->givePermissionTo([
            'ver tickets', 'editar tickets', 'cambiar estado tickets',
            'ver comentarios', 'crear comentarios', 'mencionar usuarios'
        ]);

        $usuarioRole = Role::create(['name' => 'usuario']);
        $usuarioRole->givePermissionTo([
            'ver tickets', 'crear tickets',
            'ver comentarios', 'crear comentarios'
        ]);

        // Asignar rol de administrador al usuario admin
        $admin = User::where('email', 'admin@example.com')->first();
        if ($admin) {
            $admin->assignRole('administrador');
        }

        // Crear un usuario administrador si no existe
        if (!$admin) {
            $admin = User::create([
                'name' => 'Administrador',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
            ]);
            $admin->assignRole('administrador');
        }

        // Asignar rol de usuario a los demás usuarios
        $users = User::where('email', '!=', 'admin@example.com')->get();
        foreach ($users as $user) {
            $user->assignRole('usuario');
        }
    }
}