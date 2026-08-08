<?php

include "connection.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
    <link rel="icon" href="Resources/Logo/Raja.png" />
    <link rel="stylesheet" href="admin.css">
</head>

<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <?php
        $email = "";
        $password = "";

        if (isset($_COOKIE["ad_username"])) {
            $email = $_COOKIE["ad_username"];
        }

        if (isset($_COOKIE["ad_password"])) {
            $password = $_COOKIE["ad_password"];
        }
        ?>
        <form>
            <div class="mb-3">
                <label for="adminUsername" class="form-label">Email</label>
                <input type="text" class="form-control" id="adminUsername" placeholder="Enter your email">
            </div>
            <div class="mb-3">
                <label for="adminPassword" class="form-label">Password</label>
                <input type="password" class="form-control" id="adminPassword" placeholder="Enter your password">
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="adrememberMe">
                <label class="form-check-label" for="adrememberMe">Remember me</label>
            </div>
            <button type="button" class="btn btn-primary" onclick="adminLogin();">Login</button>
        </form>
        <p class="footer-text">&copy; 2025 Admin Panel. All Rights Reserved.</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>

</html>