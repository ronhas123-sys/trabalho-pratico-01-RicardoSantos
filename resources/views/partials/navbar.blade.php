<aside class="sidebar">
    <a href="{{ route('home') }}" class="sidebar-brand">
        <span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
        <span><strong>AURORA</strong><small>PODCAST</small></span>
    </a>

    <nav class="sidebar-nav" aria-label="Navegação principal">
        <span class="sidebar-label">DESCOBRIR</span>
        <a href="{{ route('home') }}" class="sidebar-link {{ request()->routeIs('home') ? 'is-active' : '' }}">
            <span class="sidebar-icon" aria-hidden="true">⌂</span> Início
        </a>
        <a href="{{ route('episodes.index') }}" class="sidebar-link {{ request()->routeIs('episodes.index', 'episodes.show') ? 'is-active' : '' }}">
            <span class="sidebar-icon" aria-hidden="true">▤</span> Episódios
        </a>
        <a href="{{ route('episodes.saved') }}" class="sidebar-link {{ request()->routeIs('episodes.saved') ? 'is-active' : '' }}">
            <span class="sidebar-icon" aria-hidden="true">♡</span> Minha lista
            <span class="saved-count" data-saved-count hidden>0</span>
        </a>
        <a href="{{ route('playlists.index') }}" class="sidebar-link {{ request()->routeIs('playlists.index') ? 'is-active' : '' }}">
            <span class="sidebar-icon" aria-hidden="true">♫</span> Playlists
        </a>
        <a href="{{ route('about') }}" class="sidebar-link {{ request()->routeIs('about') ? 'is-active' : '' }}">
            <span class="sidebar-icon" aria-hidden="true">ⓘ</span> Sobre
        </a>

        <span class="sidebar-label sidebar-label-spaced">PODCASTS</span>
        @foreach(\App\Models\Podcast::orderBy('name')->get() as $navPodcast)
            <a href="{{ route('podcasts.show', $navPodcast) }}" class="sidebar-link {{ request()->is('podcasts/' . $navPodcast->slug) ? 'is-active' : '' }}">
                <span class="sidebar-dot" aria-hidden="true"></span>
                <span class="sidebar-link-text">{{ $navPodcast->name }}</span>
            </a>
        @endforeach
    </nav>

    <div class="sidebar-bottom">
        <div class="sidebar-note">
            <span class="sidebar-live-dot"></span>
            <span>Uma pausa. Uma boa conversa.</span>
        </div>
    </div>
</aside>
