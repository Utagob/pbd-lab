<?php
include('include/dbh.inc.php');
include('header.php');
include('include/playlist_functions.inc.php');

if (!isset($_SESSION["Id_utilizator"])) {
    echo '<main class="w-100 p-3 d-flex flex-column align-items-center"><p>No user connected</p></main>';
    include('footer.php');
    exit;
}

$userId = (int)$_SESSION["Id_utilizator"];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save-edit-playlist'])) {
        $editPlaylistId = (int)($_POST['edit-playlist-id'] ?? 0);
        $addIds = $_POST['add-tracks'] ?? [];
        $removeIds = $_POST['remove-tracks'] ?? [];

        savePlaylistTrackChanges($conn, $userId, $editPlaylistId, (array)$addIds, (array)$removeIds);
        header('Location: index.php?openPlaylist=' . $editPlaylistId);
        exit;
    }

    if (isset($_POST['delete-playlist-submit'])) {
        $deleteIds = $_POST['delete-playlists'] ?? [];
        deleteUserPlaylists($conn, $userId, (array)$deleteIds);
        header('Location: index.php');
        exit;
    }
}

$playlists = getUserPlaylists($conn, $userId);

if (empty($playlists)) {
    echo '<main class="w-100 p-3 d-flex flex-column align-items-center"><p>No playlists</p></main>';
    include('footer.php');
    exit;
}

$allSongs = getAllSongs($conn);
$genres = getDistinctGenres($conn);

$playlistCatalog = [];
foreach ($playlists as $pl) {
    $plId = $pl['Id_playlist'];
    $songsInPlaylist = getPlaylistSongs($conn, $plId);
    $songIdsInPlaylist = array_column($songsInPlaylist, 'Id_melodie');

    $availableToAdd = array_values(array_filter(
        $allSongs,
        fn($song) => !in_array($song['Id_melodie'], $songIdsInPlaylist, true)
    ));

    $playlistCatalog[$plId] = [
        'id' => $plId,
        'name' => $pl['Nume'],
        'image' => $pl['playlistImagine'],
        'public' => $pl['Public'],
        'songs' => $songsInPlaylist,
        'availableSongs' => $availableToAdd,
    ];
}

$reopenPlaylistId = isset($_GET['openPlaylist']) && isset($playlistCatalog[(int)$_GET['openPlaylist']])
    ? (int)$_GET['openPlaylist']
    : null;
?>

<main class="w-100 p-3 d-flex flex-column align-items-center">

    <div class="d-flex flex-row justify-content-end w-100 gap-1 mb-3">
        <a href="createPlaylist.php" class="btn btn-primary" aria-label="Create playlist">
            <i class="bi bi-plus"></i>
        </a>
        <button type="button" class="btn btn-danger" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDeletePlaylist" aria-controls="offcanvasDeletePlaylist" aria-label="Delete playlist">
            <i class="bi bi-trash"></i>
        </button>
    </div>

    <div class="d-flex flex-wrap justify-content-center gap-3 w-100">
        <?php foreach ($playlists as $pl): ?>
            <div class="card" style="width: 18rem;">
                <img src="<?= htmlspecialchars((string)$pl['playlistImagine'], ENT_QUOTES, 'UTF-8') ?>" class="card-img-top" alt="<?= htmlspecialchars((string)$pl['Nume'], ENT_QUOTES, 'UTF-8') ?>">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><?= htmlspecialchars((string)$pl['Nume'], ENT_QUOTES, 'UTF-8') ?></h5>
                    <a class="btn btn-primary open-playlist-btn" data-playlist-id="<?= $pl['Id_playlist'] ?>" data-bs-toggle="offcanvas" href="#offcanvasPlayMusic" role="button" aria-controls="offcanvasPlayMusic">
                        <i class="bi bi-soundwave"></i>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasPlayMusic" aria-labelledby="offcanvasPlayMusicLabel">
        <div class="offcanvas-header d-flex justify-content-evenly">
            <p class="display-4 my-1" id="offcanvasPlayMusicLabel"></p>
            <button class="btn btn-primary" id="openEditPlaylistBtn" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEditPlaylist" aria-controls="offcanvasEditPlaylist" aria-label="Edit playlist">
                <i class="bi bi-pencil"></i>
            </button>
        </div>
        <div class="offcanvas-body" id="offcanvasPlayMusicBody"></div>
    </div>

    <div class="offcanvas offcanvas-centered" tabindex="-1" id="offcanvasEditPlaylist" aria-labelledby="offcanvasEditPlaylistLabel">
        <div class="offcanvas-header d-flex justify-content-between align-items-center border-bottom">
            <h2 class="h3 mb-0" id="offcanvasEditPlaylistLabel"></h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <form action="" method="post" id="editPlaylistForm" class="offcanvas-body d-flex flex-column justify-content-between gap-3">
            <input type="hidden" name="edit-playlist-id" id="editPlaylistIdInput" value="">

            <div>
                <div class="btn-group w-100 mb-3" role="group" aria-label="Add or Remove tracks">
                    <input type="radio" class="btn-check" name="playlistAction" id="modeAdd" value="add" autocomplete="off" checked>
                    <label class="btn btn-outline-primary" for="modeAdd">Add</label>

                    <input type="radio" class="btn-check" name="playlistAction" id="modeRemove" value="remove" autocomplete="off">
                    <label class="btn btn-outline-primary" for="modeRemove">Remove</label>
                </div>

                <div class="dropdown mb-3">
                    <button class="btn btn-outline-secondary dropdown-toggle w-100 d-flex justify-content-between align-items-center" type="button" id="playlistFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <span id="selectedFilterLabel">No filter</span>
                    </button>
                    <ul class="dropdown-menu w-100" aria-labelledby="playlistFilterDropdown" id="playlistFilterMenu">
                        <li id="defaultFilterItem" class="d-none">
                            <button class="dropdown-item" type="button" data-filter="">No filter</button>
                        </li>
                        <?php foreach ($genres as $genre): ?>
                            <li>
                                <button class="dropdown-item" type="button" data-filter="<?= htmlspecialchars(strtolower($genre), ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($genre, ENT_QUOTES, 'UTF-8') ?>
                                </button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <label for="playlistTracksSelect" class="form-label fs-5 mb-2">Playlist Tracks</label>
                <select id="playlistTracksSelect" class="form-select playlist-multiselect" multiple aria-label="Playlist tracks multiple choice"></select>
                <div id="editPlaylistHiddenInputs"></div>
            </div>

            <div class="d-flex justify-content-end pt-2 border-top">
                <button type="submit" name="save-edit-playlist" id="doneEditPlaylistBtn" class="btn btn-primary px-4">
                    Done
                </button>
            </div>
        </form>
    </div>

    <div class="offcanvas offcanvas-centered" tabindex="-1" id="offcanvasDeletePlaylist" aria-labelledby="offcanvasDeletePlaylistLabel">
        <div class="offcanvas-header d-flex justify-content-between align-items-center border-bottom">
            <h2 class="h3 mb-0" id="offcanvasDeletePlaylistLabel">Delete playlist</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <form action="" method="post" class="offcanvas-body d-flex flex-column justify-content-between gap-3">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label for="deletePlaylistSelect" class="form-label fs-5 mb-0">Select Playlists</label>
                </div>

                <select id="deletePlaylistSelect" name="delete-playlists[]" class="form-select playlist-multiselect" multiple aria-label="Playlists to delete multiple choice">
                    <?php foreach ($playlists as $pl): ?>
                        <option value="<?= $pl['Id_playlist'] ?>">
                            <?= htmlspecialchars((string)$pl['Nume'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="offcanvas">Cancel</button>
                <button type="submit" name="delete-playlist-submit" class="btn btn-danger px-4" id="confirmDeletePlaylistBtn">
                    Delete
                </button>
            </div>
        </form>
    </div>

</main>

<script>
    window.SPOTIC_DATA = <?= json_encode([
        'playlists' => $playlistCatalog,
        'reopenPlaylistId' => $reopenPlaylistId,
    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
</script>

<?php
include('footer.php');
?>