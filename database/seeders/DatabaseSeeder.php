<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuarios de prueba
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@example.com',
        ]);

        User::factory()->create([
            'name' => 'Usuario',
            'email' => 'usuario@example.com',
        ]);

        // Ejecutar los seeders de categorías y estados
        $this->call([
            TicketCategorySeeder::class,
            TicketStatusSeeder::class,
            RolesAndPermissionsSeeder::class,
        ]);
    }
}
