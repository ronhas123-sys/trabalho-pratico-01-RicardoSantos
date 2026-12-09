@extends('layouts.app')

@section('title', $podcast->name)

@section('content')
    <section class="hero" style="--hero-image: url('{{ asset($podcast->episodes->first()?->cover_image ?? 'images/podcast/hero-studio.jpg') }}'); padding:38px 34px; margin-bottom:36px;">
        <span class="hero-tag">Podcast · {{ $podcast->episodes->count() }} {{ $podcast->episodes->count() === 1 ? 'episódio' : 'episódios' }}</span>
        <h1 style="font-size:clamp(28px, 4vw, 42px);">{{ $podcast->name }}</h1>
        <p style="margin-bottom:20px;">{{ $podcast->description }}</p>
        <div class="hero-actions">
            <a href="{{ route('episodes.index') }}" class="btn btn-ghost-light">← Todos os episódios</a>
            <a href="{{ route('home') }}" class="btn btn-ghost-light">Início</a>
        </div>
    </section>

    <div class="grid-episodes">
        @forelse($podcast->episodes as $episode)
            <x-episode-card :episode="$episode" />
        @empty
            <p>Este podcast ainda não tem episódios associados.</p>
        @endforelse
    </div>
@endsection