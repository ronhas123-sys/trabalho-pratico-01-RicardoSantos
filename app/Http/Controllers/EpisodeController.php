<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\Podcast;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class EpisodeController extends Controller
{
    public function index(Request $request, bool $savedOnly = false): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'podcast' => ['nullable', 'exists:podcasts,slug'],
            'duracao' => ['nullable', 'in:curta,media,longa'],
            'ordenar' => ['nullable', 'in:recentes,titulo'],
        ]);

        $search = trim($filters['q'] ?? '');
        $selectedPodcast = $filters['podcast'] ?? '';
        $duration = $filters['duracao'] ?? '';
        $sortOrder = $filters['ordenar'] ?? 'recentes';
        $query = Episode::with('podcast');

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($selectedPodcast !== '') {
            $query->whereHas('podcast', fn ($query) => $query->where('slug', $selectedPodcast));
        }

        if ($sortOrder === 'titulo') {
            $query->orderBy('name');
        } else {
            $query->orderByDesc('published_at')->orderByDesc('id');
        }

        $episodes = $query->get();

        if ($duration !== '') {
            $episodes = $episodes->filter(function (Episode $episode) use ($duration) {
                $minutes = (int) preg_replace('/[^0-9]/', '', $episode->size);

                return match ($duration) {
                    'curta' => $minutes < 40,
                    'media' => $minutes >= 40 && $minutes <= 50,
                    'longa' => $minutes > 50,
                    default => true,
                };
            })->values();
        }

        $podcasts = Podcast::withCount('episodes')->orderBy('name')->get();

        return view('episodes.index', compact('episodes', 'podcasts', 'search', 'selectedPodcast', 'duration', 'sortOrder', 'savedOnly'));
    }

    public function saved(Request $request): View
    {
        return $this->index($request, true);
    }

    public function show(Episode $episode): View
    {
        $episode->load('podcast');
        $relatedEpisodes = Episode::with('podcast')
            ->where('podcast_id', $episode->podcast_id)
            ->where('id', '!=', $episode->id)
            ->take(3)
            ->get();

        return view('episodes.show', compact('episode', 'relatedEpisodes'));
    }
}
