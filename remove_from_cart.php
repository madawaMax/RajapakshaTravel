<?php
session_start();
include "connection.php"; // Database connection

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Decode the JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    if (isset($input['productId']) && isset($_SESSION['u'])) {
        $productId = intval($input['productId']);
        $uid = $_SESSION['u']['id'];

        // Remove the item from the cart in the database
        $query = "DELETE FROM `cart` WHERE `product_id` = $productId AND `user_id` = '$uid'";
        $result = Database::search($query);

        if ($result) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to remove item.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid method.']);
}
?>
