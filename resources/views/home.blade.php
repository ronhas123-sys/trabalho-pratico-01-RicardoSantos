@extends('layouts.app')

@section('title', 'Início')

@section('content')
    <section class="hero" style="--hero-image: url('{{ asset('images/podcast/hero-studio.jpg') }}');">
        <span class="hero-tag">Inteligência, cultura & criatividade</span>
        <h1>Conversas que transformam a forma como <span>vemos o mundo.</span></h1>
        <p>Ideias, pessoas e histórias selecionadas com cuidado. Encontra o episódio certo para o momento em que te encontras.</p>
        <div class="hero-actions">
            <a href="{{ route('episodes.index') }}" class="btn btn-light">Ouvir episódios</a>
            <a href="{{ route('about') }}" class="btn btn-ghost-light">Sobre o projeto</a>
        </div>
        <div class="hero-stats">
            <div class="hero-stat"><strong>{{ $episodesCount }}</strong><span>episódios</span></div>
            <div class="hero-stat"><strong>{{ $podcasts->count() }}</strong><span>podcasts</span></div>
            <div class="hero-stat"><strong>{{ intdiv($totalMinutes, 60) }}h {{ $totalMinutes % 60 }}m</strong><span>de conversas</span></div>
        </div>
    </section>

    <section class="section-block">
        <div class="section-top">
            <div>
                <h2>Novidades</h2>
                <p class="section-sub">Novas perspetivas acabadas de chegar</p>
            </div>
            <a href="{{ route('episodes.index') }}" class="link-arrow">Explorar arquivo →</a>
        </div>
        <div class="release-rail">
            @foreach($releaseEpisodes as $episode)
                <a class="release-card" href="{{ route('episodes.show', $episode) }}">
                    <div class="release-art">
                        <img src="{{ asset($episode->cover_image ?: 'images/podcast/hero-studio.jpg') }}" alt="Capa do episódio {{ $episode->name }}" loading="lazy">
                        <span class="release-label">{{ $episode->size }}</span>
                    </div>
                    <div class="release-copy">
                        <span class="release-topic">{{ $episode->podcast->name }}</span>
                        <h3>{{ $episode->name }}</h3>
                        <p>{{ $episode->description }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="section-block resume-section" data-resume-section hidden>
        <div class="section-top">
            <div>
                <h2>Continuar a ouvir</h2>
                <p class="section-sub">Retoma a conversa onde a deixaste neste navegador</p>
            </div>
        </div>
        <div class="resume-rail" data-resume-list></div>
    </section>

    @if($spotlightEpisode)
        <section class="spotlight">
            <div class="spotlight-art">
                <img src="{{ asset($spotlightEpisode->cover_image ?: 'images/podcast/hero-studio.jpg') }}" alt="Capa do episódio {{ $spotlightEpisode->name }}">
                <span class="spotlight-art-label">Aurora · Em destaque</span>
            </div>
            <div class="spotlight-content">
                <span class="spotlight-kicker">Uma conversa para levar contigo</span>
                <span class="pill">{{ $spotlightEpisode->podcast->name }}</span>
                <h2>{{ $spotlightEpisode->name }}</h2>
                <p>{{ $spotlightEpisode->description }}</p>
                <div class="spotlight-meta">
                    <span>{{ $spotlightEpisode->size }}</span>
                    <span>Episódio Aurora</span>
                </div>
                <a href="{{ route('episodes.show', $spotlightEpisode) }}" class="btn">Descobrir episódio <span aria-hidden="true">→</span></a>
            </div>
        </section>
    @endif

    <section class="section-block">
        <div class="section-top">
            <div>
                <h2>Explorar podcasts</h2>
                <p class="section-sub">Escolhe um podcast e encontra a conversa certa para hoje</p>
            </div>
            <a href="{{ route('episodes.index') }}" class="link-arrow">Ver todos os episódios →</a>
        </div>

        <div class="grid-podcasts">
            @foreach($podcasts as $podcast)
                <article class="card">
                    <div class="card-visual card-visual-dark" style="background-image: linear-gradient(180deg, rgba(5, 9, 26, 0.18), rgba(5, 9, 26, 0.82)), url('{{ asset($podcast->episodes->first()?->cover_image ?? 'images/podcast/hero-studio.jpg') }}');">
                        <span class="pill pill-dark">Podcast</span>
                        <span class="font-display" style="font-size:18px; font-weight:700;">
                            {{ $podcast->episodes_count }} {{ $podcast->episodes_count === 1 ? 'episódio' : 'episódios' }}
                        </span>
                    </div>
                    <div class="card-body">
                        <div>
                            <h3 class="card-title">{{ $podcast->name }}</h3>
                            <p class="card-desc">{{ $podcast->description }}</p>
                        </div>
                        <a href="{{ route('podcasts.show', $podcast) }}" class="btn btn-outline" style="width:100%;">
                            Ver episódios
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section-block" style="margin-bottom:0;">
        <div class="section-top">
            <div>
                <h2>Mais para descobrir</h2>
                <p class="section-sub">Boas conversas para guardar para depois</p>
            </div>
            <a href="{{ route('episodes.index') }}" class="link-arrow">Todos os episódios →</a>
        </div>

        <div class="grid-episodes">
            @foreach($featuredEpisodes as $episode)
                <x-episode-card :episode="$episode" />
            @endforeach
        </div>
    </section>
@endsection