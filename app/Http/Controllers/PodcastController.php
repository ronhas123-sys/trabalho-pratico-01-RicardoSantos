<?php

namespace App\Http\Controllers;

use App\Models\Podcast;
use Illuminate\Contracts\View\View;

class PodcastController extends Controller
{
    public function show(Podcast $podcast): View
    {
        $podcast->load('episodes.podcast');
        $podcasts = Podcast::orderBy('name')->get();

        return view('podcasts.show', compact('podcast', 'podcasts'));
    }
}
