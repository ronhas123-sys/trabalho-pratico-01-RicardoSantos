@extends('layouts.app')

@section('title', $episode->name)

@section('content')
    <div class="detail-grid">
        <div class="detail-panel">
            <img class="detail-image" src="{{ asset($episode->cover_image ?: 'images/podcast/hero-studio.jpg') }}" alt="Capa do episódio {{ $episode->name }}">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <span class="pill pill-dark">{{ $episode->podcast->name }}</span>
                <span class="card-code">AURORA ORIGINAL</span>
            </div>
            <div>
                <span style="display:block; font-size:11px; letter-spacing:0.12em; text-transform:uppercase; color:#b7b3a8; margin-bottom:6px;">
                    EPISÓDIO AURORA
                </span>
                <span class="font-display" style="font-size:22px; font-weight:700;">{{ $episode->name }}</span>
            </div>
        </div>

        <div>
            <span class="pill">{{ $episode->podcast->name }}</span>
            <h1 style="margin:10px 0 6px; font-size:clamp(26px, 3.2vw, 36px); letter-spacing:-0.02em;">
                {{ $episode->name }}
            </h1>
            <p class="font-display" style="font-size:26px; font-weight:700; margin:8px 0 16px;">
                Episódio Aurora · Gratuito
            </p>
            <p style="margin:0; color:var(--ink-soft); font-size:15px;">
                {{ $episode->description }}
            </p>

            <div class="spec-list">
                <div class="spec-box">
                    <span class="spec-label">Duração</span>
                    <span class="spec-val">{{ $episode->size }}</span>
                </div>
                <div class="spec-box">
                    <span class="spec-label">Apresentado por</span>
                    <span class="spec-val">{{ $episode->host_name ?: 'Equipa Aurora' }}</span>
                </div>
                <div class="spec-box">
                    <span class="spec-label">Publicado</span>
                    <span class="spec-val">{{ $episode->published_at?->format('d/m/Y') ?: 'Em breve' }}</span>
                </div>
                <div class="spec-box">
                    <span class="spec-label">Podcast</span>
                    <span class="spec-val">{{ $episode->podcast->name }}</span>
                </div>
            </div>

            <div class="episode-actions">
                @if($episode->audio_source_url)
                    <button
                        class="episode-play-button"
                        type="button"
                        data-player-episode
                        data-episode-id="{{ $episode->id }}"
                        data-episode-title="{{ $episode->name }}"
                        data-episode-url="{{ route('episodes.show', $episode) }}"
                        data-episode-cover="{{ asset($episode->cover_image ?: 'images/podcast/hero-studio.jpg') }}"
                        data-episode-podcast="{{ $episode->podcast->name }}"
                        data-episode-duration="{{ $episode->size }}"
                        data-episode-audio="{{ $episode->audio_source_url }}"
                    >
                        <span aria-hidden="true">▶</span> Ouvir episódio
                    </button>
                @else
                    <button class="episode-play-button" type="button" disabled>
                        <span aria-hidden="true">◷</span> Áudio em preparação
                    </button>
                @endif
                <button class="bookmark-detail" type="button" data-bookmark-id="{{ $episode->id }}" data-episode-title="{{ $episode->name }}" aria-label="Guardar {{ $episode->name }} na minha lista" aria-pressed="false">
                    <span aria-hidden="true">♡</span> Guardar para mais tarde
                </button>
                <button class="share-episode" type="button" data-share-url="{{ url()->current() }}" data-share-title="{{ $episode->name }}">
                    Partilhar episódio <span aria-hidden="true">↗</span>
                </button>
                <button
                    class="share-episode"
                    type="button"
                    data-add-to-playlist
                    data-episode-id="{{ $episode->id }}"
                    data-episode-title="{{ $episode->name }}"
                    data-episode-url="{{ route('episodes.show', $episode) }}"
                    data-episode-cover="{{ asset($episode->cover_image ?: 'images/podcast/hero-studio.jpg') }}"
                    data-episode-podcast="{{ $episode->podcast->name }}"
                    data-episode-duration="{{ $episode->size }}"
                    data-episode-audio="{{ $episode->audio_source_url ?? '' }}"
                >
                    ＋ Adicionar a playlist
                </button>
            </div>
            @unless($episode->audio_source_url)
                <p class="audio-availability-note">Este episódio ainda não tem um ficheiro de áudio associado. O leitor só fica ativo quando o áudio real for disponibilizado.</p>
            @endunless

            <div class="hero-actions" style="margin-top:20px;">
                <a href="{{ route('podcasts.show', $episode->podcast) }}" class="btn">
                    Ver podcast {{ $episode->podcast->name }}
                </a>
                <a href="{{ route('episodes.index') }}" class="btn btn-outline">
                    Todos os episódios
                </a>
            </div>
        </div>
    </div>

    @if($episode->topics)
        <section class="episode-notes">
            <div class="section-top">
                <div>
                    <h2>Sobre este episódio</h2>
                    <p class="section-sub">Apontamentos editoriais baseados na sinopse, não uma transcrição.</p>
                </div>
            </div>
            <div class="episode-topic-tags" aria-label="Temas do episódio">
                @foreach($episode->topics as $topic)
                    <span class="episode-topic-tag">{{ $topic }}</span>
                @endforeach
            </div>
            @if($episode->highlights)
                <ul class="episode-highlights">
                    @foreach($episode->highlights as $highlight)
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
        @if($episode->transcript)
            <div class="transcript-copy">{{ $episode->transcript }}</div>
        @else
            <p class="transcript-empty">Ainda não existe uma transcrição para este episódio.</p>
        @endif
    </section>

    @if($relatedEpisodes->isNotEmpty())
        <section class="section-block" style="margin-bottom:0;">
            <div class="section-top">
                <div>
                    <h2>Mais sobre {{ $episode->podcast->name }}</h2>
                    <p class="section-sub">Outros episódios deste podcast</p>
                </div>
            </div>
            <div class="grid-episodes">
                @foreach($relatedEpisodes as $related)
                    <x-episode-card :episode="$related" />
                @endforeach
            </div>
        </section>
    @endif
@endsection