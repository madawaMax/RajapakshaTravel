<?php 


session_start();
require "connection.php";

if (isset($_SESSION["u"])) {
    $pid = $_GET["id"] ?? null;
    $qty = $_GET["qty"] ?? null;
    $price = $_GET["price"] ?? null;
    $umail = $_SESSION["u"]["email"];
    $uid = $_SESSION["u"]["id"];

    if (!$pid || !$qty) {
        echo json_encode(["error" => "Invalid product or quantity"]);
        exit;
    }

    $order_id = uniqid();

    // Fetch product details
    $product_rs = Database::search("SELECT * FROM `product` WHERE `id` = '" . $pid . "'");
    if ($product_rs->num_rows == 0) {
        echo json_encode(["error" => "Product not found"]);
        exit;
    }

    $product_data = $product_rs->fetch_assoc();
    $item = $product_data["title"];
    $amount = ((int)$product_data["price"] * (int)$qty) + 0;  // Replace '0' with delivery fee if applicable

    $merchant_id = "1228935";
    $currency = "LKR";
    $merchant_secret = "MTc4NTIwNzc1NDI2NzQ1MDc2OTYzMDk5NjIyMDIyMjU3NzM3ODQ0OA==";

    $hash = strtoupper(
        md5(
            $merchant_id .
            $order_id .
            number_format($amount, 2, '.', '') .
            $currency .
            strtoupper(md5($merchant_secret))
        )
    );

    $array = [
        "id" => $order_id,
        "item" => $item,
        "amount" => $amount,
        "fname" => $_SESSION["u"]["fname"],
        "lname" => $_SESSION["u"]["lname"],
        "mobile" => $_SESSION["u"]["mobile"] ?? "0000000000",  // Use a default if missing
        "address" => $_SESSION["u"]["address"] ?? "No Address",
        "city" => $_SESSION["u"]["city"] ?? "No City",
        "uid" => $uid,
        "mail" => $umail,
        "hash" => $hash
    ];

    header('Content-Type: application/json');
    echo json_encode($array);
} else {
    echo "1";  // User not logged in
}



?>