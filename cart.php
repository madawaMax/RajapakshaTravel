<?php

include "connection.php";
session_start();

if (isset($_SESSION["u"])) {

    $uid = $_SESSION["u"]["id"];


?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cart Page</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="icon" href="Resources/Logo/Raja.png" />
        <link rel="stylesheet" href="cart.css">
        <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>
        <!-- Custom CSS -->

    </head>

    <body>

        <!-- Cart Section -->
        <div class="container my-5">
            <div class="row">

                <?php include "header.php"; ?>

                <hr />


                <h1 class="mb-4">Shopping Cart</h1>
                <div class="row">

                    <?php

                    $cart_rs = Database::search("SELECT * FROM `cart` WHERE `user_id`='" . $uid . "'");
                    $cart_num = $cart_rs->num_rows;
                    if ($cart_num == 0) {

                    ?>


                        <!-- Empty View -->
                        <div class="col-12">
                            <div class="row">
                                <div class="col-12 emptyCart"></div>
                                <div class="col-12 text-center mb-2">
                                    <label class="form-label fs-1 fw-bold">
                                        You have no items in your Cart yet.
                                    </label>
                                </div>
                                <div class="offset-lg-4 col-12 col-lg-4 d-grid mb-3">
                                    <a href="home.php" class="btn btn-outline-info fs-3 fw-bold">
                                        Start Shopping
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Empty View -->

                    <?php
                    } else {
                    ?>


                        <!-- Cart Items -->
                        <div class="col-lg-8">

                            <?php



                            $cart_query = "SELECT * FROM `cart`
INNER JOIN `product` ON `cart`.product_id = `product`.id
INNER JOIN `user` ON `user`.id = `cart`.user_id
INNER JOIN `product_image` ON `product_image`.product_id = `product`.id
WHERE `cart`.user_id
= '$uid'";
                            $cart_rs = Database::search($cart_query);

                            while ($cart_data = $cart_rs->fetch_assoc()) {
                                $productId = $cart_data['product_id'];
                                $product_name = $cart_data["title"];
                                $product_price = $cart_data["price"];
                          
                                $product_image = $cart_data["image1"];
                                $cart_qty = $cart_data["qty"];



                            ?>


                                <div id="cart-item-<?php echo $productId; ?>" class="cart-item row align-items-center">
                                    <div class="col-md-2">
                                        <img src="<?php echo $product_image; ?>" class="img-fluid" alt="<?php echo $product_name; ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <h5><?php echo $product_name; ?></h5>
                                      
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" class="form-control" value="<?php echo $cart_qty; ?>" disabled/>
                                    </div>
                                    <div class="col-md-2">
                                        <h6>Rs <?php echo number_format($product_price * $cart_qty, 2); ?></h6>
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <span class="remove-btn" onclick="removeFromCart(<?php echo $productId; ?>);">Remove</span>
                                    </div>
                                </div>

                            <?php
                            }

                            ?>



                            <!-- <div class="cart-item row align-items-center">
                                <div class="col-md-2">
                                    <img src="https://via.placeholder.com/100" class="img-fluid" alt="Product 2">
                                </div>
                                <div class="col-md-4">
                                    <h5>Product Name 2</h5>
                                    <p>Size: Medium</p>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" class="form-control" value="2" min="1">
                                </div>
                                <div class="col-md-2">
                                    <h6>$30.00</h6>
                                </div>
                                <div class="col-md-2 text-end">
                                    <span class="remove-btn">Remove</span>
                                </div>
                            </div> -->

                            <!-- Add more cart items as needed -->
                        </div>

                        <!-- Cart Summary -->


                        <div class="col-lg-4">
                            <div class="cart-summary">
                                <h4>Cart Summary</h4>
                                <hr>

                                <?php
                                $subqty = 0;

                                $subtotal = 0;
                               
                                $cart_rs = Database::search($cart_query);
                                $totalQty = 0;

                                while ($cart_data = $cart_rs->fetch_assoc()) {
                                    $product_price = $cart_data["price"];
                                    $cart_qty = $cart_data["qty"];
                                    $subtotal += $product_price * $cart_qty;
                                    $totalQty += $cart_qty;
                                }

                                $total = $subtotal ;
                                ?>

                                <div class="d-flex justify-content-between">
                                    <p>Subtotal</p>
                                    <p>Rs <?php echo number_format($subtotal, 2); ?></p>
                                </div>
                               
                                <div class="d-flex justify-content-between">
                                    <h5>Total</h5>
                                    <h5>
                                        <p id="totalPrice">Rs <?php echo number_format($total, 2); ?></p>
                                    </h5>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <h5>Total person</h5>
                                    <h5>
                                        <p id="totalQty"><?php echo $totalQty ?></p>
                                    </h5>
                                </div>

                                <button class="btn btn-primary w-100 mt-3" onclick="paymentGetWay(<?php echo $productId; ?>);">Proceed to Checkout</button>
                            </div>
                        </div>

                    <?php
                    }
                    ?>

                </div>

            </div>

        </div>

        <!-- Bootstrap JS -->
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
        <script src="script.js"></script>
    </body>

    </html>

<?php
} else {
    echo "Not valid admin";
}

?>