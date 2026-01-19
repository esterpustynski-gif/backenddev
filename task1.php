<?php
   print($_SERVER['SERVER_ADDR']);
?>
<?php
        $cookie_name = "language";
        $cookie_value = "EN";
        setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
        if(isset($_COOKIE[$cookie_name])) {
            echo "Language preference: " . $_COOKIE[$cookie_name];
        }
        else {
            echo "Language preference is not set!";
        }
?>