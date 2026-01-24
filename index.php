
<?php include "handy_methods.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testing php</title>
</head>
<body>
    <section class="landing">
       <article>
            <h1>Gayer Grindr</h1>
            <p>Choose your language preference:</p>
            <span class="lang"><a href = "?lang=sv">Swedish</a></span>
            <span class="lang"><a href = "?lang=en">English</a></span>
            <?php include "task1.php" ?>
            <?php
            print($_SERVER['SERVER_ADDR']);
            ?>
        </article>
    </section>
</body>
</html>
