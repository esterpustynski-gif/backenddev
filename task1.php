
<?php
$cookie_name = "language";
if (isset($_GET["lang"])) {
    $cookie_value = $_GET["lang"];
    setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
    $_COOKIE[$cookie_name] = $cookie_value;
}
if (isset($_COOKIE[$cookie_name])) {
    echo "Language preference: " . $_COOKIE[$cookie_name];
} else {
    echo "Language preference is not set!";
}
?>
