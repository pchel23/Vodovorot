document.addEventListener('DOMContentLoaded', () => {
    const violationOverlay = document.getElementById('dark-overlay-violation');
    const violationForm = document.getElementById('violation-form');
    const openReportBtn = document.getElementById('report-video-btn');
    const closeReportBtn = document.getElementById('close-violation-btn');
    const playlistOverlay = document.getElementById('dark-overlay-playlist');
    const playlistList = document.getElementById('playlist-list');
    const createForm = document.getElementById('create-playlist-form');
    const openPlaylistBtn = document.getElementById('add-to-playlist-btn');
    const closePlaylistBtn = document.getElementById('close-playlist-btn');

    //Жалобы
    function closeViolationModal() {
        violationOverlay.style.display = 'none';
        violationForm.reset();
    }

    if (openReportBtn) {
        openReportBtn.onclick = () => {
            violationOverlay.style.display = 'flex';
        };
    }

    closeReportBtn.onclick = closeViolationModal;
    violationOverlay.onclick = (e) => {
        if (e.target === violationOverlay) closeViolationModal();
    };

    violationForm.onsubmit = async (e) => {
        e.preventDefault();

        const response = await fetch(violationForm.action, {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: new FormData(violationForm)
        });

        if (response.status === 401) {
            alert('Войдите в аккаунт, чтобы отправить жалобу');
            return;
        }

        if (!response.ok) {
            alert('Не удалось отправить жалобу');
            return;
        }

        alert('Спасибо! Ваша жалоба отправлена.');
        closeViolationModal();
    };

    //Плейлисты
    function closePlaylistModal() {
        playlistOverlay.style.display = 'none';
        createForm.reset();
    }

    if (openPlaylistBtn) {
        openPlaylistBtn.onclick = () => {
            playlistOverlay.style.display = 'flex';
        };
    }

    closePlaylistBtn.onclick = closePlaylistModal;
    playlistOverlay.onclick = (e) => {
        if (e.target === playlistOverlay) closePlaylistModal();
    };

    async function saveToPlaylist(payload) {
        const response = await fetch(playlistList.dataset.url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': playlistList.dataset.token
            },
            body: JSON.stringify(payload)
        });

        if (response.status === 401) {
            alert('Войдите в аккаунт, чтобы использовать плейлисты');
            return;
        }

        const data = await response.json();
        if (!response.ok) {
            alert(data.message || 'Ошибка при сохранении в плейлист');
            return;
        }

        if (data.is_new) {
            document.getElementById('no-playlists-msg')?.remove();
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'playlist-item-btn';
            btn.dataset.playlistId = data.playlist.id;
            btn.textContent = data.playlist.playlist_name;
            playlistList.prepend(btn);
        }

        alert(data.message);
        closePlaylistModal();
    }

    playlistList.onclick = (e) => {
        if (e.target.classList.contains('playlist-item-btn')) {
            saveToPlaylist({ playlist_id: e.target.dataset.playlistId });
        }
    };

    createForm.onsubmit = (e) => {
        e.preventDefault();
        const name = createForm.playlist_name.value.trim();
        if (name) {
            saveToPlaylist({ playlist_name: name });
        }
    };
});
