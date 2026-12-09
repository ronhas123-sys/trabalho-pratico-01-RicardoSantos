@extends('layouts.app')

@section('title', 'Episódios')

@section('content')
    <x-section-heading
        :title="$savedOnly ? 'Minha Lista' : 'Todos os Episódios'"
        :eyebrow="$savedOnly ? 'A tua biblioteca' : 'Arquivo Aurora'"
        :subtitle="$savedOnly ? 'Os episódios que guardaste para ouvir mais tarde.' : 'Histórias, ideias e perspetivas para ouvir ao teu ritmo.'"
    >
        <div class="archive-count">
            <strong data-visible-episode-count>{{ $products->count() }}</strong>
            <span data-visible-episode-label>{{ $products->count() === 1 ? 'episódio encontrado' : 'episódios encontrados' }}</span>
        </div>
    </x-section-heading>

    <form class="episode-filters" action="{{ $savedOnly ? route('episodes.saved') : route('episodes.index') }}" method="GET">
        <label class="search-field">
            <span aria-hidden="true">⌕</span>
            <input type="search" name="q" value="{{ $search }}" placeholder="Pesquisar episódios..." aria-label="Pesquisar episódios">
        </label>
        <select class="filter-select" name="tema" aria-label="Filtrar por tema">
            <option value="">Todos os temas</option>
            @foreach($collections as $collection)
                <option value="{{ $collection->slug }}" @selected($selectedTheme === $collection->slug)>
                    {{ $collection->name }}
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
        @if($search !== '' || $selectedTheme !== '' || $duration !== '' || $sortOrder !== 'recentes')
            <a href="{{ route('episodes.index') }}" class="clear-filters">Limpar</a>
        @endif
    </form>

    @unless($savedOnly)
    <nav class="topic-filters" aria-label="Explorar episódios por tema">
        <a href="{{ route('episodes.index', ['q' => $search, 'ordenar' => $sortOrder]) }}"
           class="topic-filter {{ $selectedTheme === '' ? 'is-selected' : '' }}">
            Todos <span>{{ $collections->sum('products_count') }}</span>
        </a>
        @foreach($collections as $collection)
            <a href="{{ route('episodes.index', ['q' => $search, 'ordenar' => $sortOrder, 'tema' => $collection->slug]) }}"
               class="topic-filter {{ $selectedTheme === $collection->slug ? 'is-selected' : '' }}">
                {{ $collection->name }} <span>{{ $collection->products_count }}</span>
            </a>
        @endforeach
    </nav>
    @endunless

    <div class="grid-products" data-episode-list data-saved-only="{{ $savedOnly ? 'true' : 'false' }}" data-result-count="{{ $products->count() }}">
        @forelse($products as $product)
            <x-product-card :product="$product" />
        @empty
            <div class="empty-state">
                <span class="empty-state-icon" aria-hidden="true">⌕</span>
                <h2>Não encontrámos episódios</h2>
                <p>Tenta outras palavras ou escolhe um tema diferente.</p>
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