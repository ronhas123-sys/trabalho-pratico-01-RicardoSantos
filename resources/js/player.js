const playbackProgressKey = 'aurora:playback-progress';

export function initializePlayer(announce) {
    const audio = document.querySelector('[data-audio-element]');
    const player = document.querySelector('[data-mini-player]');
    const progressInput = document.querySelector('[data-player-progress]');
    const toggleButton = document.querySelector('[data-player-toggle]');
    const progress = readProgress(announce);
    let currentEpisode = null;
    let currentQueue = [];
    let queueIndex = 0;
    let lastSavedAt = 0;

    if (!audio || !player || !progressInput || !toggleButton) {
        return;
    }

    function updateProgressDisplay() {
        const duration = Number.isFinite(audio.duration) ? audio.duration : 0;
        const currentTime = Number.isFinite(audio.currentTime) ? audio.currentTime : 0;
        progressInput.max = String(Math.floor(duration));
        progressInput.value = String(Math.floor(currentTime));
        player.querySelector('[data-player-current]').textContent = formatTime(currentTime);
        player.querySelector('[data-player-duration]').textContent = formatTime(duration);
        toggleButton.textContent = audio.paused ? '▶' : '❚❚';
        toggleButton.setAttribute('aria-label', audio.paused ? 'Reproduzir' : 'Pausar');
    }

    function saveCurrentProgress(force = false) {
        if (!currentEpisode || !Number.isFinite(audio.duration) || audio.duration <= 0 || audio.currentTime <= 0) {
            return;
        }

        const now = Date.now();
        if (!force && now - lastSavedAt < 5000) {
            return;
        }

        lastSavedAt = now;
        progress[currentEpisode.id] = {
            episode: currentEpisode,
            currentTime: audio.currentTime,
            duration: audio.duration,
            updatedAt: now,
        };
        const orderedEntries = Object.entries(progress)
            .sort(([, first], [, second]) => second.updatedAt - first.updatedAt)
            .slice(0, 12);
        const retainedIds = new Set(orderedEntries.map(([episodeId]) => episodeId));
        Object.keys(progress).forEach((episodeId) => {
            if (!retainedIds.has(episodeId)) {
                delete progress[episodeId];
            }
        });

        try {
            window.localStorage.setItem(playbackProgressKey, JSON.stringify(Object.fromEntries(orderedEntries)));
            renderResumeEpisodes(progress);
        } catch (error) {
            console.error('Could not save listening progress.', error);
            announce('Não foi possível guardar o progresso de audição neste navegador.');
        }
    }

    function playEpisode(button) {
        const episode = episodeFromButton(button);
        const queue = readQueue(button);
        currentQueue = queue.length > 0 ? queue : [episode];
        queueIndex = Math.max(0, currentQueue.findIndex((queuedEpisode) => queuedEpisode.id === episode.id));
        startEpisode(episode);
    }

    function startEpisode(episode) {
        const source = safeAudioSource(episode.audioUrl);
        if (!source) {
            announce('Este episódio ainda não tem áudio disponível.');
            return;
        }

        const sameEpisode = currentEpisode?.id === episode.id;
        if (!sameEpisode) {
            if (!audio.paused) {
                saveCurrentProgress(true);
                audio.pause();
            }
            currentEpisode = episode;
            audio.src = source;
            const saved = progress[episode.id];
            if (saved && Number.isFinite(saved.currentTime)) {
                audio.addEventListener('loadedmetadata', () => {
                    if (audio.duration > saved.currentTime) {
                        audio.currentTime = saved.currentTime;
                    }
                }, { once: true });
            }
            player.querySelector('[data-player-title]').textContent = episode.title;
            player.querySelector('[data-player-collection]').textContent = episode.collection;
            const cover = player.querySelector('[data-player-cover]');
            cover.src = safeAssetSource(episode.cover);
            cover.alt = `Capa do episódio ${episode.title}`;
            player.hidden = false;
            audio.load();
        }

        audio.play().catch((error) => {
            console.error('Could not play the selected episode.', error);
            announce('Não foi possível reproduzir este áudio. Verifica o ficheiro e tenta novamente.');
        });
    }

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const playButton = event.target.closest('[data-player-episode]');
        if (playButton) {
            playEpisode(playButton);
            return;
        }

        if (event.target.closest('[data-player-toggle]')) {
            if (audio.paused) {
                audio.play().catch((error) => {
                    console.error('Could not resume episode playback.', error);
                    announce('Não foi possível retomar este áudio.');
                });
            } else {
                audio.pause();
            }
            return;
        }

        const skipButton = event.target.closest('[data-player-back], [data-player-forward]');
        if (skipButton && Number.isFinite(audio.duration)) {
            const offset = skipButton.hasAttribute('data-player-back') ? -15 : 15;
            audio.currentTime = Math.max(0, Math.min(audio.duration, audio.currentTime + offset));
            saveCurrentProgress(true);
            return;
        }

        if (event.target.closest('[data-player-close]')) {
            audio.pause();
            player.hidden = true;
        }
    });

    progressInput.addEventListener('input', () => {
        if (Number.isFinite(audio.duration)) {
            audio.currentTime = Number(progressInput.value);
            saveCurrentProgress(true);
        }
    });

    const volumeInput = document.querySelector('[data-player-volume]');
    if (volumeInput) {
        audio.volume = Number(volumeInput.value);
        volumeInput.addEventListener('input', () => {
            audio.volume = Number(volumeInput.value);
        });
    }

    audio.addEventListener('loadedmetadata', updateProgressDisplay);
    audio.addEventListener('timeupdate', () => {
        updateProgressDisplay();
        saveCurrentProgress();
    });
    audio.addEventListener('play', updateProgressDisplay);
    audio.addEventListener('pause', () => {
        updateProgressDisplay();
        saveCurrentProgress(true);
    });
    audio.addEventListener('ended', () => {
        delete progress[currentEpisode.id];
        try {
            window.localStorage.setItem(playbackProgressKey, JSON.stringify(progress));
            renderResumeEpisodes(progress);
        } catch (error) {
            console.error('Could not clear completed listening progress.', error);
            announce('O áudio terminou, mas não foi possível atualizar o progresso guardado.');
        }
        updateProgressDisplay();

        const nextEpisode = currentQueue[queueIndex + 1];
        if (nextEpisode) {
            queueIndex += 1;
            startEpisode(nextEpisode);
        }
    });
    audio.addEventListener('error', () => {
        announce('O ficheiro de áudio não pôde ser carregado.');
    });
    window.addEventListener('pagehide', () => saveCurrentProgress(true));

    document.querySelectorAll('[data-player-episode]').forEach((button) => {
        if (!button.dataset.episodeAudio) {
            button.disabled = true;
        }
    });

    renderResumeEpisodes(progress);
}

function readProgress(announce) {
    try {
        const value = window.localStorage.getItem(playbackProgressKey);
        if (!value) {
            return {};
        }

        const parsed = JSON.parse(value);
        if (!parsed || typeof parsed !== 'object' || Array.isArray(parsed)) {
            throw new Error('Stored listening progress has an invalid format.');
        }

        return parsed;
    } catch (error) {
        console.error('Could not read listening progress.', error);
        announce('Não foi possível ler o progresso de audição guardado.');
        return {};
    }
}

function renderResumeEpisodes(progress) {
    const section = document.querySelector('[data-resume-section]');
    const list = document.querySelector('[data-resume-list]');
    if (!section || !list) {
        return;
    }

    const resumable = Object.values(progress)
        .filter((entry) => (
            entry.episode
            && entry.episode.audioUrl
            && Number.isFinite(entry.currentTime)
            && Number.isFinite(entry.duration)
            && entry.currentTime > 0
            && entry.duration > entry.currentTime
        ))
        .sort((first, second) => second.updatedAt - first.updatedAt)
        .slice(0, 3);

    list.replaceChildren();
    section.hidden = resumable.length === 0;

    resumable.forEach((entry) => {
        const episode = entry.episode;
        const card = document.createElement('article');
        card.className = 'resume-card';
        const cover = document.createElement('img');
        cover.src = safeAssetSource(episode.cover);
        cover.alt = '';

        const copy = document.createElement('div');
        copy.className = 'resume-card-copy';
        const title = document.createElement('a');
        title.href = safeEpisodeUrl(episode.url);
        title.textContent = episode.title;
        const details = document.createElement('span');
        details.textContent = `${episode.collection} · ${formatTime(entry.currentTime)} por ouvir`;
        const progressTrack = document.createElement('div');
        progressTrack.className = 'resume-progress';
        const progressFill = document.createElement('span');
        const percentage = Math.min(100, Math.max(0, (entry.currentTime / entry.duration) * 100));
        progressFill.style.width = `${percentage}%`;
        progressTrack.append(progressFill);
        copy.append(title, details, progressTrack);

        const playButton = document.createElement('button');
        playButton.className = 'resume-play';
        playButton.type = 'button';
        playButton.textContent = '▶';
        setPlayerData(playButton, episode);
        card.append(cover, copy, playButton);
        list.append(card);
    });
}

function setPlayerData(button, episode) {
    button.dataset.playerEpisode = '';
    button.dataset.episodeId = episode.id;
    button.dataset.episodeTitle = episode.title || 'Episódio Aurora';
    button.dataset.episodeUrl = episode.url || '';
    button.dataset.episodeCover = episode.cover || '';
    button.dataset.episodeCollection = episode.collection || 'Aurora Podcast';
    button.dataset.episodeDuration = episode.duration || '';
    button.dataset.episodeAudio = episode.audioUrl || '';
    button.setAttribute('aria-label', `Retomar ${episode.title || 'episódio'}`);
}

function episodeFromButton(button) {
    return {
        id: button.dataset.episodeId,
        title: button.dataset.episodeTitle || 'Episódio Aurora',
        url: button.dataset.episodeUrl || '',
        cover: button.dataset.episodeCover || '',
        collection: button.dataset.episodeCollection || 'Aurora Podcast',
        duration: button.dataset.episodeDuration || '',
        audioUrl: button.dataset.episodeAudio || '',
    };
}

function readQueue(button) {
    if (!button.dataset.playerQueue) {
        return [];
    }

    try {
        const queue = JSON.parse(button.dataset.playerQueue);
        if (!Array.isArray(queue)) {
            throw new Error('The playback queue has an invalid format.');
        }

        return queue.filter((episode) => (
            episode
            && typeof episode.id === 'string'
            && typeof episode.audioUrl === 'string'
            && safeAudioSource(episode.audioUrl)
        ));
    } catch (error) {
        console.error('Could not read the playback queue.', error);
        return [];
    }
}

function safeAudioSource(value) {
    try {
        const url = new URL(value, window.location.origin);
        if (!['http:', 'https:'].includes(url.protocol)) {
            return '';
        }
        if (url.origin !== window.location.origin && url.protocol !== 'https:') {
            return '';
        }
        return url.href;
    } catch {
        return '';
    }
}

function safeAssetSource(value) {
    try {
        const url = new URL(value, window.location.origin);
        return url.origin === window.location.origin ? url.href : '';
    } catch {
        return '';
    }
}

function safeEpisodeUrl(value) {
    try {
        const url = new URL(value, window.location.origin);
        return url.origin === window.location.origin && url.pathname.startsWith('/episodios/') ? url.href : '#';
    } catch {
        return '#';
    }
}

function formatTime(seconds) {
    if (!Number.isFinite(seconds) || seconds < 0) {
        return '0:00';
    }

    const totalSeconds = Math.floor(seconds);
    const hours = Math.floor(totalSeconds / 3600);
    const minutes = Math.floor((totalSeconds % 3600) / 60);
    const remainder = totalSeconds % 60;

    if (hours > 0) {
        return `${hours}:${String(minutes).padStart(2, '0')}:${String(remainder).padStart(2, '0')}`;
    }

    return `${minutes}:${String(remainder).padStart(2, '0')}`;
}
