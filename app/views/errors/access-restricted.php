<?php

use App\Other\Sessions;



?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <?php require '/app/views/partials/head-main.php';?>

        <title>Restricted</title>

        <link rel="stylesheet" href="/assets/css/errors.css">
    </head>
    <body>
        <?php require '/app/views/partials/header.php';?>

        <main>
            <div>
                <h3>Access restricted - 403</h1>
                <p>You do not have access to this page.</p>

                <? if(Sessions::isUserSet()): ?>
                    <span>Are you an administrator? <a href="/logout">Logout</a></span>
                <? else: ?>
                    <span>Are you an administrator? <a href="/login">Login</a></span>
                <? endif; ?>
            </div>
        </main>

        <?php require '/app/views/partials/footer.php';?>
    </body>
</html>