<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Hardware',
                'description' => 'Problemas relacionados con equipos físicos',
                'color' => '#e3342f'
            ],
            [
                'name' => 'Software',
                'description' => 'Problemas relacionados con programas y aplicaciones',
                'color' => '#3490dc'
            ],
            [
                'name' => 'Red',
                'description' => 'Problemas de conectividad y redes',
                'color' => '#38c172'
            ],
            [
                'name' => 'Seguridad',
                'description' => 'Problemas relacionados con la seguridad informática',
                'color' => '#ffed4a'
            ],
            [
                'name' => 'Otros',
                'description' => 'Otros tipos de problemas',
                'color' => '#6c757d'
            ]
        ];

        foreach ($categories as $category) {
            \App\Models\TicketCategory::create($category);
        }
    }
}
