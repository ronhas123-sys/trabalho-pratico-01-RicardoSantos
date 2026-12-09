<?php

namespace Database\Seeders;

use App\Models\Episode;
use App\Models\Podcast;
use Illuminate\Database\Seeder;

class EpisodeSeeder extends Seeder
{
    public function run(): void
    {
        $conversas = Podcast::where('slug', 'conversas-fundamentais')->first();
        $negocios = Podcast::where('slug', 'negocios-criatividade')->first();
        $cultura = Podcast::where('slug', 'cultura-sociedade')->first();

        $episodes = [
            [
                'podcast_id' => $conversas->id,
                'name' => 'O poder das perguntas certas',
                'slug' => 'o-poder-das-perguntas-certas',
                'price' => 0,
                'size' => '48 min',
                'description' => 'Uma conversa sobre curiosidade, escuta ativa e a arte de fazer perguntas que mudam perspetivas.',
                'cover_image' => 'images/podcast/episode-questions.jpg',
            ],
            [
                'podcast_id' => $conversas->id,
                'name' => 'Viver com intenção',
                'slug' => 'viver-com-intencao',
                'price' => 0,
                'size' => '56 min',
                'description' => 'Como transformar decisões quotidianas em escolhas conscientes sem abandonar a espontaneidade.',
                'cover_image' => 'images/podcast/episode-intention.jpg',
            ],
            [
                'podcast_id' => $conversas->id,
                'name' => 'Silêncio, presença e atenção',
                'slug' => 'silencio-presenca-atencao',
                'price' => 0,
                'size' => '42 min',
                'description' => 'Uma reflexão sobre o silêncio como ferramenta de foco, criatividade e ligação humana.',
                'cover_image' => 'images/podcast/episode-silence.jpg',
            ],
            [
                'podcast_id' => $conversas->id,
                'name' => 'A arte de ouvir melhor',
                'slug' => 'a-arte-de-ouvir-melhor',
                'price' => 0,
                'size' => '37 min',
                'description' => 'Escutar sem preparar a resposta: uma conversa sobre presença, empatia e relações mais honestas.',
                'cover_image' => 'images/podcast/episode-listening.jpg',
            ],
            [
                'podcast_id' => $conversas->id,
                'name' => 'A coragem de mudar de ideias',
                'slug' => 'coragem-de-mudar-de-ideias',
                'price' => 0,
                'size' => '52 min',
                'description' => 'Porque é que rever aquilo em que acreditamos pode ser um sinal de força, não de fraqueza.',
                'cover_image' => 'images/podcast/episode-change.jpg',
            ],
            [
                'podcast_id' => $conversas->id,
                'name' => 'O que nos aproxima',
                'slug' => 'o-que-nos-aproxima',
                'price' => 0,
                'size' => '45 min',
                'description' => 'Pequenos gestos, histórias partilhadas e os pontos de encontro que temos em comum.',
                'cover_image' => 'images/podcast/episode-connection.jpg',
            ],
            [
                'podcast_id' => $conversas->id,
                'name' => 'Recuperar o tempo da atenção',
                'slug' => 'recuperar-tempo-da-atencao',
                'price' => 0,
                'size' => '41 min',
                'description' => 'Como proteger a concentração e voltar a estar inteiro nas coisas que realmente importam.',
                'cover_image' => 'images/podcast/episode-attention.jpg',
            ],
            [
                'podcast_id' => $conversas->id,
                'name' => 'Uma vida menos automática',
                'slug' => 'uma-vida-menos-automatica',
                'price' => 0,
                'size' => '49 min',
                'description' => 'Um convite a questionar rotinas, escolhas e os caminhos que seguimos sem dar por isso.',
                'cover_image' => 'images/podcast/episode-choices.jpg',
            ],
            [
                'podcast_id' => $negocios->id,
                'name' => 'Construir marcas com significado',
                'slug' => 'construir-marcas-com-significado',
                'price' => 0,
                'size' => '51 min',
                'description' => 'Estratégia, identidade e consistência na criação de marcas que continuam relevantes.',
                'cover_image' => 'images/podcast/episode-brands.jpg',
            ],
            [
                'podcast_id' => $negocios->id,
                'name' => 'Criatividade como disciplina',
                'slug' => 'criatividade-como-disciplina',
                'price' => 0,
                'size' => '46 min',
                'description' => 'Métodos práticos para desenvolver ideias consistentes e manter o trabalho criativo em movimento.',
                'cover_image' => 'images/podcast/episode-creativity.jpg',
            ],
            [
                'podcast_id' => $negocios->id,
                'name' => 'A escala certa',
                'slug' => 'a-escala-certa',
                'price' => 0,
                'size' => '39 min',
                'description' => 'Quando crescer, como crescer e porquê preservar a essência enquanto um projeto ganha dimensão.',
                'cover_image' => 'images/podcast/episode-scale.jpg',
            ],
            [
                'podcast_id' => $negocios->id,
                'name' => 'De uma ideia a algo real',
                'slug' => 'de-uma-ideia-a-algo-real',
                'price' => 0,
                'size' => '47 min',
                'description' => 'O trabalho, as dúvidas e os primeiros passos por trás de projetos que saíram do papel.',
                'cover_image' => 'images/podcast/episode-ideas.jpg',
            ],
            [
                'podcast_id' => $negocios->id,
                'name' => 'Empreender com propósito',
                'slug' => 'empreender-com-proposito',
                'price' => 0,
                'size' => '58 min',
                'description' => 'Criar um negócio sustentável sem perder de vista as pessoas e os valores que o inspiraram.',
                'cover_image' => 'images/podcast/episode-purpose.jpg',
            ],
            [
                'podcast_id' => $negocios->id,
                'name' => 'O lado invisível de empreender',
                'slug' => 'lado-invisivel-de-empreender',
                'price' => 0,
                'size' => '43 min',
                'description' => 'Decisões difíceis, incerteza e resiliência: a parte menos visível de construir algo próprio.',
                'cover_image' => 'images/podcast/episode-entrepreneurship.jpg',
            ],
            [
                'podcast_id' => $negocios->id,
                'name' => 'Equipas que criam futuro',
                'slug' => 'equipas-que-criam-futuro',
                'price' => 0,
                'size' => '50 min',
                'description' => 'Confiança, colaboração e espaço para experimentar em equipas onde as boas ideias crescem.',
                'cover_image' => 'images/podcast/episode-teams.jpg',
            ],
            [
                'podcast_id' => $negocios->id,
                'name' => 'Recomeçar sem começar do zero',
                'slug' => 'recomecar-sem-comecar-do-zero',
                'price' => 0,
                'size' => '40 min',
                'description' => 'Transformar uma mudança de rumo em oportunidade, levando connosco o que já aprendemos.',
                'cover_image' => 'images/podcast/episode-restart.jpg',
            ],
            [
                'podcast_id' => $cultura->id,
                'name' => 'A cultura em movimento',
                'slug' => 'a-cultura-em-movimento',
                'price' => 0,
                'size' => '54 min',
                'description' => 'Como tendências, novas formas de expressão e memória coletiva redesenham a cultura contemporânea.',
                'cover_image' => 'images/podcast/episode-culture.jpg',
            ],
            [
                'podcast_id' => $cultura->id,
                'name' => 'O futuro da experiência',
                'slug' => 'o-futuro-da-experiencia',
                'price' => 0,
                'size' => '44 min',
                'description' => 'Tecnologia, arte e sociedade numa conversa sobre aquilo que torna uma experiência realmente memorável.',
                'cover_image' => 'images/podcast/episode-experience.jpg',
            ],
            [
                'podcast_id' => $cultura->id,
                'name' => 'A cidade também conta histórias',
                'slug' => 'cidade-tambem-conta-historias',
                'price' => 0,
                'size' => '46 min',
                'description' => 'O que os bairros, os edifícios e as pessoas revelam sobre a identidade de uma cidade.',
                'cover_image' => 'images/podcast/episode-city.jpg',
            ],
            [
                'podcast_id' => $cultura->id,
                'name' => 'Música, memória e identidade',
                'slug' => 'musica-memoria-e-identidade',
                'price' => 0,
                'size' => '53 min',
                'description' => 'As canções que nos acompanham e a forma como a música guarda histórias de uma geração.',
                'cover_image' => 'images/podcast/episode-music-memory.jpg',
            ],
            [
                'podcast_id' => $cultura->id,
                'name' => 'Quem decide o que é arte?',
                'slug' => 'quem-decide-o-que-e-arte',
                'price' => 0,
                'size' => '42 min',
                'description' => 'Uma conversa sobre criação, liberdade e as fronteiras em constante mudança da arte.',
                'cover_image' => 'images/podcast/episode-art.jpg',
            ],
            [
                'podcast_id' => $cultura->id,
                'name' => 'A internet mudou a conversa',
                'slug' => 'internet-mudou-a-conversa',
                'price' => 0,
                'size' => '49 min',
                'description' => 'Como as plataformas digitais transformaram a cultura, a atenção e a forma como nos relacionamos.',
                'cover_image' => 'images/podcast/episode-internet.jpg',
            ],
            [
                'podcast_id' => $cultura->id,
                'name' => 'O futuro da criatividade',
                'slug' => 'o-futuro-da-criatividade',
                'price' => 0,
                'size' => '45 min',
                'description' => 'Novas ferramentas, novas perguntas e o que continua a tornar a criatividade humana.',
                'cover_image' => 'images/podcast/episode-future.jpg',
            ],
            [
                'podcast_id' => $cultura->id,
                'name' => 'Novas formas de pertencer',
                'slug' => 'novas-formas-de-pertencer',
                'price' => 0,
                'size' => '51 min',
                'description' => 'Comunidades, identidade e os laços que construímos num mundo em constante mudança.',
                'cover_image' => 'images/podcast/episode-belonging.jpg',
            ],
        ];

        $topicsByPodcast = [
            $conversas->id => ['Escuta ativa', 'Reflexão', 'Vida quotidiana'],
            $negocios->id => ['Criatividade', 'Estratégia', 'Projetos'],
            $cultura->id => ['Cultura', 'Sociedade', 'Mudança'],
        ];

        foreach ($episodes as $index => &$episode) {
            $episode['host_name'] = 'Equipa Aurora';
            $episode['published_at'] = now()->subWeeks(count($episodes) - $index - 1)->toDateString();
            $episode['topics'] = $topicsByPodcast[$episode['podcast_id']];
            $episode['highlights'] = [
                'Questão central: '.$episode['name'].'.',
                'Ponto de partida: '.$episode['description'],
                'Para refletir: que pequena mudança podes experimentar no teu dia a dia?',
            ];
        }
        unset($episode);

        Episode::query()
            ->whereNotIn('slug', array_column($episodes, 'slug'))
            ->delete();

        foreach ($episodes as $episode) {
            Episode::updateOrCreate(
                ['slug' => $episode['slug']],
                $episode
            );
        }
    }
}
