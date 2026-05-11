<?php
session_start();

require_once 'db-conns.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = $_POST['email'];
    $password = $_POST['password'];

    $user_check = mysqli_fetch_assoc(mysqli_query($database, "SELECT * FROM newuser WHERE email = '$username'"));

    if (!empty($user_check)) {
        if (password_verify($password, $user_check['password'])) {

            // setcookie('user_id', $user_check['id'], time() + 3600, '/');
            // setcookie('user_role', $user_check['role'], time() + 60, '/');
            // setcookie('user_email', $user_check['email'], time() + 60, '/');
            // setcookie('user_full_name', $user_check['f_name'] . ' ' . $user_check['l_name'], time() + 60, '/');

            $_SESSION['current_user_id'] = $user_check['id'];
            $_SESSION['current_user_role'] = $user_check['role'];
            if ($_SESSION['current_user_role'] == 'admin') {
                header('location:http://php-practice.test/views/admindashboard.php');
                exit;

            } else {


                header('location:http://php-practice.test/views/dashboard.php');
                exit;
            }
        } else {
            echo "Wrong Password";
        }
    } else {
        echo "User Does Not Exist";
    }
}