<?php
require_once 'db-conns.php';
if (is_dir('../assets/uploads/profile')) {
    mkdir('../assets/uploads/profile');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['signup'])) {
    $f_name = $_POST['f_name'];
    $l_name = $_POST['l_name'];
    $email = $_POST['email'];
    $phone_no = $_POST['phone_no'];
    $password = $_POST['password'];
    $c_password = $_POST['c_password'];
    $role = $_POST['role'];
    $skills = implode(', ', $_POST['skill']);
    $hash_password = password_hash($password, PASSWORD_DEFAULT);

    // file processing start

    if (!empty($_FILES)) {
        if ($_FILES['profile_pic']['type'] == 'image/png' || $_FILES['profile_pic']['type'] == 'image/jpeg') {
            $size = round(intval($_FILES['profile_pic']['size']) / (1024 * 1024), 1);
            if ($size > 3) {
                $_SESSION['upload_err'] = "Picture size must be less than 3 MB";
            } else {
                $img_name = time() . '_' . str_replace(' ', '_', $_FILES['profile_pic']['name']);
                move_uploaded_file($_FILES['profile_pic']['tmp_name'], "../assets/uploads/pfps/$img_name");
            }
        } else {
            $_SESSION['upload_err'] = "File must be with extension of .png, .jpeg";
        }
    }

    // end file processing

    $user_check = mysqli_fetch_assoc(mysqli_query($database, "SELECT * FROM newuser WHERE email = '$email'"));
    if (!empty($user_check)) {
        echo "User Already Exist";
    } else {
        if ($password === $c_password) {
            $newuser = $database->prepare('INSERT INTO newuser(f_name, l_name, email, phone_no, password, role, skills, pfps) VALUE(?, ?, ?, ?, ?, ?, ?, ?)');
            $newuser->bind_param('ssssssss', $f_name, $l_name, $email, $phone_no, $hash_password, $role, $skills, $img_name);
            $newuser->execute();
            $newuser->close();

        } else {
            echo "Password didn't Match With Confirm Password";
        }
    }
}

header('location:http://php-practice.test/views/admindashboard.php');
