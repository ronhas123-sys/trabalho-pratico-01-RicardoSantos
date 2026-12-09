@props(['episode'])

<article class="card" data-episode-card data-episode-id="{{ $episode->id }}">
    <button class="bookmark-toggle" type="button" data-bookmark-id="{{ $episode->id }}" data-episode-title="{{ $episode->name }}" aria-label="Guardar {{ $episode->name }} na minha lista" aria-pressed="false" title="Guardar para mais tarde">
        <span aria-hidden="true">♡</span>
    </button>
    <a class="episode-cover" href="{{ route('episodes.show', $episode) }}" aria-label="Ver episódio: {{ $episode->name }}">
        <img src="{{ asset($episode->cover_image ?: 'images/podcast/hero-studio.jpg') }}" alt="Capa do episódio {{ $episode->name }}" loading="lazy">
        <span class="episode-cover-meta">
            <span class="pill">{{ $episode->podcast->name }}</span>
            <span class="episode-cover-bottom">
                <span class="episode-cover-kicker">Aurora original</span>
                <span class="play-bubble" aria-hidden="true">↗</span>
            </span>
        </span>
    </a>

    <div class="card-body">
        <div>
            <h3 class="card-title">{{ $episode->name }}</h3>
            <p class="card-desc">{{ \Illuminate\Support\Str::limit($episode->description, 90) }}</p>
        </div>

        <div>
            <div class="card-footer-row">
                <span class="size-text">Duração: <strong>{{ $episode->size }}</strong></span>
                <span class="price-text">Gratuito</span>
            </div>
            <a href="{{ route('episodes.show', $episode) }}" class="btn" style="width:100%;">Ver episódio</a>
            <button
                class="playlist-add-button"
                type="button"
                data-add-to-playlist
                data-episode-id="{{ $episode->id }}"
                data-episode-title="{{ $episode->name }}"
                data-episode-url="{{ route('episodes.show', $episode) }}"
                data-episode-cover="{{ asset($episode->cover_image ?: 'images/podcast/hero-studio.jpg') }}"
                data-episode-podcast="{{ $episode->podcast->name }}"
                data-episode-duration="{{ $episode->size }}"
                data-episode-audio="{{ $episode->audio_source_url ?? '' }}"
            >＋ Adicionar a playlist</button>
        </div>
    </div>
</article>