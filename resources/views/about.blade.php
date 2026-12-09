@extends('layouts.app')

@section('title', 'Sobre')

@section('content')
    <section class="hero" style="--hero-image: url('{{ asset('images/podcast/hero-studio.jpg') }}'); padding:40px 36px; margin-bottom:32px;">
        <span class="hero-tag">Sobre a Aurora</span>
        <h1 style="font-size:clamp(28px, 4vw, 40px);">Conversas com tempo, intenção e curiosidade.</h1>
        <p style="margin-bottom:0;">
            Uma plataforma independente dedicada a entrevistas e reflexões sobre cultura, criatividade e a forma como vivemos.
        </p>
    </section>

    <div class="grid-collections" style="margin-bottom:0;">
        <div class="card">
            <div class="card-body">
                <span class="pill">Base de Dados</span>
                <h3 class="card-title">{{ $collectionsCount }} Temas</h3>
                <p class="card-desc" style="margin-bottom:0;">Universos distintos para descobrir conversas por assunto.</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <span class="pill">Arquivo</span>
                <h3 class="card-title">{{ $productsCount }} Episódios</h3>
                <p class="card-desc" style="margin-bottom:0;">Conversas organizadas e sempre disponíveis para explorar.</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <span class="pill">Blade & UI</span>
                <h3 class="card-title">Layout, Partials & Componente</h3>
                <p class="card-desc" style="margin-bottom:0;">Estrutura modular com layout, navegação, rodapé e componentes Blade reutilizáveis.</p>
            </div>
        </div>
    </div>
@endsection