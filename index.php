    <?php 
        include('include/dbh.inc.php');
        include('header.php'); 
    ?>

    <div class="row">
        <div class="col">
            <p>Sign Up</p>
            <div class="col">
                <div class="mb-3">
                    <label for="emailLogInImput" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="emailLogInImput" placeholder="name@example.com">
                </div>
                <div class="mb-3">
                    <label for="passwordLogInImput" class="form-label">Password</label>
                    <input type="password" class="form-control" id="passwordLogInImput" placeholder="8 characters minimum">
                </div>
                <div class="mt-4 text-center">
                    <button type="submit" class="btn btn-primary" id="signUpSubmit">Sign Up</button>
                </div>
            </div>
        </div>
        <div class="col">
            <p>Log In</p>
            <div class="col">
                <div class="mb-3">
                    <label for="emailLogInImput" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="emailLogInImput" placeholder="name@example.com">
                </div>
                <div class="mb-3">
                    <label for="passwordLogInImput" class="form-label">Password</label>
                    <input type="password" class="form-control" id="passwordLogInImput" placeholder="8 characters minimum">
                </div>
                <div class="mt-4 text-center">
                    <button type="submit" class="btn btn-primary" id="logInSubmit">Log In</button>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>