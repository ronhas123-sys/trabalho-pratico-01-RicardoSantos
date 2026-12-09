<?php

namespace Tests\Feature;

use App\Models\Episode;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_seeded_episodes_have_local_cover_images(): void
    {
        $this->seed(DatabaseSeeder::class);

        $episodes = Episode::all();

        $this->assertCount(24, $episodes);

        foreach ($episodes as $episode) {
            $this->assertNotEmpty($episode->cover_image);
            $this->assertFileExists(public_path($episode->cover_image));
        }
    }

    public function test_seeded_episodes_have_editorial_metadata_without_fabricated_media(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (Episode::all() as $episode) {
            $this->assertNotEmpty($episode->host_name);
            $this->assertNotNull($episode->published_at);
            $this->assertNotEmpty($episode->topics);
            $this->assertNotEmpty($episode->highlights);
            $this->assertNull($episode->audio_url);
            $this->assertNull($episode->transcript);
        }
    }

    public function test_episode_archive_can_search_and_filter_by_podcast(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('episodes.index', [
            'q' => 'ouvir',
            'podcast' => 'conversas-fundamentais',
        ]));

        $response->assertOk()
            ->assertSeeText('A arte de ouvir melhor')
            ->assertDontSeeText('Construir marcas com significado');
    }

    public function test_episode_archive_can_filter_by_duration(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('episodes.index', ['duracao' => 'curta']))
            ->assertOk()
            ->assertSeeText('A arte de ouvir melhor')
            ->assertDontSeeText('O poder das perguntas certas');
    }

    public function test_podcast_page_lists_its_episodes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('podcasts.show', 'conversas-fundamentais'))
            ->assertOk()
            ->assertSeeText('Aurora: Conversas Fundamentais')
            ->assertSeeText('O poder das perguntas certas');
    }

    public function test_saved_episodes_page_is_available(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('episodes.saved'))
            ->assertOk()
            ->assertSeeText('Minha Lista');
    }

    public function test_episode_details_show_metadata_and_do_not_fake_audio_or_a_transcript(): void
    {
        $this->seed(DatabaseSeeder::class);
        $episode = Episode::where('slug', 'novas-formas-de-pertencer')->firstOrFail();

        $this->get(route('episodes.show', $episode))
            ->assertOk()
            ->assertSeeText('Equipa Aurora')
            ->assertSeeText('Sobre este episódio')
            ->assertSeeText('Apontamentos editoriais baseados na sinopse, não uma transcrição.')
            ->assertSeeText('Ainda não existe uma transcrição para este episódio.')
            ->assertSeeText('Áudio em preparação')
            ->assertDontSee('data-player-episode', false);
    }

    public function test_playlist_page_is_available_with_a_catalog_for_local_playlists(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('playlists.index'))
            ->assertOk()
            ->assertSeeText('Playlists')
            ->assertSeeText('apenas neste dispositivo e navegador')
            ->assertSee('data-episode-library', false)
            ->assertSee('O poder das perguntas certas', false);
    }

    public function test_player_controls_are_enabled_only_for_an_episode_with_an_audio_source(): void
    {
        $this->seed(DatabaseSeeder::class);
        $episode = Episode::where('slug', 'novas-formas-de-pertencer')->firstOrFail();
        $episode->update(['audio_url' => 'https://media.example.test/aurora/episode.mp3']);

        $this->get(route('episodes.show', $episode))
            ->assertOk()
            ->assertSee('data-player-episode', false)
            ->assertSee('https://media.example.test/aurora/episode.mp3', false)
            ->assertDontSee('Áudio em preparação');
    }

    public function test_episode_page_renders_a_provided_transcript_as_text(): void
    {
        $this->seed(DatabaseSeeder::class);
        $episode = Episode::where('slug', 'novas-formas-de-pertencer')->firstOrFail();
        $episode->update(['transcript' => "Uma conversa começa com uma pergunta.\nA escuta muda a perspetiva."]);

        $this->get(route('episodes.show', $episode))
            ->assertOk()
            ->assertSeeText('Transcrição')
            ->assertSeeText('Uma conversa começa com uma pergunta.')
            ->assertSeeText('A escuta muda a perspetiva.')
            ->assertDontSee('Ainda não existe uma transcrição para este episódio.');
    }
}
