<?php
date_default_timezone_set("Europe/Helsinki");
$now = date("l, jS \of F, G:i");

if (!isset($_COOKIE["first_visit"])) {
    setcookie("first_visit", $now, time() + 100 * 365 * 24 * 60 * 60);//expires in 100 years lol
    $first_visit = $now;
} else {
    $first_visit = $_COOKIE["first_visit"];
}

print("<p>Today is $now</p>");
print("<p>Your first visit was on $first_visit</p>");
?>
<?php
print($_SERVER['SERVER_ADDR']);
?>