<?php 
session_start(); // Start session for handling user login

include "connection.php";

$email = $_POST["e"];
$password = $_POST["p"];
$rememberme = $_POST["r"];

if (empty($email)) {
    echo "Please Enter Your email.";
} else if (strlen($email) > 100) {
    echo "Email must contain fewer than 100 characters.";
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email format.";
} else if (empty($password)) {
    echo "Please enter your password.";
} else if (strlen($password) < 5 || strlen($password) > 20) {
    echo "Password must be between 5 and 20 characters.";
} else {
    $rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "' AND `password`='" . $password . "'");
    $n = $rs->num_rows;

    if ($n == 1) {
        echo "success";
        $d = $rs->fetch_assoc();
        $_SESSION["u"] = $d;

        if (filter_var($rememberme, FILTER_VALIDATE_BOOLEAN)) {
            // Set cookies for 24 hours
            setcookie("email", $email, time() + (60 * 60 * 24), "/");
            setcookie("password", $password, time() + (60 * 60 * 24), "/");
        } else {
            // Delete cookies
            setcookie("email", "", time() - 3600, "/");
            setcookie("password", "", time() - 3600, "/");
        }
    } else {
        echo "Invalid Username or Password.";
    }
}
?>
