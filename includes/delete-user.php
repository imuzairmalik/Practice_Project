<?php
require_once 'db-conns.php';
include_once 'delete-user.php';

$user_id = $_GET['id'];
$delete = $database->prepare('DELETE FROM newuser WHERE id=?');
$delete->bind_param('i', $user_id);
$delete->execute();
$delete->close();
header('location:http://php-practice.test/views/manage.php');
?>