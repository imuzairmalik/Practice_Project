<?php
session_start();

session_unset();

session_destroy();

unset($_COOKIE);
header("Location:http://php-practice.test/index.php");
exit();
?>