<?php

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $first_name = $_POST['f_name'];
    $last_name = $_POST['l_name'];
    $email = $_POST['email'];
    $phone_no = $_POST['phone_no'];
    $message = $_POST['message'];
    $from = "uzairmalik2742@gmail.com";
    $header = "From: $from";
    $subject = $_POST['f_name'] . ' ' . $_POST['l_name'];
    $mail = new PHPMailer(true);

    try {
        //Server settings
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
        // $mail->isSMTP();                                            //Send using SMTP
        $mail->Host = 'localhost';                     //Set the SMTP server to send through
        // $mail->SMTPAuth = true;                                   //Enable SMTP authentication
        // $mail->Username = 'user@example.com';                     //SMTP username
        // $mail->Password = 'secret';                               //SMTP password
        // $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom('uzairmalik2742@gmail.com', 'Uzair');
        $mail->addAddress("$email");     //Add a recipient
        // $mail->addReplyTo('uzairmalik2742@gmail.com', 'Uzair');

        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = 'New Feedback Alert';
        $mail->Body = "
        Username: $subject
        Email: $email
        Phone No#: $phone_no
        Message: $message";

        $mail->send();
        echo 'Message has been sent';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

}