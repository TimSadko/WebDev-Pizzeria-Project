<?php 
/** @var ?string $error_message */
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <?php require '/app/views/partials/head-main.php';?>

        <title>Home</title>

        <link rel="stylesheet" href="/assets/css/user.css">
    </head>
    <body>
        <?php require '/app/views/partials/header.php';?>

        <main class="login-main">
            <? if(isset($error_message)): ?>
                <div class="alert_box alert alert-danger" role="alert"><?= htmlspecialchars($error_message) ?></div>
            <? endif; ?>

            <div class="login-container">
                <h3 class="login-label">Login</h3>

                <form method="post" action="/login">
                    <div class="login-input-container">
                        <label for="email">Email</label>
                        <input class="main-input" type="email" id="email" autocomplete="email">
                    </div>
                    <div class="login-input-container">
                        <label for="password">Password</label>
                        <input class="main-input" type="password" id="password" autocomplete="current-password">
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