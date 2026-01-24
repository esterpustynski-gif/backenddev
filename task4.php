<?php
$signup_email = $_REQUEST["email"];
$safe_email = test_input($signup_email);
print("Signing up as $safe_email");
?>
