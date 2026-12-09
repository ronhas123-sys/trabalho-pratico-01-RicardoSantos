@extends('layouts.app')

@section('title', $collection->name)

@section('content')
    <section class="hero" style="--hero-image: url('{{ asset($collection->products->first()?->cover_image ?? 'images/podcast/hero-studio.jpg') }}'); padding:38px 34px; margin-bottom:36px;">
        <span class="hero-tag">Tema · {{ $collection->products->count() }} {{ $collection->products->count() === 1 ? 'episódio' : 'episódios' }}</span>
        <h1 style="font-size:clamp(28px, 4vw, 42px);">{{ $collection->name }}</h1>
        <p style="margin-bottom:20px;">{{ $collection->description }}</p>
        <div class="hero-actions">
            <a href="{{ route('episodes.index') }}" class="btn btn-ghost-light">← Todos os episódios</a>
            <a href="{{ route('home') }}" class="btn btn-ghost-light">Início</a>
        </div>
    </section>

    <div class="grid-products">
        @forelse($collection->products as $product)
            <x-product-card :product="$product" />
        @empty
            <p>Este tema ainda não tem episódios associados.</p>
        @endforelse
    </div>
@endsection