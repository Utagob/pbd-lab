<?php

if (isset($_POST['signup-submit'])) {

    require 'dbh.inc.php';

    $username = $_POST['signup-username'];
    $email = $_POST['signup-email'];
    $password = $_POST['signup-password'];
    $repeatpassword = $_POST['signup-repeat-password'];

    if (empty($username) || empty($email) || empty($password) || empty($repeatpassword)) {
        header("Location: ../signup.php?error=emptyfields&signup-username=" . $username . "&signup-email=" . $email);
        exit();
    } else if (!preg_match("/^[a-zA-Z0-9]*$/", $username) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../signup.php?error=invalidnameemail");
        exit();
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../signup.php?error=invalidemail&signup-username=" . $username);
        exit();
    } else if (!preg_match("/^[a-zA-Z0-9]*$/", $username)) {
        header("Location: ../signup.php?error=invalidname&signup-email=" . $email);
        exit();
    } else if ($password !== $repeatpassword) {
        header("Location: ../signup.php?error=passwordcheck&signup-username=" . $username . "&signup-email=" . $email);
        exit();
    } else {
        $sql = "SELECT Nume FROM utilizatori WHERE Nume = ?";
        $stmt = mysqli_stmt_init($conn);
        if (!mysqli_stmt_prepare($stmt, $sql)) {
            header("Location: ../signup.php?error=sqlerror");
            exit();
        }
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            mysqli_stmt_close($stmt);
            header("Location: ../signup.php?error=nametaken&signup-email=" . $email);
            exit();
        }
        mysqli_stmt_close($stmt);

        $sql = "SELECT utilizatoriEmail FROM utilizatori WHERE utilizatoriEmail = ?";
        $stmt = mysqli_stmt_init($conn);
        if (!mysqli_stmt_prepare($stmt, $sql)) {
            header("Location: ../signup.php?error=sqlerror");
            exit();
        }
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            mysqli_stmt_close($stmt);
            header("Location: ../signup.php?error=emailused&signup-username=" . $username);
            exit();
        }
        mysqli_stmt_close($stmt);

        $sql = "INSERT INTO utilizatori (Nume, utilizatoriEmail, Parola) VALUES (?, ?, ?)";
        $stmt = mysqli_stmt_init($conn);
        if (!mysqli_stmt_prepare($stmt, $sql)) {
            header("Location: ../signup.php?error=sqlerror");
            exit();
        }
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashedPassword);
        if (!mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: ../signup.php?error=sqlerror");
            exit();
        }
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        header("Location: ../signup.php?signup=success");
        exit();
    }
} else {
    header("Location: ../signup.php");
    exit();
}