<?php
session_start();
require "connection.php";

// Check user authorization
if (!isset($_SESSION["au"])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized access."]);
    exit;
}

$email = $_SESSION["au"]["email"];

// Ensure database connection is initialized
if (!isset(Database::$connection) || Database::$connection === null) {
    Database::$connection = new mysqli("localhost", "root", "Madawa@62", "rajapaksha_travel"); // Replace with your database details
    if (Database::$connection->connect_error) {
        die("Connection failed: " . Database::$connection->connect_error);
    }
}

// Collect POST data
$name = trim($_POST["n"]);
$overview = trim($_POST["o"]);
$destination = trim($_POST["d"]);
$inclusions = trim($_POST["i"]);
$itinerary1 = trim($_POST["i1"]);
$itinerary2 = trim($_POST["i2"]);
$itinerary3 = trim($_POST["i3"]);
$packagePrice = trim($_POST["p"]);
$description = trim($_POST["pd"]);
$exclusions = trim($_POST["e"]);

// Validate fields
$errors = [];
if (empty($name)) $errors[] = "Package Name is required.";
if (!is_numeric($packagePrice)) $errors[] = "Price must be a valid number.";
if (strlen($description) > 1000) $errors[] = "Description is too long."; // Adjust limit if necessary

if (!empty($errors)) {
    echo json_encode(["status" => "error", "message" => implode(", ", $errors)]);
    exit;
}

// File validation
$allowedTypes = ["image/jpeg", "image/png"];
$uploadDir = "Resources/packages/";

function validateFile($file, $allowedTypes) {
    return in_array($file["type"], $allowedTypes) && $file["size"] <= 2 * 1024 * 1024;
}

// Escape special characters in user inputs to prevent SQL injection
$name = mysqli_real_escape_string(Database::$connection, $name);
$overview = mysqli_real_escape_string(Database::$connection, $overview);
$destination = mysqli_real_escape_string(Database::$connection, $destination);
$inclusions = mysqli_real_escape_string(Database::$connection, $inclusions);
$itinerary1 = mysqli_real_escape_string(Database::$connection, $itinerary1);
$itinerary2 = mysqli_real_escape_string(Database::$connection, $itinerary2);
$itinerary3 = mysqli_real_escape_string(Database::$connection, $itinerary3);
$description = mysqli_real_escape_string(Database::$connection, $description);
$exclusions = mysqli_real_escape_string(Database::$connection, $exclusions);

// Move uploaded files
$headerImagePath = $uploadDir . uniqid() . "_header.png";
if (!validateFile($_FILES["hi"], $allowedTypes) || !move_uploaded_file($_FILES["hi"]["tmp_name"], $headerImagePath)) {
    echo json_encode(["status" => "error", "message" => "Invalid header image."]);
    exit;
}

$Image1Path = $uploadDir . uniqid() . "_image1.png";
if (!validateFile($_FILES["pi"], $allowedTypes) || !move_uploaded_file($_FILES["pi"]["tmp_name"], $Image1Path)) {
    echo json_encode(["status" => "error", "message" => "Invalid image1."]);
    exit;
}

$Image2Path = $uploadDir . uniqid() . "_image2.png";
if (!validateFile($_FILES["pii"], $allowedTypes) || !move_uploaded_file($_FILES["pii"]["tmp_name"], $Image2Path)) {
    echo json_encode(["status" => "error", "message" => "Invalid image2."]);
    exit;
}

$Image3Path = $uploadDir . uniqid() . "_image3.png";
if (!validateFile($_FILES["piii"], $allowedTypes) || !move_uploaded_file($_FILES["piii"]["tmp_name"], $Image3Path)) {
    echo json_encode(["status" => "error", "message" => "Invalid image3."]);
    exit;
}

// Insert product and images into the database
$productQuery = "INSERT INTO `product` (`title`, `discription`, `overview`, `destinations`, `Inclusions`, `Exclusions`, `price`, `itinerary1`, `itinerary2`, `itinerary3`)
                 VALUES ('$name', '$description', '$overview', '$destination', '$inclusions', '$exclusions', '$packagePrice', '$itinerary1', '$itinerary2', '$itinerary3')";
Database::iud($productQuery);

$productId = Database::$connection->insert_id;

// Insert images for the product
$imageQuery = "INSERT INTO `product_image` (`image1`, `image2`, `image3`, `image4`, `product_id`)
               VALUES ('$headerImagePath', '$Image1Path', '$Image2Path', '$Image3Path', '$productId')";
Database::iud($imageQuery);

echo json_encode(["status" => "success", "message" => "Product added successfully"]);
?>
