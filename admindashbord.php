<?php 

include "connection.php";
session_start();
$user = $_SESSION["au"];

if (isset($_SESSION["au"])) {

    $rs = Database::search("SELECT * FROM `admin` WHERE `admin`.`email` = '" . $user["email"] . "'");
    $adminData = $rs->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admindashstyles.css">
    <link rel="icon" href="Resources/Logo/Raja.png" />
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-success text-white bg-opacity-75 sidebar">
                <div class="position-sticky">
                    <h2 class="text-center text-white py-3">RAJAPAKSHA TOUR Admin</h2>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active text-white" href="#">
                                <i class="bi bi-house-door-fill"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="order.php">
                                <i class="bi bi-bag-fill"></i> Orders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="product.php">
                                <i class="bi bi-gem"></i> Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="customer.php">
                                <i class="bi bi-people-fill"></i> Customers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" onclick="adminsignout();">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard</h1>
                    <h1 class="h4"><?php echo isset($adminData['email']) ? $adminData["email"] : "Admin"; ?></h1>
                </div>

                <!-- Metrics Section -->
                <div class="row mb-4">
                    <?php
                    // Orders Count
                    $ordersQuery = Database::search("SELECT * FROM `invoice`");
                    $ordersCount = $ordersQuery->num_rows;
                    ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="card bg-light mb-3">
                            <div class="card-body text-center">
                                <h5 class="card-title">Orders</h5>
                                <p class="card-text"><?php echo $ordersCount; ?></p>
                            </div>
                        </div>
                    </div>

                    <?php
                    // Customers Count
                    $customersQuery = Database::search("SELECT * FROM `user`");
                    $customersCount = $customersQuery->num_rows;
                    ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="card bg-info mb-3">
                            <div class="card-body text-center">
                                <h5 class="card-title">Customers</h5>
                                <p class="card-text"><?php echo $customersCount; ?></p>
                            </div>
                        </div>
                    </div>

                    <?php
                    // Products Count
                    $productsQuery = Database::search("SELECT * FROM `product`");
                    $productsCount = $productsQuery->num_rows;
                    ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="card bg-light mb-3">
                            <div class="card-body text-center">
                                <h5 class="card-title">Packages</h5>
                                <p class="card-text"><?php echo $productsCount; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders Section -->
                <h2>Recent Orders</h2>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-success">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ordersQuery = Database::search("SELECT `invoice`.*, `user`.`user_name` 
                                                             FROM `invoice` 
                                                             INNER JOIN `user` 
                                                             ON `invoice`.`user_id` = `user`.`id`");
                            if ($ordersQuery->num_rows > 0) {
                                while ($order = $ordersQuery->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><?php echo $order['order_id']; ?></td>
                                        <td><?php echo $order['user_name']; ?></td>
                                        <td><?php echo $order['date']; ?></td>
                                        <td><?php echo $order['total']; ?></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='4'>No Recent Orders Found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <script src="script.js"></script>
</body>
</html>

<?php
} else {
    echo "Not a valid admin session. Please log in again.";
}
?>
