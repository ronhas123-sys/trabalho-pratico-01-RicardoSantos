<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aurora Podcast')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Manrope:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @include('partials.navbar')

    <main>
        <div class="container">
            @yield('content')
        </div>
    </main>

    @include('partials.footer')
    <dialog class="playlist-dialog" data-playlist-dialog aria-labelledby="playlist-dialog-title">
        <h2 id="playlist-dialog-title">Adicionar Ã  playlist</h2>
        <p data-playlist-dialog-episode></p>
        <label for="playlist-select">Escolhe uma playlist</label>
        <select id="playlist-select" data-playlist-select></select>
        <div class="playlist-dialog-actions">
            <button class="btn btn-outline" type="button" data-playlist-dialog-close>Cancelar</button>
            <button class="btn" type="button" data-playlist-confirm>Adicionar</button>
        </div>
        <form class="playlist-create-form" data-playlist-dialog-create style="margin-top:16px; width:100%;">
            <input name="name" type="text" maxlength="48" placeholder="Ou cria uma playlist nova" aria-label="Nome da nova playlist" required>
            <button class="btn" type="submit">Criar</button>
        </form>
    </dialog>
    <div class="mini-player" data-mini-player hidden role="region" aria-label="Leitor de Ã¡udio Aurora">
        <div class="player-track">
            <img src="" alt="" data-player-cover>
            <div class="player-track-copy">
                <strong data-player-title>Escolhe um episÃ³dio</strong>
                <span data-player-collection>Aurora Podcast</span>
            </div>
        </div>
        <div class="player-controls">
            <button type="button" data-player-back aria-label="Recuar 15 segundos">âˆ’15</button>
            <button type="button" data-player-toggle aria-label="Reproduzir">â–¶</button>
            <button type="button" data-player-forward aria-label="AvanÃ§ar 15 segundos">+15</button>
        </div>
        <div class="player-timeline">
            <time data-player-current>0:00</time>
            <input class="player-range" type="range" min="0" max="0" value="0" step="1" data-player-progress aria-label="Progresso do episÃ³dio">
            <time data-player-duration>0:00</time>
        </div>
        <label class="player-volume">
            <span>Volume</span>
            <input class="player-range" type="range" min="0" max="1" value="0.8" step="0.05" data-player-volume aria-label="Volume">
        </label>
        <button class="player-close" type="button" data-player-close aria-label="Fechar leitor">Ã—</button>
        <audio class="player-audio" data-audio-element preload="metadata"></audio>
    </div>
    <div class="app-status" data-app-status role="status" aria-live="polite"></div>
    @vite('resources/js/app.js')
</body>
</html>
