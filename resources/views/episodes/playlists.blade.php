@extends('layouts.app')

@section('title', 'Playlists')

@section('content')
    <header class="playlist-heading">
        <div>
            <span class="pill">A tua biblioteca</span>
            <h1>Playlists</h1>
            <p class="section-sub">Cria coleções à tua medida e guarda-as neste navegador.</p>
        </div>
        <form class="playlist-create-form" data-playlist-page-create>
            <input name="name" type="text" maxlength="48" placeholder="Ex.: Ideias para a viagem" aria-label="Nome da playlist" required>
            <button class="btn" type="submit">Criar playlist</button>
        </form>
    </header>

    <p class="playlist-device-note">As playlists ficam guardadas apenas neste dispositivo e navegador.</p>

    <div class="playlist-list" data-playlist-list aria-live="polite"></div>
    <div class="empty-state" data-playlist-empty hidden>
        <span class="empty-state-icon" aria-hidden="true">♫</span>
        <h2>Ainda não tens playlists</h2>
        <p>Cria uma playlist ou adiciona episódios a partir do arquivo.</p>
        <a href="{{ route('episodes.index') }}" class="btn btn-outline">Explorar episódios</a>
    </div>

    <script type="application/json" data-episode-library>@json($episodes)</script>
@endsection
