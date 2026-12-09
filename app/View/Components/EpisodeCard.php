<?php

namespace App\View\Components;

use App\Models\Episode;
use Illuminate\View\Component;
use Illuminate\View\View;

class EpisodeCard extends Component
{
    public function __construct(public Episode $episode) {}

    public function render(): View
    {
        return view('components.episode-card');
    }
}
