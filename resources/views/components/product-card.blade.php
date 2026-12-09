@props(['product'])

<article class="card" data-episode-card data-episode-id="{{ $product->id }}">
    <button class="bookmark-toggle" type="button" data-bookmark-id="{{ $product->id }}" data-episode-title="{{ $product->name }}" aria-label="Guardar {{ $product->name }} na minha lista" aria-pressed="false" title="Guardar para mais tarde">
        <span aria-hidden="true">♡</span>
    </button>
    <a class="episode-cover" href="{{ route('episodes.show', $product) }}" aria-label="Ver episódio: {{ $product->name }}">
        <img src="{{ asset($product->cover_image ?: 'images/podcast/hero-studio.jpg') }}" alt="Capa do episódio {{ $product->name }}" loading="lazy">
        <span class="episode-cover-meta">
            <span class="pill">{{ $product->collection->name }}</span>
            <span class="episode-cover-bottom">
                <span class="episode-cover-kicker">Aurora original</span>
                <span class="play-bubble" aria-hidden="true">↗</span>
            </span>
        </span>
    </a>

    <div class="card-body">
        <div>
            <h3 class="card-title">{{ $product->name }}</h3>
            <p class="card-desc">{{ \Illuminate\Support\Str::limit($product->description, 90) }}</p>
        </div>

        <div>
            <div class="card-footer-row">
                <span class="size-text">Duração: <strong>{{ $product->size }}</strong></span>
                <span class="price-text">Gratuito</span>
            </div>
            <a href="{{ route('episodes.show', $product) }}" class="btn" style="width:100%;">Ver episódio</a>
            <button
                class="playlist-add-button"
                type="button"
                data-add-to-playlist
                data-episode-id="{{ $product->id }}"
                data-episode-title="{{ $product->name }}"
                data-episode-url="{{ route('episodes.show', $product) }}"
                data-episode-cover="{{ asset($product->cover_image ?: 'images/podcast/hero-studio.jpg') }}"
                data-episode-collection="{{ $product->collection->name }}"
                data-episode-duration="{{ $product->size }}"
                data-episode-audio="{{ $product->audio_source_url ?? '' }}"
            >＋ Adicionar a playlist</button>
        </div>
    </div>
</article>