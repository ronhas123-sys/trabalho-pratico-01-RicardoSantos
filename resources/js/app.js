import { initializePlayer } from './player';
import { initializePlaylists } from './playlists';

const savedEpisodesKey = 'aurora:saved-episodes';
const statusMessage = document.querySelector('[data-app-status]');
let savedEpisodes = new Set();
let statusTimeout;

function announce(message) {
    if (!statusMessage) return;

    statusMessage.textContent = message;
    statusMessage.classList.add('is-visible');
    window.clearTimeout(statusTimeout);
    statusTimeout = window.setTimeout(() => {
        statusMessage.classList.remove('is-visible');
    }, 2800);
}

function readSavedEpisodes() {
    try {
        const saved = window.localStorage.getItem(savedEpisodesKey) || '';
        return new Set(saved.split(',').filter((id) => /^\d+$/.test(id)));
    } catch (error) {
        console.error('Could not read the saved episode list.', error);
        announce('O navegador não permitiu aceder à tua lista guardada.');
        return new Set();
    }
}

function writeSavedEpisodes(episodes) {
    try {
        window.localStorage.setItem(savedEpisodesKey, [...episodes].join(','));
        return true;
    } catch (error) {
        console.error('Could not save the episode list.', error);
        announce('Não foi possível guardar. Verifica as definições do navegador.');
        return false;
    }
}

function updateSavedEpisodes() {
    document.querySelectorAll('[data-bookmark-id]').forEach((button) => {
        const isSaved = savedEpisodes.has(button.dataset.bookmarkId);
        const episodeTitle = button.dataset.episodeTitle || 'episódio';
        const label = isSaved ? `Remover ${episodeTitle} da minha lista` : `Guardar ${episodeTitle} na minha lista`;

        button.classList.toggle('is-saved', isSaved);
        button.setAttribute('aria-pressed', String(isSaved));
        button.setAttribute('aria-label', label);

        const icon = button.querySelector('[aria-hidden="true"]');
        if (icon) icon.textContent = isSaved ? '♥' : '♡';
    });

    document.querySelectorAll('[data-saved-count]').forEach((badge) => {
        badge.textContent = String(savedEpisodes.size);
        badge.hidden = savedEpisodes.size === 0;
    });

    const savedList = document.querySelector('[data-episode-list][data-saved-only="true"]');
    if (!savedList) return;

    let visibleCount = 0;
    savedList.querySelectorAll('[data-episode-card]').forEach((card) => {
        const isSaved = savedEpisodes.has(card.dataset.episodeId);
        card.hidden = !isSaved;
        if (isSaved) visibleCount += 1;
    });

    const count = document.querySelector('[data-visible-episode-count]');
    const label = document.querySelector('[data-visible-episode-label]');
    const emptyState = document.querySelector('[data-saved-empty-state]');
    const emptyTitle = document.querySelector('[data-saved-empty-title]');
    const emptyCopy = document.querySelector('[data-saved-empty-copy]');
    const hasSearchResults = Number(savedList.dataset.resultCount) > 0;

    if (count) count.textContent = String(visibleCount);
    if (label) label.textContent = visibleCount === 1 ? 'episódio guardado' : 'episódios guardados';
    if (emptyState) emptyState.hidden = visibleCount > 0;

    if (!hasSearchResults && emptyTitle && emptyCopy) {
        emptyTitle.textContent = 'Não encontrámos episódios';
        emptyCopy.textContent = 'Tenta outras palavras ou escolhe um tema diferente.';
    }
}

savedEpisodes = readSavedEpisodes();
updateSavedEpisodes();

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) return;

    const button = event.target.closest('[data-bookmark-id]');
    if (!button) return;

    const episodeId = button.dataset.bookmarkId;
    const nextSavedEpisodes = new Set(savedEpisodes);
    const removing = nextSavedEpisodes.has(episodeId);

    if (removing) {
        nextSavedEpisodes.delete(episodeId);
    } else {
        nextSavedEpisodes.add(episodeId);
    }

    if (!writeSavedEpisodes(nextSavedEpisodes)) return;

    savedEpisodes = nextSavedEpisodes;
    updateSavedEpisodes();
    announce(removing ? 'Episódio removido da tua lista.' : 'Episódio guardado para mais tarde.');
});

window.addEventListener('storage', (event) => {
    if (event.key !== savedEpisodesKey) return;
    savedEpisodes = readSavedEpisodes();
    updateSavedEpisodes();
});

document.querySelectorAll('[data-share-url]').forEach((button) => {
    button.addEventListener('click', async () => {
        const shareData = {
            title: button.dataset.shareTitle || document.title,
            url: button.dataset.shareUrl,
        };

        if (navigator.share) {
            try {
                await navigator.share(shareData);
            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error('Could not share the episode.', error);
                    announce('Não foi possível partilhar o episódio.');
                }
            }
            return;
        }

        if (navigator.clipboard && window.isSecureContext) {
            try {
                await navigator.clipboard.writeText(shareData.url);
                announce('Link do episódio copiado.');
            } catch (error) {
                console.error('Could not copy the episode link.', error);
                window.prompt('Copia o link do episódio:', shareData.url);
            }
            return;
        }

        window.prompt('Copia o link do episódio:', shareData.url);
    });
});

initializePlayer(announce);
initializePlaylists(announce);
