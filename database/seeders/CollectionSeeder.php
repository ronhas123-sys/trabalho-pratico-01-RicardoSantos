<?php

namespace Database\Seeders;

use App\Models\Collection;
use Illuminate\Database\Seeder;

class CollectionSeeder extends Seeder
{
    public function run(): void
    {
        $collections = [
            [
                'name' => 'Conversas Fundamentais',
                'slug' => 'conversas-fundamentais',
                'description' => 'Diálogos profundos sobre ideias, cultura e aquilo que move o mundo.',
            ],
            [
                'name' => 'Negócios & Criatividade',
                'slug' => 'negocios-criatividade',
                'description' => 'Processos criativos, estratégia e histórias por trás de projetos relevantes.',
            ],
            [
                'name' => 'Cultura & Sociedade',
                'slug' => 'cultura-sociedade',
                'description' => 'Uma leitura atenta do presente através da arte, sociedade e comportamento.',
            ],
        ];

        Collection::query()
            ->whereNotIn('slug', array_column($collections, 'slug'))
            ->delete();

        foreach ($collections as $collection) {
            Collection::updateOrCreate(
                ['slug' => $collection['slug']],
                $collection
            );
        }
    }
}
