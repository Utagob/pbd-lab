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
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create-playlist-submit'])) {
    $playlistName = $_POST['playlist-name'] ?? '';
    $selectedSongs = $_POST['playlist-tracks'] ?? [];
    $uploadResult = uploadPlaylistJpg($_FILES['playlist-image'] ?? [], 'playlist-img');

    if (!$uploadResult['ok']) {
        $errorMsg = $uploadResult['error'];
    } else {
        $created = createPlaylistWithSongs($conn, $userId, $playlistName, $uploadResult['path'], (array)$selectedSongs);
        if ($created['ok']) {
            header('Location: index.php');
            exit;
        }
        $errorMsg = $created['error'];
    }
}

$allSongs = getAllSongs($conn);
$genres = getDistinctGenres($conn);
?>

<main class="w-100 py-4 px-3 d-flex justify-content-center">
    <form action="" method="post" enctype="multipart/form-data" class="w-100 p-4 p-md-5 bg-light border rounded-3 shadow-sm" style="max-width: 680px;">
        <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <h1 class="h2 mb-0 fw-semibold">Create Playlist</h1>
            <a href="index.php" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>

        <?php if ($errorMsg !== ''): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="mb-4">
            <label for="name" class="form-label fw-medium">Playlist Name</label>
            <input type="text" name="playlist-name" class="form-control form-control-lg" id="name" placeholder="e.g. Late Night Drive" required>
        </div>

        <div class="mb-4">
            <label for="playlistImage" class="form-label fw-medium">Playlist Cover (.jpg)</label>
            <input type="file" name="playlist-image" class="form-control" id="playlistImage" accept=".jpg,.jpeg,image/jpeg" required>
        </div>

        <div class="mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <label for="playlistTracksSelect" class="form-label fs-5 mb-0 fw-medium">Playlist Tracks</label>

                <div class="dropdown" style="min-width: 190px;">
                    <button class="btn btn-outline-secondary dropdown-toggle w-100 d-flex justify-content-between align-items-center" type="button" id="playlistFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <span id="selectedFilterLabel">No filter</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end w-100" aria-labelledby="playlistFilterDropdown" id="playlistFilterMenu">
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
            </div>

            <select id="playlistTracksSelect" name="playlist-tracks[]" class="form-select playlist-multiselect" multiple aria-label="Playlist tracks multiple choice">
                <?php foreach ($allSongs as $song): ?>
                    <option
                        value="<?= $song['Id_melodie'] ?>"
                        data-genre="<?= htmlspecialchars(strtolower((string)$song['Genul']), ENT_QUOTES, 'UTF-8') ?>"
                        data-img="<?= htmlspecialchars((string)$song['melodieImage'], ENT_QUOTES, 'UTF-8') ?>"
                        data-duration="<?= htmlspecialchars($song['formattedDuration'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                        <?= htmlspecialchars($song['Nume'], ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars($song['formattedDuration'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="form-text mt-2">Hold Ctrl (Windows) or Cmd (Mac) to select multiple tracks.</div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <button type="reset" class="btn btn-outline-secondary px-4">Clear</button>
            <button type="submit" name="create-playlist-submit" class="btn btn-primary px-4" id="createPlaylistSubmit">
                <i class="bi bi-plus-lg me-1"></i>Create Playlist
            </button>
        </div>
    </form>
</main>

<?php
include('footer.php');
?>