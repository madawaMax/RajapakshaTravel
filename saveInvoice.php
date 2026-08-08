<?php

session_start();
require "connection.php";

if (isset($_SESSION["u"])) {

    $o_id = $_POST["o"];
    $p_id = $_POST["i"];
    $mail = $_POST["m"];
    $amount = $_POST["a"];
    $qty = $_POST["q"];
    $uid = $_POST["u"];

  

    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d -> setTimezone($tz);
    $date = $d -> format("Y-m-d H:i:s");

    Database::iud("INSERT INTO `invoice` (`order_id`,`date`,`total`,`qty`,`status_s_id`,`product_id`,`user_id`) VALUES
    ('".$o_id."','".$date."','".$amount."','".$qty."','1','".$p_id."','".$uid."')");

    echo ("1");

}

?>