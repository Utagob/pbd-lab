<?php
require_once "include/config_session.inc.php";
require_once "include/login_view.inc.php";
require_once "include/signup_view.inc.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_SESSION['user_id'])){
        if (isset($_POST['submit'])) {
            header('Location: profile.php');
        }
        if (isset($_POST['cta-btn'])) {   
            header('Location: createEvent.php');
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spotic</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
          crossorigin="anonymous">
    <link id="theme" rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Intel+One+Mono:ital,wght@0,300..700;1,300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>

<body class="p-2">

    <header>
        <div class="d-flex justify-content-between">
            <div class="logo" style="cursor: pointer;">Spotic</div>
            <div class="right">
                <form class="account" method="POST">
                    <button class="btn btn-primary d-flex justify-content-center rounded" type="submit" name="submit">
                        <span>AB</span>
                    </button>
                </form>
            </div>
        </div>
    </header>