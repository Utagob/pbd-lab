<?php
    session_start();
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
    <link rel="stylesheet" href="style.css">
</head>

<body class="p-2 d-flex flex-column align-items-center alert alert-secondary">

    <header class="d-flex flex-column align-items-center w-100 alert alert-light">
        <div class="d-flex justify-content-between w-100">
            <div class="logo" style="cursor: pointer;">Spotic</div>
            
            <div class="d-flex align-items-center ">

                <?php
                    if(isset($_SESSION["Id_utilizator"])){
                        echo '<span class="avatar theme-info">' . substr($_SESSION["Nume"], 0, 1) . '</span>
                                <form action="include/logout.inc.php" method="post" class="m-1"> 
                                <button type="submit" name="logout-submit" class="btn btn-primary">Logout</button>
                                </form>';
                    } else {
                        echo '<form action="include/login.inc.php" method="post" class="d-flex w-100 m-1 gap-1"> 
                                <input name="login-email" class="form-control" placeholder="name@example.com">
                                <input type="password" name="login-password" class="form-control" placeholder="Parola...">
                                <button type="submit" name="login-submit" class="btn btn-primary">Login</button>
                            </form>
                            <a class="m-1" href="signup.php">Signup</a>';
                    }
                ?>

                <!-- <form action="include/login.inc.php" method="post" class="d-flex w-100 m-1 gap-1"> 
                    <input name="login-email" class="form-control" placeholder="name@example.com">
                    <input type="password" name="login-password" class="form-control" placeholder="Parola...">
                    <button type="submit" name="login-submit" class="btn btn-primary">Login</button>
                </form>
                <a class="m-1" href="signup.php">Signup</a>
                <form action="include/logout.inc.php" method="post" class="m-1"> 
                    <button type="submit" name="logout-submit" class="btn btn-primary">Logout</button>
                </form> -->
            </div>
        </div>
    </header>

    