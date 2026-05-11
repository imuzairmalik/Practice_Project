<?php session_start();

if (!is_dir('assets/uploads')) {
    mkdir('assets/uploads');
}

?>
<?php


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!empty($_FILES)) {
        foreach ($_FILES as $file) {
            if ($file['type'] == 'image/png' || $file['type'] == 'image/jpeg' || $file['type'] == 'application/pdf') {

                $size = round($file['size'] / (1024 * 1024), 1);
                $req_size = $file['type'] == 'application/pdf' ? 5 : 2;
                if ($size >= $req_size) {
                    echo "Invalid Size";
                } else {
                    $file_name = time() . '_' . str_replace(' ', '_', $file['name']);
                    move_uploaded_file($file['tmp_name'], "assets/uploads/$file_name");
                }

            }
        }
    } else {
        echo "Please Upload a file";
    }
}
?>

<form action="" method="post" enctype="multipart/form-data">
    <input type="file" id="poster" name="poster" accept="image/png, image/jpeg" />
    <input type="file" id="poster" name="pdf_file" accept="application/pdf" />

    <button type="submit">Upload</button>
</form>
<!-- date time functions -->
<p><?= "Today is: " . date("l F/d/Y") ?></p>
<p><?= "Now it's : " . date("H:i:s a") ?></p>
<p>Time: <?= date('Y-m-d H:i:s', strtotime('4th june 2018 4:24 pm')) ?></p>
<?php
date_default_timezone_set("Asia/Karachi");
echo "The current date and time is " . date("Y-m-d H:i:s");
?>

<p>
    <?= $_SESSION['file_err'] ?? '' ?>
</p>
<?php unset($_SESSION['file_err']); ?>
<?php
echo $_COOKIE["cookie"] . '<br>';
if (isset($_COOKIE['user_id'])) {
    var_dump($_COOKIE['user_id']);
    var_dump($_COOKIE['user_email']);
    var_dump($_COOKIE['user_role']);
    var_dump($_COOKIE['user_full_name']);
} else {
    echo 'Not Logged In</br>';
}
?>
<?php
$url = "http://php-practice.test/login.php";

$url = filter_var($url, FILTER_SANITIZE_URL);

if (!filter_var($url, FILTER_VALIDATE_URL) == false) {
    echo "$url: is a valid URL</br>";
} else {
    echo "$url: is not a valid URL</br>";
}
$int = 100;

if (!filter_var($int, FILTER_VALIDATE_INT) == false) {
    echo ("Integer is valid</br>");
} else {
    echo ("Integer is not valid</br>");
}
function multiply($n)
{
    return ($n * $n);
}

$no = [1, 2, 3, 4];

print_r(array_map("multiply", $no));
?>