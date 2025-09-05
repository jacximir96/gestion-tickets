<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            [
                'name' => 'Abierto',
                'color' => '#3490dc',
                'is_closed' => false
            ],
            [
                'name' => 'En Progreso',
                'color' => '#f6993f',
                'is_closed' => false
            ],
            [
                'name' => 'En Espera',
                'color' => '#ffed4a',
                'is_closed' => false
            ],
            [
                'name' => 'Resuelto',
                'color' => '#38c172',
                'is_closed' => true
            ],
            [
                'name' => 'Cerrado',
                'color' => '#6c757d',
                'is_closed' => true
            ]
        ];

        foreach ($statuses as $status) {
            \App\Models\TicketStatus::create($status);
        }
    }
}
