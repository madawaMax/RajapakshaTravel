<?php 
include "connection.php";

session_start();
$user = $_SESSION["u"];

if (isset($_SESSION["u"])) {
    $rs = Database::search("SELECT * FROM `user` WHERE `user`.`email` = '" . $user["email"] . "'");
    $d = $rs->fetch_assoc();

    ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Information</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="icon" href="Resources/Logo/Raja.png" />
    <link rel="stylesheet" href="accountinfo.css">
</head>

<body>
    <div class="container mt-5">
        <div class="imgdiv">
            <img src="Resources/Logo/Raja.png" class="img" alt="Logo">
            <h5 class="mt-3">RAJAPAKSHA TOUR</h5>
        </div>

        <h2>Account Information</h2>

        <form>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="inputName">Name</label>
                        <input type="text" class="form-control" id="inputName" value="<?php echo $d["fname"]; ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="userName">User Name</label>
                        <input type="text" class="form-control" id="userName" disabled value="<?php echo $d["user_name"]; ?>">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="inputEmail">Email Address</label>
                <input type="email" class="form-control" id="inputEmail" disabled value="<?php echo $d["email"]; ?>">
            </div>

            <div class="form-group">
                <label for="inputPhone">Phone Number</label>
                <input type="tel" class="form-control" id="inputPhone" value="<?php echo $d["mobile"]; ?>" maxlength="10" />
            </div>

            <!-- <div class="form-group">
                <label for="inputCity">City</label>
                <input type="text" class="form-control" id="inputCity" value="">
            </div> -->

            <!-- <div class="form-group">
                <label for="inputZip">Zip Code</label>
                <input type="text" class="form-control" id="inputZip" value="">
            </div> -->

            <button type="button" class="btn btn-primary" onclick="updateProfile();">Update Information</button>
        </form>
    </div>

    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php

}

?>

