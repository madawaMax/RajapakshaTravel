<?php
include "connection.php";
session_start();

if (isset($_SESSION["au"])) {
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons (optional, from Bootstrap Icons) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="Resources/Logo/Raja.png" />
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-success text-white bg-opacity-75 sidebar">
                <div class="position-sticky">
                    <h2 class="text-center text-white py-3">Jewelry Admin</h2>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white" href="admindashbord.php">
                                <i class="bi bi-house-door-fill"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active text-white" href="#">
                                <i class="bi bi-bag-fill"></i> Orders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="customer.php">
                                <i class="bi bi-people-fill"></i> Customers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="product.php">
                                <i class="bi bi-gem"></i> Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" onclick="adminsignout();" href="#">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Orders</h1>
                </div>

                <!-- Order Metrics Section -->
                <div class="row mb-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="card bg-light mb-3">
                            <div class="card-body text-center">
                                <h5 class="card-title">Total Orders</h5>
                                <p class="card-text">
                                    <?php
                                    $totalOrders = Database::search("SELECT * FROM `invoice`");
                                    echo $totalOrders->num_rows;
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card bg-light mb-3">
                            <div class="card-body text-center">
                                <h5 class="card-title">Pending Orders</h5>
                                <p class="card-text">
                                    <?php
                                    $pendingOrders = Database::search("SELECT * FROM `invoice` WHERE `status_s_id` = '1'");
                                    echo $pendingOrders->num_rows;
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card bg-light mb-3">
                            <div class="card-body text-center">
                                <h5 class="card-title">Completed Orders</h5>
                                <p class="card-text">
                                    <?php
                                    $completedOrders = Database::search("SELECT * FROM `invoice` WHERE `status_s_id` = '2'");
                                    echo $completedOrders->num_rows;
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Orders List Section -->
                <h2>Order List</h2>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $orders = Database::search("SELECT `invoice`.`order_id`, `user`.`user_name`, `invoice`.`date`, `invoice`.`status_s_id`, `invoice`.`total` 
                                                        FROM `invoice` 
                                                        INNER JOIN `user` ON `invoice`.`user_id` = `user`.`id`");
                            if ($orders->num_rows > 0) {
                                while ($order = $orders->fetch_assoc()) {
                            ?>
                                    <tr>
                                        <td><?php echo $order['order_id']; ?></td>
                                        <td><?php echo $order['user_name']; ?></td>
                                        <td><?php echo $order['date']; ?></td>
                                        <td>
                                            <span class="badge <?php echo ($order['status_s_id'] == 1) ? 'bg-warning' : 'bg-success'; ?>">
                                                <?php echo ($order['status_s_id'] == 1) ? 'Pending' : 'Complete'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo $order['total']; ?></td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center'>No orders found</td></tr>";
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
    echo "Not valid admin";
}
?>
