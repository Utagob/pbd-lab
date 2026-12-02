const editOffcanvasEl = document.getElementById('offcanvasEditPlaylist');
const playMusicOffcanvasEl = document.getElementById('offcanvasPlayMusic');
const playMusicLabelEl = document.getElementById('offcanvasPlayMusicLabel');
const playMusicBodyEl = document.getElementById('offcanvasPlayMusicBody');
const editPlaylistLabelEl = document.getElementById('offcanvasEditPlaylistLabel');
const editPlaylistIdInput = document.getElementById('editPlaylistIdInput');
const editPlaylistHiddenInputs = document.getElementById('editPlaylistHiddenInputs');
const editPlaylistForm = document.getElementById('editPlaylistForm');
const modeAddRadio = document.getElementById('modeAdd');
const modeRemoveRadio = document.getElementById('modeRemove');

const filterMenu = document.getElementById('playlistFilterMenu');
const filterLabel = document.getElementById('selectedFilterLabel');
const defaultItem = document.getElementById('defaultFilterItem');
const tracksSelect = document.getElementById('playlistTracksSelect');

const spoticData = window.SPOTIC_DATA || { playlists: {}, reopenPlaylistId: null };
let currentPlaylistId = null;
let activeFilterValue = '';
let pendingAddIds = new Set();
let pendingRemoveIds = new Set();

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function renderPlayMusicOffcanvas(playlistId) {
    const playlist = spoticData.playlists[playlistId];
    if (!playlist || !playMusicLabelEl || !playMusicBodyEl) return;

    currentPlaylistId = Number(playlistId);
    playMusicLabelEl.textContent = playlist.name;

    if (!playlist.songs || playlist.songs.length === 0) {
        playMusicBodyEl.innerHTML = '<p class="text-body-secondary mb-0">No songs in this playlist.</p>';
        return;
    }

    playMusicBodyEl.innerHTML = playlist.songs.map((song) => {
        const title = escapeHtml(song.Nume);
        const artist = escapeHtml(song.Pseudonim || '');
        const duration = escapeHtml(song.formattedDuration);
        const imgSrc = escapeHtml(song.melodieImage);

        return `
            <span class="d-flex flex-row align-items-center justify-content-between alert alert-secondary">
                <div class="m-0 d-flex align-items-center">
                    <span class="music d-inline-flex align-items-center justify-content-center">
                        <img class="music-img rounded-circle" src="${imgSrc}" alt="${title}">
                    </span>
                    <div class="ms-2">
                        <p class="fs-5 mb-0 lh-sm">${title}</p>
                        <small class="text-body-secondary">${artist}</small>
                    </div>
                </div>
                <div class="m-0">
                    <p class="fs-5 m-0">${duration}</p>
                </div>
            </span>
        `;
    }).join('');
}

function renderEditTrackOptions() {
    if (!tracksSelect || currentPlaylistId === null) return;
    const playlist = spoticData.playlists[currentPlaylistId];
    if (!playlist) return;

    const isRemoveMode = Boolean(modeRemoveRadio && modeRemoveRadio.checked);
    const sourceList = isRemoveMode ? (playlist.songs || []) : (playlist.availableSongs || []);
    const selectedSet = isRemoveMode ? pendingRemoveIds : pendingAddIds;

    tracksSelect.innerHTML = '';

    sourceList.forEach((song) => {
        const songId = Number(song.Id_melodie);
        const genre = String(song.Genul || '').toLowerCase();
        const matchesGenre = !activeFilterValue || genre === activeFilterValue;

        const option = document.createElement('option');
        option.value = String(songId);
        option.dataset.genre = genre;
        option.dataset.img = song.melodieImage || '';
        option.dataset.duration = song.formattedDuration || '';
        option.textContent = `${song.Nume} — ${song.formattedDuration}`;
        option.hidden = !matchesGenre;
        option.selected = matchesGenre && selectedSet.has(songId);

        tracksSelect.appendChild(option);
    });
}

function openEditOffcanvasForCurrentPlaylist() {
    const playlist = spoticData.playlists[currentPlaylistId];
    if (!playlist) return;

    pendingAddIds = new Set();
    pendingRemoveIds = new Set();

    if (editPlaylistLabelEl) {
        editPlaylistLabelEl.textContent = playlist.name;
    }
    if (editPlaylistIdInput) {
        editPlaylistIdInput.value = String(playlist.id);
    }
    if (modeAddRadio) {
        modeAddRadio.checked = true;
    }

    renderEditTrackOptions();
}

document.querySelectorAll('.open-playlist-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
        const id = Number(btn.dataset.playlistId);
        renderPlayMusicOffcanvas(id);
    });
});

if (editOffcanvasEl) {
    editOffcanvasEl.addEventListener('show.bs.offcanvas', () => {
        openEditOffcanvasForCurrentPlaylist();
    });
}

if (modeAddRadio) {
    modeAddRadio.addEventListener('change', () => {
        if (modeAddRadio.checked) {
            renderEditTrackOptions();
        }
    });
}

if (modeRemoveRadio) {
    modeRemoveRadio.addEventListener('change', () => {
        if (modeRemoveRadio.checked) {
            renderEditTrackOptions();
        }
    });
}

if (tracksSelect) {
    tracksSelect.addEventListener('change', () => {
        const isRemoveMode = Boolean(modeRemoveRadio && modeRemoveRadio.checked);
        const targetSet = isRemoveMode ? pendingRemoveIds : pendingAddIds;

        Array.from(tracksSelect.options).forEach((option) => {
            if (option.hidden) return;
            const id = Number(option.value);
            if (option.selected) {
                targetSet.add(id);
            } else {
                targetSet.delete(id);
            }
        });
    });
}

if (editPlaylistForm && editPlaylistHiddenInputs) {
    editPlaylistForm.addEventListener('submit', () => {
        editPlaylistHiddenInputs.innerHTML = '';

        pendingAddIds.forEach((id) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'add-tracks[]';
            input.value = String(id);
            editPlaylistHiddenInputs.appendChild(input);
        });

        pendingRemoveIds.forEach((id) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'remove-tracks[]';
            input.value = String(id);
            editPlaylistHiddenInputs.appendChild(input);
        });
    });
}

if (filterMenu && filterLabel && defaultItem) {
    const defaultLabel = filterLabel.textContent.trim();

    filterMenu.querySelectorAll('.dropdown-item').forEach((item) => {
        item.addEventListener('click', () => {
            const filterValue = (item.dataset.filter || '').toLowerCase();
            const parentLi = item.closest('li');
            activeFilterValue = filterValue;

            filterMenu.querySelectorAll('li').forEach((li) => {
                if (li !== defaultItem) {
                    li.classList.remove('d-none');
                }
            });

            if (!filterValue) {
                filterLabel.textContent = defaultLabel;
                defaultItem.classList.add('d-none');
            } else {
                filterLabel.textContent = item.textContent.trim();
                parentLi.classList.add('d-none');
                defaultItem.classList.remove('d-none');
                filterMenu.prepend(defaultItem);
            }

            if (tracksSelect) {
                const isRemoveMode = Boolean(modeRemoveRadio && modeRemoveRadio.checked);
                const targetSet = isRemoveMode ? pendingRemoveIds : pendingAddIds;

                Array.from(tracksSelect.options).forEach((option) => {
                    const genre = (option.dataset.genre || '').toLowerCase();
                    const matches = !filterValue || genre === filterValue;
                    option.hidden = !matches;
                    if (!matches) {
                        option.selected = false;
                        targetSet.delete(Number(option.value));
                    }
                });
            }
        });
    });
}

document.querySelectorAll('.playlist-multiselect').forEach((selectEl) => {
    selectEl.addEventListener('mousedown', (e) => {
        const option = e.target.closest('option');
        if (!option) return;

        e.preventDefault();
        option.selected = !option.selected;
        selectEl.dispatchEvent(new Event('change', { bubbles: true }));
    });
});

document.querySelectorAll('.clear-tracks-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
        const targetId = btn.dataset.target;
        const selectEl = targetId
            ? document.getElementById(targetId)
            : btn.closest('div')?.parentElement?.querySelector('.playlist-multiselect');

        if (!selectEl) return;

        Array.from(selectEl.options).forEach((option) => {
            option.selected = false;
        });
        selectEl.dispatchEvent(new Event('change', { bubbles: true }));
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const reopenId = spoticData.reopenPlaylistId;
    if (reopenId && spoticData.playlists[reopenId] && playMusicOffcanvasEl) {
        renderPlayMusicOffcanvas(reopenId);
        const playMusicInstance = bootstrap.Offcanvas.getOrCreateInstance(playMusicOffcanvasEl);
        playMusicInstance.show();
    }
});