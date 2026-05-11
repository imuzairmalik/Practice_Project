<?php
$database = mysqli_connect('localhost', 'root', '', 'php-practice');
if ($database->connect_error) {
    die("Database Error" . mysqli_connect_error());
}