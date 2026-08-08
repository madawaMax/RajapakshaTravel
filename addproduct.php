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
        <title>Add Travel Package</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
        <link rel="icon" href="Resources/Logo/Raja.png" />
       <link rel="stylesheet"href="addproduct.css "/>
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
                        <h1 class="h2">Add Travel Package</h1>
                    </div>

                    <!-- Add Package Form -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header form-header">
                                    <h5 class="mb-0">Package Details</h5>
                                </div>
                                <div class="card-body">
                                    <form enctype="multipart/form-data">
                                        <div class="row">
                                            <!-- Left Column -->
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="packageName" class="form-label">Package Name</label>
                                                    <input type="text" class="form-control" id="packageName" placeholder="Enter package name">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="Overview" class="form-label">Overview</label>
                                                    <textarea  class="form-control" rows="5" id="Overview" placeholder="Enter Overview"></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="destination" class="form-label">Destination</label>
                                                    <input type="text" class="form-control" id="destination" placeholder="Enter destination">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="destination" class="form-label">Inclusions</label>
                                                    <input type="text" class="form-control" id="inclusions" placeholder="Enter inclusions">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="destination" class="form-label">Itinerary Day1</label>
                                                    <input type="text" class="form-control" id="Itinerary1" placeholder="Enter inclusions">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="destination" class="form-label">Itinerary Day2</label>
                                                    <input type="text" class="form-control" id="Itinerary2" placeholder="Enter inclusions">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="destination" class="form-label">Itinerary Day3</label>
                                                    <input type="text" class="form-control" id="Itinerary3" placeholder="Enter inclusions">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="packagePrice" class="form-label">Price</label>
                                                    <input type="number" class="form-control" id="packagePrice" placeholder="Enter price in USD">
                                                </div>
                                            </div>
                                            <!-- Right Column -->
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="packageDescription" class="form-label">Description</label>
                                                    <textarea class="form-control" id="packageDescription" rows="10" placeholder="Enter package description"></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="destination" class="form-label">Exclusions</label>
                                                    <input type="text" class="form-control" id="exclusions" placeholder="Enter exclusions">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="packageImage">Header Image</label>
                                                    <input type="file" class="form-control" id="headerImage" accept="image/png, image/jpeg" required />
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="packageImage">Image1</label>
                                                    <input type="file" class="form-control" id="packageImage1" accept="image/png, image/jpeg" required />
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="packageImage">Image2</label>
                                                    <input type="file" class="form-control" id="packageImage2" accept="image/png, image/jpeg" required />
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="packageImage">Image3</label>
                                                    <input type="file" class="form-control" id="packageImage3" accept="image/png, image/jpeg" required />
                                                </div>
                                              
                                            </div>
                                        </div>
                                      
                                        <div class="row">
                                            <div class="col-md-12 d-flex justify-content-end">
                                                <button type="button" class="btn btn-primary" onclick="addPackage();">Add Package</button>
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
<?php
} else {
    echo "Not valid admin";
}
?>


