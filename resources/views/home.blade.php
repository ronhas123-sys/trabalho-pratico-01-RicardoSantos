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
            <div class="hero-stat"><strong>{{ $collections->count() }}</strong><span>temas</span></div>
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
            @foreach($releaseProducts as $product)
                <a class="release-card" href="{{ route('episodes.show', $product) }}">
                    <div class="release-art">
                        <img src="{{ asset($product->cover_image ?: 'images/podcast/hero-studio.jpg') }}" alt="Capa do episódio {{ $product->name }}" loading="lazy">
                        <span class="release-label">{{ $product->size }}</span>
                    </div>
                    <div class="release-copy">
                        <span class="release-topic">{{ $product->collection->name }}</span>
                        <h3>{{ $product->name }}</h3>
                        <p>{{ $product->description }}</p>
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

    @if($spotlightProduct)
        <section class="spotlight">
            <div class="spotlight-art">
                <img src="{{ asset($spotlightProduct->cover_image ?: 'images/podcast/hero-studio.jpg') }}" alt="Capa do episódio {{ $spotlightProduct->name }}">
                <span class="spotlight-art-label">Aurora · Em destaque</span>
            </div>
            <div class="spotlight-content">
                <span class="spotlight-kicker">Uma conversa para levar contigo</span>
                <span class="pill">{{ $spotlightProduct->collection->name }}</span>
                <h2>{{ $spotlightProduct->name }}</h2>
                <p>{{ $spotlightProduct->description }}</p>
                <div class="spotlight-meta">
                    <span>{{ $spotlightProduct->size }}</span>
                    <span>Episódio Aurora</span>
                </div>
                <a href="{{ route('episodes.show', $spotlightProduct) }}" class="btn">Descobrir episódio <span aria-hidden="true">→</span></a>
            </div>
        </section>
    @endif

    <section class="section-block">
        <div class="section-top">
            <div>
                <h2>Explorar por tema</h2>
                <p class="section-sub">Escolhe um tema e encontra a conversa certa para hoje</p>
            </div>
            <a href="{{ route('episodes.index') }}" class="link-arrow">Ver todos os episódios →</a>
        </div>

        <div class="grid-collections">
            @foreach($collections as $collection)
                <article class="card">
                    <div class="card-visual card-visual-dark" style="background-image: linear-gradient(180deg, rgba(5, 9, 26, 0.18), rgba(5, 9, 26, 0.82)), url('{{ asset($collection->products->first()?->cover_image ?? 'images/podcast/hero-studio.jpg') }}');">
                        <span class="pill pill-dark">Tema</span>
                        <span class="font-display" style="font-size:18px; font-weight:700;">
                            {{ $collection->products_count }} {{ $collection->products_count === 1 ? 'episódio' : 'episódios' }}
                        </span>
                    </div>
                    <div class="card-body">
                        <div>
                            <h3 class="card-title">{{ $collection->name }}</h3>
                            <p class="card-desc">{{ $collection->description }}</p>
                        </div>
                        <a href="{{ route('collections.show', $collection) }}" class="btn btn-outline" style="width:100%;">
                            Explorar tema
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

        <div class="grid-products">
            @foreach($featuredProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>
@endsection