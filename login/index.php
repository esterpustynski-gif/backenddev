<?php include "../handy_methods.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testing php</title>
    <link rel="stylesheet" href="../style.css">
    <script src="../script.js"></script>
</head>
<body>
    <section class="landing">
        <h1>Gayer Grindr</h1>
        <article>
            <h2> Please log in or sign up below: </h2>
        </article>
        <article>
            <p>Login/Signup</p>
            <form action = "./index.php" method = "POST">
                Username: <br><input type = "text" name = "username"></br>
                Email: <br><input type = "text" name = "email"></br>
                Password: <br><input type = "password" name = "password"></br>
                <input type = "submit" value = "Sign Up">
            </form> 
            <p>Already have an account? <a href ="./index.php">Log in instead</a></p>
            <?php include "../task4.php"; ?>
        </article>
    </section>
</body>
</html> 
