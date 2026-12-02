<?php

function formatDuration(int $seconds): string
{
    $seconds = max(0, $seconds);
    $mins = floor($seconds / 60);
    $secs = $seconds % 60;
    return sprintf('%d:%02d', $mins, $secs);
}

function getUserPlaylists(mysqli $conn, int $userId): array
{
    $sql = "SELECT Id_playlist, Id_utilizator, Nume, Public, playlistImagine
            FROM playlist
            WHERE Id_utilizator = ?
            ORDER BY Id_playlist DESC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $playlists = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $row['Id_playlist'] = (int)$row['Id_playlist'];
        $row['Id_utilizator'] = (int)$row['Id_utilizator'];
        $row['Public'] = (int)$row['Public'];
        $playlists[] = $row;
    }

    mysqli_stmt_close($stmt);
    return $playlists;
}

function getPlaylistSongs(mysqli $conn, int $playlistId): array
{
    $sql = "SELECT m.Id_melodie, m.Nume, m.Durata, m.Genul, m.melodie, m.melodieImage, c.Pseudonim
            FROM playlist_melodii pm
            INNER JOIN melodii m ON pm.Id_melodie = m.Id_melodie
            LEFT JOIN cantareti c ON m.Id_cantaret = c.Id_cantaret
            WHERE pm.Id_playlist = ?
            ORDER BY m.Nume ASC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $playlistId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $songs = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $row['Id_melodie'] = (int)$row['Id_melodie'];
        $row['Durata'] = (int)$row['Durata'];
        $row['formattedDuration'] = formatDuration($row['Durata']);
        $songs[] = $row;
    }

    mysqli_stmt_close($stmt);
    return $songs;
}

function getAllSongs(mysqli $conn): array
{
    $sql = "SELECT m.Id_melodie, m.Nume, m.Durata, m.Genul, m.melodie, m.melodieImage, c.Pseudonim
            FROM melodii m
            LEFT JOIN cantareti c ON m.Id_cantaret = c.Id_cantaret
            ORDER BY m.Nume ASC";

    $result = mysqli_query($conn, $sql);
    $songs = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $row['Id_melodie'] = (int)$row['Id_melodie'];
            $row['Durata'] = (int)$row['Durata'];
            $row['formattedDuration'] = formatDuration($row['Durata']);
            $songs[] = $row;
        }
    }

    return $songs;
}

function getDistinctGenres(mysqli $conn): array
{
    $sql = "SELECT DISTINCT Genul
            FROM melodii
            WHERE Genul IS NOT NULL AND TRIM(Genul) <> ''
            ORDER BY Genul ASC";

    $result = mysqli_query($conn, $sql);
    $genres = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $genres[] = $row['Genul'];
        }
    }

    return $genres;
}

function uploadPlaylistJpg(array $file, string $uploadDir = 'playlist-img'): array
{
    if (!isset($file['error']) || is_array($file['error'])) {
        return ['ok' => false, 'error' => 'Invalid file upload.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Please select a valid JPG image.'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : '';
    if ($finfo) {
        finfo_close($finfo);
    }

    if (!in_array($ext, ['jpg', 'jpeg'], true) || !in_array($mime, ['image/jpeg'], true)) {
        return ['ok' => false, 'error' => 'Only JPG images are allowed.'];
    }

    $targetDir = rtrim($uploadDir, '/\\');
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0775, true);
    }

    $filename = 'playlist_' . uniqid('', true) . '.jpg';
    $relativePath = $targetDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $relativePath)) {
        return ['ok' => false, 'error' => 'Failed to save image to playlist-img folder.'];
    }

    return ['ok' => true, 'path' => $relativePath];
}

function createPlaylistWithSongs(mysqli $conn, int $userId, string $name, string $imagePath, array $songIds): array
{
    $name = trim($name);
    if ($name === '') {
        return ['ok' => false, 'error' => 'Playlist name is required.'];
    }

    $publicDefault = 0;
    mysqli_begin_transaction($conn);

    try {
        $sql = "INSERT INTO playlist (Id_utilizator, Nume, Public, playlistImagine)
                VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'isis', $userId, $name, $publicDefault, $imagePath);
        mysqli_stmt_execute($stmt);
        $playlistId = (int)mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);

        $cleanSongIds = array_values(array_unique(array_filter(array_map('intval', $songIds), fn($id) => $id > 0)));
        if (!empty($cleanSongIds)) {
            $linkSql = "INSERT IGNORE INTO playlist_melodii (Id_playlist, Id_melodie) VALUES (?, ?)";
            $linkStmt = mysqli_prepare($conn, $linkSql);
            foreach ($cleanSongIds as $songId) {
                mysqli_stmt_bind_param($linkStmt, 'ii', $playlistId, $songId);
                mysqli_stmt_execute($linkStmt);
            }
            mysqli_stmt_close($linkStmt);
        }

        mysqli_commit($conn);
        return ['ok' => true, 'playlistId' => $playlistId];
    } catch (Throwable $e) {
        mysqli_rollback($conn);
        return ['ok' => false, 'error' => 'Could not create playlist.'];
    }
}

function savePlaylistTrackChanges(mysqli $conn, int $userId, int $playlistId, array $addIds, array $removeIds): bool
{
    // Verify playlist belongs to logged-in user
    $checkSql = "SELECT Id_playlist FROM playlist WHERE Id_playlist = ? AND Id_utilizator = ?";
    $checkStmt = mysqli_prepare($conn, $checkSql);
    mysqli_stmt_bind_param($checkStmt, 'ii', $playlistId, $userId);
    mysqli_stmt_execute($checkStmt);
    $checkRes = mysqli_stmt_get_result($checkStmt);
    $owned = mysqli_fetch_assoc($checkRes) !== null;
    mysqli_stmt_close($checkStmt);

    if (!$owned) {
        return false;
    }

    $addClean = array_values(array_unique(array_filter(array_map('intval', $addIds), fn($id) => $id > 0)));
    $removeClean = array_values(array_unique(array_filter(array_map('intval', $removeIds), fn($id) => $id > 0)));

    mysqli_begin_transaction($conn);

    try {
        if (!empty($addClean)) {
            $insertSql = "INSERT IGNORE INTO playlist_melodii (Id_playlist, Id_melodie) VALUES (?, ?)";
            $insertStmt = mysqli_prepare($conn, $insertSql);
            foreach ($addClean as $songId) {
                mysqli_stmt_bind_param($insertStmt, 'ii', $playlistId, $songId);
                mysqli_stmt_execute($insertStmt);
            }
            mysqli_stmt_close($insertStmt);
        }

        if (!empty($removeClean)) {
            $deleteSql = "DELETE FROM playlist_melodii WHERE Id_playlist = ? AND Id_melodie = ?";
            $deleteStmt = mysqli_prepare($conn, $deleteSql);
            foreach ($removeClean as $songId) {
                mysqli_stmt_bind_param($deleteStmt, 'ii', $playlistId, $songId);
                mysqli_stmt_execute($deleteStmt);
            }
            mysqli_stmt_close($deleteStmt);
        }

        mysqli_commit($conn);
        return true;
    } catch (Throwable $e) {
        mysqli_rollback($conn);
        return false;
    }
}

function deleteUserPlaylists(mysqli $conn, int $userId, array $playlistIds): bool
{
    $cleanIds = array_values(array_unique(array_filter(array_map('intval', $playlistIds), fn($id) => $id > 0)));
    if (empty($cleanIds)) {
        return false;
    }

    mysqli_begin_transaction($conn);

    try {
        $placeholders = implode(',', array_fill(0, count($cleanIds), '?'));
        $types = 'i' . str_repeat('i', count($cleanIds));
        $params = array_merge([$userId], $cleanIds);

        // Fetch owned playlist IDs & image paths first
        $selectSql = "SELECT Id_playlist, playlistImagine
                      FROM playlist
                      WHERE Id_utilizator = ? AND Id_playlist IN ($placeholders)";
        $selectStmt = mysqli_prepare($conn, $selectSql);
        mysqli_stmt_bind_param($selectStmt, $types, ...$params);
        mysqli_stmt_execute($selectStmt);
        $res = mysqli_stmt_get_result($selectStmt);

        $ownedIds = [];
        $imagePaths = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $ownedIds[] = (int)$row['Id_playlist'];
            if (!empty($row['playlistImagine'])) {
                $imagePaths[] = $row['playlistImagine'];
            }
        }
        mysqli_stmt_close($selectStmt);

        if (empty($ownedIds)) {
            mysqli_rollback($conn);
            return false;
        }

        $ownedPlaceholders = implode(',', array_fill(0, count($ownedIds), '?'));
        $ownedTypes = str_repeat('i', count($ownedIds));

        $delTracksSql = "DELETE FROM playlist_melodii WHERE Id_playlist IN ($ownedPlaceholders)";
        $delTracksStmt = mysqli_prepare($conn, $delTracksSql);
        mysqli_stmt_bind_param($delTracksStmt, $ownedTypes, ...$ownedIds);
        mysqli_stmt_execute($delTracksStmt);
        mysqli_stmt_close($delTracksStmt);

        $delPlaylistSql = "DELETE FROM playlist WHERE Id_utilizator = ? AND Id_playlist IN ($ownedPlaceholders)";
        $delPlaylistStmt = mysqli_prepare($conn, $delPlaylistSql);
        $delParams = array_merge([$userId], $ownedIds);
        mysqli_stmt_bind_param($delPlaylistStmt, 'i' . $ownedTypes, ...$delParams);
        mysqli_stmt_execute($delPlaylistStmt);
        mysqli_stmt_close($delPlaylistStmt);

        mysqli_commit($conn);

        foreach ($imagePaths as $imgPath) {
            $normalized = str_replace('\\', '/', $imgPath);
            if (str_starts_with($normalized, 'playlist-img/') && is_file($normalized)) {
                @unlink($normalized);
            }
        }

        return true;
    } catch (Throwable $e) {
        mysqli_rollback($conn);
        return false;
    }
}