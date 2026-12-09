<?php

namespace Database\Seeders;

use App\Models\Podcast;
use Illuminate\Database\Seeder;

class PodcastSeeder extends Seeder
{
    public function run(): void
    {
        $podcasts = [
            [
                'name' => 'Aurora: Conversas Fundamentais',
                'slug' => 'conversas-fundamentais',
                'description' => 'Diálogos profundos sobre ideias, cultura e aquilo que move o mundo.',
            ],
            [
                'name' => 'Aurora: Negócios & Criatividade',
                'slug' => 'negocios-criatividade',
                'description' => 'Processos criativos, estratégia e histórias por trás de projetos relevantes.',
            ],
            [
                'name' => 'Aurora: Cultura & Sociedade',
                'slug' => 'cultura-sociedade',
                'description' => 'Uma leitura atenta do presente através da arte, sociedade e comportamento.',
            ],
        ];

        Podcast::query()
            ->whereNotIn('slug', array_column($podcasts, 'slug'))
            ->delete();

        foreach ($podcasts as $podcast) {
            Podcast::updateOrCreate(
                ['slug' => $podcast['slug']],
                $podcast
            );
        }
    }
}
