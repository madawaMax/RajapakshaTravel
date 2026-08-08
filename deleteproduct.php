<?php
include "connection.php";
session_start();

if (isset($_SESSION["au"])) {
    if (isset($_GET['product_id'])) {
        $p_id = intval($_GET['product_id']); // Sanitize the product ID

        // Check if the product exists along with its images
        $rs = Database::search("SELECT * FROM `product` 
                                INNER JOIN `product_image` 
                                ON `product_image`.`product_id` = `product`.`id` 
                                WHERE `product`.`id` = '$p_id'");
        $n = $rs->num_rows;

        if ($n > 0) {
            // Delete associated product images first
            Database::iud("DELETE FROM `product_image` WHERE `product_id` = '$p_id'");

            // Delete the product
            Database::iud("DELETE FROM `product` WHERE `id` = '$p_id'");

            echo "<script>alert('Product deleted successfully!'); window.location.href='product.php';</script>";
        } else {
            echo "<script>alert('Product does not exist or has no associated images.'); window.location.href='product.php';</script>";
        }
    } else {
        echo "<script>alert('Product ID not specified.'); window.location.href='product.php';</script>";
    }
} else {
    echo "<script>alert('Unauthorized access.'); window.location.href='login.php';</script>";
}
?>
