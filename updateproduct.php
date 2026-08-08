<?php

include "connection.php";
session_start();

if (isset($_SESSION["au"])) {
    if (isset($_GET['product_id'])) {
        $p_id = intval($_GET['product_id']); // Sanitize the product ID

        // Fetch product details
        $q = Database::search("SELECT * FROM `product` WHERE `id` = '$p_id'");
        $n = $q->num_rows;

        if ($n == 1) {
            $d = $q->fetch_assoc();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Sanitize and validate form inputs
                $productName = htmlspecialchars($_POST['packageName']);
                $Overview = htmlspecialchars($_POST['Overview']);
                $destination = htmlspecialchars($_POST['destination']);
                $inclusions = htmlspecialchars($_POST['inclusions']);
                $Itinerary1 = htmlspecialchars($_POST['Itinerary1']);
                $Itinerary2 = htmlspecialchars($_POST['Itinerary2']);
                $Itinerary3 = htmlspecialchars($_POST['Itinerary3']);
                $packagePrice = floatval($_POST['packagePrice']);
                $packageDescription = htmlspecialchars($_POST['packageDescription']);
                $exclusions = htmlspecialchars($_POST['exclusions']);

                // Check for empty fields
                if (
                    empty($productName) || empty($Overview) || empty($destination) ||
                    empty($inclusions) || empty($packagePrice) || empty($packageDescription)
                ) {
                    echo "<script>alert('Please fill in all required fields.');</script>";
                } else {
                    // Update the product details
                    Database::iud("UPDATE `product` SET 
                        `title` = '$productName',
                        `discription` = '$packageDescription',
                        `overview` = '$Overview',
                        `destinations` = '$destination',
                        `Inclusions` = '$inclusions',
                        `Exclusions` = '$exclusions',
                        `price` = '$packagePrice',
                        `itinerary1` = '$Itinerary1',
                        `itinerary2` = '$Itinerary2',
                        `itinerary3` = '$Itinerary3'
                        WHERE `id` = '$p_id'");

                    echo "<script>alert('Product updated successfully!'); window.location.href='product.php';</script>";
                }
            }
        } else {
            echo "<script>alert('Invalid product ID.'); window.location.href='product.php';</script>";
        }
    } else {
        echo "<script>alert('Product ID is missing.'); window.location.href='product.php';</script>";
    }
} else {
    echo "<script>alert('Unauthorized access.'); window.location.href='login.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Travel Package</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="Resources/Logo/Raja.png" />
    <link rel="stylesheet" href="addproduct.css " />
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-dark sidebar">
                <div class="position-sticky">
                    <h2 class="text-center text-white py-3">Travel Admin</h2>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white" href="admindashboard.php">
                                <i class="bi bi-house-door-fill"></i> Dashboard
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Update Travel Package</h1>
                </div>

                <!-- Update Package Form -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header form-header">
                                <h5 class="mb-0">Package Details</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="row">
                                        <!-- Left Column -->
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="productid" class="form-label">Product ID</label>
                                                <input type="text" class="form-control" id="productid" disabled value="<?php echo $p_id; ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label for="packageName" class="form-label">Package Name</label>
                                                <input type="text" class="form-control" id="packageName" name="packageName" placeholder="Enter package name" value="<?php echo $d['title']; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="Overview" class="form-label">Overview</label>
                                                <input type="text" class="form-control" id="Overview" name="Overview" placeholder="Enter Overview" value="<?php echo $d['overview']; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="destination" class="form-label">Destination</label>
                                                <input type="text" class="form-control" id="destination" name="destination" placeholder="Enter destination" value="<?php echo $d['destinations']; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="inclusions" class="form-label">Inclusions</label>
                                                <input type="text" class="form-control" id="inclusions" name="inclusions" placeholder="Enter inclusions" value="<?php echo $d['Inclusions']; ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label for="Itinerary1" class="form-label">Itinerary Day 1</label>
                                                <input type="text" class="form-control" id="Itinerary1" name="Itinerary1" placeholder="Enter itinerary for Day 1" value="<?php echo $d['itinerary1']; ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label for="Itinerary2" class="form-label">Itinerary Day 2</label>
                                                <input type="text" class="form-control" id="Itinerary2" name="Itinerary2" placeholder="Enter itinerary for Day 2" value="<?php echo $d['itinerary2']; ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label for="Itinerary3" class="form-label">Itinerary Day 3</label>
                                                <input type="text" class="form-control" id="Itinerary3" name="Itinerary3" placeholder="Enter itinerary for Day 3" value="<?php echo $d['itinerary3']; ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label for="packagePrice" class="form-label">Price</label>
                                                <input type="number" class="form-control" id="packagePrice" name="packagePrice" placeholder="Enter price in LKR" value="<?php echo $d['price']; ?>" required>
                                            </div>
                                        </div>
                                        <!-- Right Column -->
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="packageDescription" class="form-label">Description</label>
                                                <textarea class="form-control" id="packageDescription" name="packageDescription" rows="3" required><?php echo $d['discription']; ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label for="exclusions" class="form-label">Exclusions</label>
                                                <input type="text" class="form-control" id="exclusions" name="exclusions" placeholder="Enter exclusions" value="<?php echo $d['Exclusions']; ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12 d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary">Update Package</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>

</html>
