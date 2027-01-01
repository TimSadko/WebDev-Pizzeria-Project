<?php 
use App\Other\Sessions;
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <?php require '/app/views/partials/head-main.php';?>

        <title>Register</title>

        <link rel="stylesheet" href="/assets/css/user.css">
    </head>
    <body>
        <?php require '/app/views/partials/header.php';?>

        <main class="login-main">
            <?php require '/app/views/partials/error.php';?>

            <div class="login-container">
                <h3 class="login-label">Register</h3>

                <form method="post" action="/register">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Sessions::getCsrfToken(), ENT_QUOTES, 'UTF-8') ?>" />
                    
                    <div class="login-input-container">
                        <label for="email">Email</label>
                        <input class="main-input" type="email" id="email" name="email" autocomplete="email" maxlength="255" required>
                    </div>

                    <div class="login-input-container">
                        <label for="name">Name</label>
                        <input class="main-input" type="text" id="name" name="name" autocomplete="name" maxlength="64" required>
                    </div>

                    <div class="login-input-container">
                        <label for="password">Password</label>
                        <input class="main-input" type="password" id="password" name="password" autocomplete="new-password" minlength="8" maxlength="255" required>
                    </div>

                    <div class="login-input-container">
                        <label for="conf-password">Confirm Password</label>
                        <input class="main-input" type="password" id="conf-password" name="conf-password" autocomplete="new-password" minlength="8" maxlength="255" required>
                    </div>
                    
                    <button class="main-btn" type="submit">Register</button>
                </form>

                <span>Already have an account? <a href="/login">Login</a></span>
                <span>Forgot password? <a href="/password-reset">Password Reset</a></span>
            </div>
        </main>

        <?php require '/app/views/partials/footer.php';?>
    </body>
</html>