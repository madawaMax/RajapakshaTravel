<?php 
include "connection.php";
session_start();

use PHPMailer\PHPMailer\PHPMailer;

require 'PHPMailer.php';
require 'SMTP.php';
require 'Exception.php';

if (isset($_GET["e"])) {
    $email = $_GET["e"];

    if (isset($_SESSION["u"])) {
        $userEmail = $_SESSION["u"]["email"];
        

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Invalid email address.";
            exit;
        }
    
        $rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "'");
        $n = $rs->num_rows;
    
        if ($n == 1) {
            $code = uniqid();
            Database::iud("UPDATE `user` SET `verification_code`='" . $code . "' WHERE `email`='" . $email . "'");
    
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = SMTP_USERNAME;
                $mail->Password = SMTP_PASSWORD;
                $mail->SMTPSecure = 'ssl';
                $mail->Port = SMTP_PORT;
    
                $mail->setFrom(SMTP_USERNAME, 'Reset Password');
                $mail->addAddress($email);
    
                $mail->isHTML(true);
                $mail->Subject = 'Forgot Password Verification Code';
                $mail->Body = '<h1 style="color:green">Your Verification code is ' . $code . '</h1>';
    
                $mail->send();
                echo "success";
            } catch (Exception $e) {
                echo "Email sending failed: " . $mail->ErrorInfo;
            }
        } else {
            echo "Invalid email address.";
        }
    }else{
        echo "not session user";
    }

    
} else {
    echo "Please enter your email.";
}
?>
