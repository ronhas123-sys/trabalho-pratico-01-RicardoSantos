<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\Podcast;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $podcasts = Podcast::withCount('episodes')
            ->with(['episodes' => fn ($query) => $query
                ->select('id', 'podcast_id', 'cover_image')
                ->orderBy('id')])
            ->get();
        $spotlightEpisode = Episode::with('podcast')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->first();
        $releaseQuery = Episode::with('podcast');

        if ($spotlightEpisode) {
            $releaseQuery->where('id', '!=', $spotlightEpisode->id);
        }

        $releaseEpisodes = $releaseQuery
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();
        $excludedIds = $releaseEpisodes->modelKeys();

        if ($spotlightEpisode) {
            $excludedIds[] = $spotlightEpisode->id;
        }

        $featuredEpisodes = Episode::with('podcast')
            ->whereNotIn('id', $excludedIds)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(4)
            ->get();
        $episodesCount = Episode::count();
        $totalMinutes = Episode::all()->sum(fn (Episode $episode) => (int) $episode->size);

        return view('home', compact('podcasts', 'spotlightEpisode', 'releaseEpisodes', 'featuredEpisodes', 'episodesCount', 'totalMinutes'));
    }

    public function about(): View
    {
        $podcastsCount = Podcast::count();
        $episodesCount = Episode::count();

        return view('about', compact('podcastsCount', 'episodesCount'));
    }
}
