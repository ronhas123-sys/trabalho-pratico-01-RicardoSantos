<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use Illuminate\Contracts\View\View;

class PlaylistController extends Controller
{
    public function index(): View
    {
        $episodes = Episode::with('podcast')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Episode $episode) => [
                'id' => (string) $episode->id,
                'title' => $episode->name,
                'url' => route('episodes.show', $episode),
                'cover' => asset($episode->cover_image ?: 'images/podcast/hero-studio.jpg'),
                'podcast' => $episode->podcast->name,
                'duration' => $episode->size,
                'audioUrl' => $episode->audio_source_url,
            ])
            ->values();

        return view('episodes.playlists', compact('episodes'));
    }
}
