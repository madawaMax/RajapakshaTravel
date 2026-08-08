<?php 

session_start();
include "connection.php";

if(isset($_SESSION["u"])){
    if(isset($_GET["id"])){

        $uid = $_SESSION["u"]["id"];
        $pid = $_GET["id"]; // Corrected from $_POST to $_GET
        $quantity = $_POST["q"];

        // echo "User email: " . $email . "<br>";
        // echo "Product ID: " . $pid . "<br>";
        // echo "Quantity: " . $quantity . "<br>";


        $cart_rs = Database::search("SELECT * FROM `cart` WHERE `product_id`='".$pid."' AND `user_id`='".$uid."'");
        $cart_num = $cart_rs->num_rows;

        // $product_rs = Database::search("SELECT * FROM `stock` WHERE `product_id`='".$pid."'");
        // $product_data = $product_rs->fetch_assoc();
        // $product_qty = $product_data["qty"];

        if($cart_num == 1){

            $cart_data = $cart_rs->fetch_assoc();
            $current_qty = $cart_data["qty"];
            $new_qty = (int)$current_qty + 1;

            if($product_qty >= $new_qty){
                Database::iud("UPDATE `cart` SET `qty`='".$new_qty."' WHERE `product_id`='".$pid."' AND `user_id`='".$uid."'");
                echo ("Product Updated"); 
            }else{
                echo ("Invalid quantity");
            }
        }else{
            Database::iud("INSERT INTO `cart`(`product_id`,`user_id`,`qty`) VALUES ('".$pid."','".$uid."','$quantity')");
        echo ("Product added successfully"); 
        }
    
    }else {
        echo "Product ID is missing.";
    }



}else {
    echo "User is not logged in.";
}


?>