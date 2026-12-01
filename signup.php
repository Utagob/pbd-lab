<?php
include('include/dbh.inc.php');
include('header.php');
?>

<form action="include/signup.inc.php" method="post" class="m-1 d-flex flex-column align-items-center alert alert-light">
    <p class="display-6 mb-3">Signup</p>

    <label for="firstname" class="form-label">Nume:</label>
    <div id="firstnameDiv" class="mb-1">
        <input name="signup-username" class="m-0 p-2" id="username" placeholder="e.g. Mario">
    </div>

    <label for="lastname" class="form-label">Email:</label>
    <div id="lastnameDiv" class="mb-1">
        <input name="signup-email" class="m-0 p-2" id="email" placeholder="mario@example.ocm">
    </div>

    <label for="age" class="form-label">Parola:</label>
    <div id="ageDiv" class="mb-1">
        <input name="signup-password" type="password" class="m-0 p-2" id="pwd" placeholder="Parola...">
    </div>

    <label for="age" class="form-label">Repeta parola:</label>
    <div id="ageDiv" class="mb-1">
        <input name="signup-repeat-password" type="password" class="m-0 p-2" id="pwd-repeat"
            placeholder="Repeta parola...">
    </div>

    <div class="mt-4 text-center" class="mb-1">
        <button type="submit" name="signup-submit" class="btn btn-secondary" id="studentSubmit">Signup</button>
    </div>
</form>
</body>

</html>