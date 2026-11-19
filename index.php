<?php

require_once "database.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
          crossorigin="anonymous">
    <title>Spotic</title>
</head>
<body>
    <section class="music card">
        <div class="card-body">
            <img src="img/AC-DC-Back-In-Black.png" style="width: 320px; height: auto;">
            <p class="display-6">Back In Black</p>
            <div class="container mt-5">
                <h5 class="card-title">Now Playing</h5>
                <p class="card-text">Artist - Song Title</p>
                <div class="mt-3 text-center">
                    <button id="prevBtn" class="btn btn-secondary"><i class="bi bi-skip-start"></i></button>
                    <button id="playPauseBtn" class="btn btn-primary"><i class="bi bi-play"></i></button>
                    <button id="nextBtn" class="btn btn-secondary"><i class="bi bi-skip-end"></i></button>
                </div>
                <div class="d-flex justify-content-between">
                    <span id="currentTime">0:00</span>
                    <span id="duration">0:00</span>
                </div> 
                <div class="progress mb-3">
                    <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0"
                        aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </section>

    <script src="script.js"></script>
</body>
</html>