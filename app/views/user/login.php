<?php 
use App\Other\Sessions;
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <?php require '/app/views/partials/head-main.php';?>

        <title>Login</title>

        <link rel="stylesheet" href="/assets/css/user.css">
    </head>
    <body>
        <?php require '/app/views/partials/header.php';?>

        <main class="login-main">
            <div class="login-container">
                <h3 class="login-label">Login</h3>

                <?php require '/app/views/partials/error.php';?>

                <form method="post" action="/login">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Sessions::getCsrfToken(), ENT_QUOTES, 'UTF-8') ?>" />

                    <div class="login-input-container">
                        <label for="email">Email</label>
                        <input class="main-input" type="email" id="email" name="email" autocomplete="email" required>
                    </div>
                    <div class="login-input-container">
                        <label for="password">Password</label>
                        <input class="main-input" type="password" id="password" name="password" autocomplete="current-password" required>
                    </div>
                    
                    <button class="main-btn" type="submit">Login</button>
                </form>

                <span>Don't have an account? <a href="/register">Register</a></span>
                <span>Forgot password? <a href="/password-reset">Password Reset</a></span>
            </div>
        </main>

        <?php require '/app/views/partials/footer.php';?>
    </body>
</html>