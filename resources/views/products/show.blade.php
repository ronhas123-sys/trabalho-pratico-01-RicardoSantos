@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="detail-grid">
        <div class="detail-panel">
            <img class="detail-image" src="{{ asset($product->cover_image ?: 'images/podcast/hero-studio.jpg') }}" alt="Capa do episódio {{ $product->name }}">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <span class="pill pill-dark">{{ $product->collection->name }}</span>
                <span class="card-code">AURORA ORIGINAL</span>
            </div>
            <div>
                <span style="display:block; font-size:11px; letter-spacing:0.12em; text-transform:uppercase; color:#b7b3a8; margin-bottom:6px;">
                    EPISÓDIO AURORA
                </span>
                <span class="font-display" style="font-size:22px; font-weight:700;">{{ $product->name }}</span>
            </div>
        </div>

        <div>
            <span class="pill">{{ $product->collection->name }}</span>
            <h1 style="margin:10px 0 6px; font-size:clamp(26px, 3.2vw, 36px); letter-spacing:-0.02em;">
                {{ $product->name }}
            </h1>
            <p class="font-display" style="font-size:26px; font-weight:700; margin:8px 0 16px;">
                Episódio Aurora · Gratuito
            </p>
            <p style="margin:0; color:var(--ink-soft); font-size:15px;">
                {{ $product->description }}
            </p>

            <div class="spec-list">
                <div class="spec-box">
                    <span class="spec-label">Duração</span>
                    <span class="spec-val">{{ $product->size }}</span>
                </div>
                <div class="spec-box">
                    <span class="spec-label">Apresentado por</span>
                    <span class="spec-val">{{ $product->host_name ?: 'Equipa Aurora' }}</span>
                </div>
                <div class="spec-box">
                    <span class="spec-label">Publicado</span>
                    <span class="spec-val">{{ $product->published_at?->format('d/m/Y') ?: 'Em breve' }}</span>
                </div>
                <div class="spec-box">
                    <span class="spec-label">Tema</span>
                    <span class="spec-val">{{ $product->collection->name }}</span>
                </div>
            </div>

            <div class="episode-actions">
                @if($product->audio_source_url)
                    <button
                        class="episode-play-button"
                        type="button"
                        data-player-episode
                        data-episode-id="{{ $product->id }}"
                        data-episode-title="{{ $product->name }}"
                        data-episode-url="{{ route('episodes.show', $product) }}"
                        data-episode-cover="{{ asset($product->cover_image ?: 'images/podcast/hero-studio.jpg') }}"
                        data-episode-collection="{{ $product->collection->name }}"
                        data-episode-duration="{{ $product->size }}"
                        data-episode-audio="{{ $product->audio_source_url }}"
                    >
                        <span aria-hidden="true">▶</span> Ouvir episódio
                    </button>
                @else
                    <button class="episode-play-button" type="button" disabled>
                        <span aria-hidden="true">◷</span> Áudio em preparação
                    </button>
                @endif
                <button class="bookmark-detail" type="button" data-bookmark-id="{{ $product->id }}" data-episode-title="{{ $product->name }}" aria-label="Guardar {{ $product->name }} na minha lista" aria-pressed="false">
                    <span aria-hidden="true">♡</span> Guardar para mais tarde
                </button>
                <button class="share-episode" type="button" data-share-url="{{ url()->current() }}" data-share-title="{{ $product->name }}">
                    Partilhar episódio <span aria-hidden="true">↗</span>
                </button>
                <button
                    class="share-episode"
                    type="button"
                    data-add-to-playlist
                    data-episode-id="{{ $product->id }}"
                    data-episode-title="{{ $product->name }}"
                    data-episode-url="{{ route('episodes.show', $product) }}"
                    data-episode-cover="{{ asset($product->cover_image ?: 'images/podcast/hero-studio.jpg') }}"
                    data-episode-collection="{{ $product->collection->name }}"
                    data-episode-duration="{{ $product->size }}"
                    data-episode-audio="{{ $product->audio_source_url ?? '' }}"
                >
                    ＋ Adicionar a playlist
                </button>
            </div>
            @unless($product->audio_source_url)
                <p class="audio-availability-note">Este episódio ainda não tem um ficheiro de áudio associado. O leitor só fica ativo quando o áudio real for disponibilizado.</p>
            @endunless

            <div class="hero-actions" style="margin-top:20px;">
                <a href="{{ route('collections.show', $product->collection) }}" class="btn">
                    Ver tema {{ $product->collection->name }}
                </a>
                <a href="{{ route('episodes.index') }}" class="btn btn-outline">
                    Todos os episódios
                </a>
            </div>
        </div>
    </div>

    @if($product->topics)
        <section class="episode-notes">
            <div class="section-top">
                <div>
                    <h2>Sobre este episódio</h2>
                    <p class="section-sub">Apontamentos editoriais baseados na sinopse, não uma transcrição.</p>
                </div>
            </div>
            <div class="episode-topic-tags" aria-label="Temas do episódio">
                @foreach($product->topics as $topic)
                    <span class="episode-topic-tag">{{ $topic }}</span>
                @endforeach
            </div>
            @if($product->highlights)
                <ul class="episode-highlights">
                    @foreach($product->highlights as $highlight)
                        <li>{{ $highlight }}</li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif

    <section class="episode-notes transcript-panel">
        <div class="section-top">
            <div>
                <h2>Transcrição</h2>
                <p class="section-sub">A transcrição só será apresentada quando existir conteúdo revisto.</p>
            </div>
        </div>
        @if($product->transcript)
            <div class="transcript-copy">{{ $product->transcript }}</div>
        @else
            <p class="transcript-empty">Ainda não existe uma transcrição para este episódio.</p>
        @endif
    </section>

    @if($relatedProducts->isNotEmpty())
        <section class="section-block" style="margin-bottom:0;">
            <div class="section-top">
                <div>
                    <h2>Mais sobre {{ $product->collection->name }}</h2>
                    <p class="section-sub">Outros episódios do mesmo tema</p>
                </div>
            </div>
            <div class="grid-products">
                @foreach($relatedProducts as $related)
                    <x-product-card :product="$related" />
                @endforeach
            </div>
        </section>
    @endif
@endsection