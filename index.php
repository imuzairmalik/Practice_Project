<?php
if (!file_exists('./assets/uploads/pfps')) {
    mkdir('./assets/uploads/pfps');
}

header('location:login.php');