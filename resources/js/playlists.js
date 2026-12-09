const playlistsKey = 'aurora:playlists';

export function initializePlaylists(announce) {
    const dialog = document.querySelector('[data-playlist-dialog]');
    const playlistSelect = document.querySelector('[data-playlist-select]');
    const playlistList = document.querySelector('[data-playlist-list]');
    const playlistEmpty = document.querySelector('[data-playlist-empty]');
    const episodeLibrary = readEpisodeLibrary();
    let playlists = readPlaylists();
    let episodeToAdd = null;

    function readPlaylists() {
        try {
            const value = window.localStorage.getItem(playlistsKey);
            if (!value) {
                return [];
            }

            const parsed = JSON.parse(value);
            if (!Array.isArray(parsed) || parsed.some((playlist) => (
                typeof playlist.id !== 'string'
                || typeof playlist.name !== 'string'
                || !Array.isArray(playlist.episodes)
            ))) {
                throw new Error('Stored playlists have an invalid format.');
            }

            return parsed;
        } catch (error) {
            console.error('Could not read the playlist library.', error);
            announce('Não foi possível ler as playlists guardadas neste navegador.');
            return [];
        }
    }

    function savePlaylists(nextPlaylists) {
        try {
            window.localStorage.setItem(playlistsKey, JSON.stringify(nextPlaylists));
            playlists = nextPlaylists;
            renderPlaylists();
            updatePlaylistSelect();
            return true;
        } catch (error) {
            console.error('Could not save the playlist library.', error);
            announce('Não foi possível guardar a playlist. Verifica as definições do navegador.');
            return false;
        }
    }

    function createPlaylist(name, episode = null) {
        const cleanedName = name.trim().slice(0, 48);
        if (!cleanedName) {
            announce('Escreve um nome para a playlist.');
            return false;
        }

        if (playlists.some((playlist) => playlist.name.toLocaleLowerCase() === cleanedName.toLocaleLowerCase())) {
            announce('Já existe uma playlist com esse nome.');
            return false;
        }

        const playlist = {
            id: createId(),
            name: cleanedName,
            episodes: episode ? [episode] : [],
            updatedAt: Date.now(),
        };

        if (!savePlaylists([...playlists, playlist])) {
            return false;
        }

        announce(episode ? 'Playlist criada e episódio adicionado.' : 'Playlist criada.');
        return true;
    }

    function updatePlaylistSelect() {
        if (!playlistSelect) {
            return;
        }

        playlistSelect.replaceChildren();
        playlists.forEach((playlist) => {
            const option = document.createElement('option');
            option.value = playlist.id;
            option.textContent = playlist.name;
            playlistSelect.append(option);
        });
    }

    function renderPlaylists() {
        if (!playlistList || !playlistEmpty) {
            return;
        }

        playlistList.replaceChildren();
        playlistEmpty.hidden = playlists.length > 0;

        playlists.forEach((playlist) => {
            const card = document.createElement('section');
            card.className = 'playlist-card';

            const heading = document.createElement('div');
            heading.className = 'playlist-card-heading';
            const headingCopy = document.createElement('div');
            const title = document.createElement('h2');
            title.textContent = playlist.name;
            const count = document.createElement('p');
            count.textContent = `${playlist.episodes.length} ${playlist.episodes.length === 1 ? 'episódio' : 'episódios'}`;
            headingCopy.append(title, count);

            const actions = document.createElement('div');
            actions.className = 'playlist-card-actions';
            const playableEpisodes = playlist.episodes.filter((episode) => episode.audioUrl);
            const firstEpisode = playableEpisodes[0];
            const playButton = document.createElement('button');
            playButton.className = 'playlist-play';
            playButton.type = 'button';
            playButton.textContent = firstEpisode && firstEpisode.audioUrl ? 'Ouvir playlist' : 'Áudio em preparação';
            playButton.disabled = !firstEpisode || !firstEpisode.audioUrl;
            if (firstEpisode && firstEpisode.audioUrl) {
                setPlayerData(playButton, firstEpisode, playableEpisodes);
            }
            actions.append(playButton);

            const deleteButton = document.createElement('button');
            deleteButton.className = 'playlist-delete';
            deleteButton.type = 'button';
            deleteButton.dataset.deletePlaylist = playlist.id;
            deleteButton.textContent = 'Apagar playlist';
            actions.append(deleteButton);
            heading.append(headingCopy, actions);
            card.append(heading);

            playlist.episodes.forEach((storedEpisode) => {
                const episode = episodeLibrary.get(storedEpisode.id) || storedEpisode;
                const row = document.createElement('div');
                row.className = 'playlist-entry';

                const main = document.createElement('a');
                main.className = 'playlist-entry-main';
                main.href = safeEpisodeUrl(episode.url) || '#';
                const cover = document.createElement('img');
                cover.src = safeAssetUrl(episode.cover) || '';
                cover.alt = '';
                const copy = document.createElement('span');
                copy.className = 'playlist-entry-copy';
                const name = document.createElement('strong');
                name.textContent = episode.title || 'Episódio';
                const metadata = document.createElement('span');
                metadata.textContent = [episode.collection, episode.duration].filter(Boolean).join(' · ');
                copy.append(name, metadata);
                main.append(cover, copy);
                row.append(main);

                const rowActions = document.createElement('div');
                rowActions.className = 'playlist-entry-actions';
                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.dataset.removeEpisode = playlist.id;
                removeButton.dataset.episodeId = episode.id;
                removeButton.textContent = 'Remover';
                rowActions.append(removeButton);

                if (episode.audioUrl) {
                    const playEpisodeButton = document.createElement('button');
                    playEpisodeButton.type = 'button';
                    playEpisodeButton.textContent = 'Ouvir';
                    setPlayerData(playEpisodeButton, episode);
                    rowActions.append(playEpisodeButton);
                }

                row.append(rowActions);
                card.append(row);
            });

            playlistList.append(card);
        });
    }

    function setPlayerData(button, episode, queue = []) {
        button.dataset.playerEpisode = '';
        button.dataset.episodeId = episode.id;
        button.dataset.episodeTitle = episode.title || 'Episódio Aurora';
        button.dataset.episodeUrl = episode.url || '';
        button.dataset.episodeCover = episode.cover || '';
        button.dataset.episodeCollection = episode.collection || 'Aurora Podcast';
        button.dataset.episodeDuration = episode.duration || '';
        button.dataset.episodeAudio = episode.audioUrl || '';
        if (queue.length > 0) {
            button.dataset.playerQueue = JSON.stringify(queue);
        }
        button.setAttribute('aria-label', `Ouvir ${episode.title || 'episódio'}`);
    }

    function openPlaylistDialog(button) {
        if (!dialog) {
            announce('Não foi possível abrir as playlists.');
            return;
        }

        episodeToAdd = episodeFromButton(button);
        const episodeLabel = dialog.querySelector('[data-playlist-dialog-episode]');
        if (episodeLabel) {
            episodeLabel.textContent = episodeToAdd.title;
        }
        updatePlaylistSelect();
        dialog.showModal();
    }

    function addEpisodeToPlaylist(playlistId) {
        const playlist = playlists.find((candidate) => candidate.id === playlistId);
        if (!playlist || !episodeToAdd) {
            announce('Escolhe uma playlist válida.');
            return false;
        }

        if (playlist.episodes.some((episode) => episode.id === episodeToAdd.id)) {
            announce('Este episódio já está nessa playlist.');
            return false;
        }

        const updated = playlists.map((candidate) => (
            candidate.id === playlistId
                ? { ...candidate, episodes: [...candidate.episodes, episodeToAdd], updatedAt: Date.now() }
                : candidate
        ));

        if (!savePlaylists(updated)) {
            return false;
        }

        announce('Episódio adicionado à playlist.');
        return true;
    }

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const addButton = event.target.closest('[data-add-to-playlist]');
        if (addButton) {
            openPlaylistDialog(addButton);
            return;
        }

        if (event.target.closest('[data-playlist-dialog-close]')) {
            dialog?.close();
            return;
        }

        if (event.target.closest('[data-playlist-confirm]')) {
            if (playlistSelect && addEpisodeToPlaylist(playlistSelect.value)) {
                dialog.close();
            }
            return;
        }

        const deleteButton = event.target.closest('[data-delete-playlist]');
        if (deleteButton) {
            const nextPlaylists = playlists.filter((playlist) => playlist.id !== deleteButton.dataset.deletePlaylist);
            if (savePlaylists(nextPlaylists)) {
                announce('Playlist apagada.');
            }
            return;
        }

        const removeButton = event.target.closest('[data-remove-episode]');
        if (removeButton) {
            const { removeEpisode: playlistId, episodeId } = removeButton.dataset;
            const nextPlaylists = playlists.map((playlist) => (
                playlist.id === playlistId
                    ? { ...playlist, episodes: playlist.episodes.filter((episode) => episode.id !== episodeId) }
                    : playlist
            ));
            if (savePlaylists(nextPlaylists)) {
                announce('Episódio removido da playlist.');
            }
        }
    });

    document.querySelectorAll('[data-playlist-page-create], [data-playlist-dialog-create]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const nameInput = form.querySelector('[name="name"]');
            if (!nameInput) {
                return;
            }

            const created = createPlaylist(nameInput.value, form.hasAttribute('data-playlist-dialog-create') ? episodeToAdd : null);
            if (created) {
                form.reset();
                if (form.hasAttribute('data-playlist-dialog-create')) {
                    dialog?.close();
                }
            }
        });
    });

    window.addEventListener('storage', (event) => {
        if (event.key !== playlistsKey) {
            return;
        }

        playlists = readPlaylists();
        renderPlaylists();
        updatePlaylistSelect();
    });

    renderPlaylists();
    updatePlaylistSelect();
}

function readEpisodeLibrary() {
    const source = document.querySelector('[data-episode-library]');
    if (!source) {
        return new Map();
    }

    try {
        const episodes = JSON.parse(source.textContent || '[]');
        return new Map(episodes.map((episode) => [String(episode.id), episode]));
    } catch (error) {
        console.error('Could not read the episode library for playlists.', error);
        return new Map();
    }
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

function safeEpisodeUrl(value) {
    try {
        const url = new URL(value, window.location.origin);
        return url.origin === window.location.origin && url.pathname.startsWith('/episodios/') ? url.href : null;
    } catch {
        return null;
    }
}

function safeAssetUrl(value) {
    try {
        const url = new URL(value, window.location.origin);
        return url.origin === window.location.origin ? url.href : null;
    } catch {
        return null;
    }
}

function createId() {
    if (window.crypto && typeof window.crypto.randomUUID === 'function') {
        return window.crypto.randomUUID();
    }

    return `${Date.now()}-${Math.random().toString(16).slice(2)}`;
}
