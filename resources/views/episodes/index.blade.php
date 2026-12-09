@extends('layouts.app')

@section('title', 'Episódios')

@section('content')
    <x-section-heading
        :title="$savedOnly ? 'Minha Lista' : 'Todos os Episódios'"
        :eyebrow="$savedOnly ? 'A tua biblioteca' : 'Arquivo Aurora'"
        :subtitle="$savedOnly ? 'Os episódios que guardaste para ouvir mais tarde.' : 'Histórias, ideias e perspetivas para ouvir ao teu ritmo.'"
    >
        <div class="archive-count">
            <strong data-visible-episode-count>{{ $episodes->count() }}</strong>
            <span data-visible-episode-label>{{ $episodes->count() === 1 ? 'episódio encontrado' : 'episódios encontrados' }}</span>
        </div>
    </x-section-heading>

    <form class="episode-filters" action="{{ $savedOnly ? route('episodes.saved') : route('episodes.index') }}" method="GET">
        <label class="search-field">
            <span aria-hidden="true">⌕</span>
            <input type="search" name="q" value="{{ $search }}" placeholder="Pesquisar episódios..." aria-label="Pesquisar episódios">
        </label>
        <select class="filter-select" name="podcast" aria-label="Filtrar por podcast">
            <option value="">Todos os podcasts</option>
            @foreach($podcasts as $podcast)
                <option value="{{ $podcast->slug }}" @selected($selectedPodcast === $podcast->slug)>
                    {{ $podcast->name }}
                </option>
            @endforeach
        </select>
        <select class="filter-select" name="ordenar" aria-label="Ordenar episódios">
            <option value="recentes" @selected($sortOrder === 'recentes')>Mais recentes</option>
            <option value="titulo" @selected($sortOrder === 'titulo')>Ordem alfabética</option>
        </select>
        <select class="filter-select" name="duracao" aria-label="Filtrar por duração">
            <option value="">Todas as durações</option>
            <option value="curta" @selected($duration === 'curta')>Curta (menos de 40 min)</option>
            <option value="media" @selected($duration === 'media')>Média (40–50 min)</option>
            <option value="longa" @selected($duration === 'longa')>Longa (mais de 50 min)</option>
        </select>
        <button class="btn filter-submit" type="submit">Aplicar</button>
        @if($search !== '' || $selectedPodcast !== '' || $duration !== '' || $sortOrder !== 'recentes')
            <a href="{{ route('episodes.index') }}" class="clear-filters">Limpar</a>
        @endif
    </form>

    @unless($savedOnly)
    <nav class="topic-filters" aria-label="Explorar episódios por podcast">
        <a href="{{ route('episodes.index', ['q' => $search, 'ordenar' => $sortOrder]) }}"
           class="topic-filter {{ $selectedPodcast === '' ? 'is-selected' : '' }}">
            Todos <span>{{ $podcasts->sum('episodes_count') }}</span>
        </a>
        @foreach($podcasts as $podcast)
            <a href="{{ route('episodes.index', ['q' => $search, 'ordenar' => $sortOrder, 'podcast' => $podcast->slug]) }}"
               class="topic-filter {{ $selectedPodcast === $podcast->slug ? 'is-selected' : '' }}">
                {{ $podcast->name }} <span>{{ $podcast->episodes_count }}</span>
            </a>
        @endforeach
    </nav>
    @endunless

    <div class="grid-episodes" data-episode-list data-saved-only="{{ $savedOnly ? 'true' : 'false' }}" data-result-count="{{ $episodes->count() }}">
        @forelse($episodes as $episode)
            <x-episode-card :episode="$episode" />
        @empty
            <div class="empty-state">
                <span class="empty-state-icon" aria-hidden="true">⌕</span>
                <h2>Não encontrámos episódios</h2>
                <p>Tenta outras palavras ou escolhe outro podcast.</p>
                <a href="{{ route('episodes.index') }}" class="btn btn-outline">Ver todos os episódios</a>
            </div>
        @endforelse
        @if($savedOnly)
            <div class="empty-state saved-empty-state" data-saved-empty-state hidden>
                <span class="empty-state-icon" aria-hidden="true">♡</span>
                <h2 data-saved-empty-title>A tua lista ainda está vazia</h2>
                <p data-saved-empty-copy>Guarda os episódios que te interessam e encontra-os aqui mais tarde.</p>
                <a href="{{ route('episodes.index') }}" class="btn btn-outline">Explorar episódios</a>
            </div>
        @endif
    </div>
@endsection