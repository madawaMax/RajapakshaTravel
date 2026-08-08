<?php

session_start();
include "connection.php";

if (isset($_SESSION["u"])) {

    if (isset($_GET['id'])) {

        $product_id = intval($_GET['id']);
        $query =  "SELECT * FROM product
        INNER JOIN product_image ON product_image.product_id = product.id
        WHERE product.id = $product_id";

        $rs = Database::search($query);
        $n = $rs->num_rows;

        if ($n > 0) {
            // Fetch product data
            $product = $rs->fetch_assoc();
        } else {
            echo "Product not found.";
            exit;
        }
    } else {
        echo "No product ID specified.";
        exit;
    }


?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Package</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="icon" href="Resources/Logo/Raja.png" />
        <link rel="stylesheet" href="singlepackage.css" />

    </head>

    <body>

        <div class="row">
            <?php include "header.php" ?>
            <hr />
            <hr />
            <hr />
            <hr />

        </div>
        <!-- Package Header -->
        <header class="package-header text-center">
            <h1><?php echo $product['title']?></h1>
            <p><?php echo $product['discription']?></p>
        </header>

        <!-- Package Details -->
        <main class="container my-5">
            <div class="row">
                <!-- Image Gallery -->
                <div class="col-lg-6 mb-4">
                    <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="<?php echo $product['image2']?>" class="d-block w-100" alt="Bali Beach">
                            </div>
                            <div class="carousel-item">
                                <img src="<?php echo $product['image3']?>" class="d-block w-100" alt="Bali Temple">
                            </div>
                            <div class="carousel-item">
                                <img src="<?php echo $product['image4']?>" class="d-block w-100" alt="Bali Resort">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>

                <!-- Package Overview -->
                <div class="col-lg-6">
                    <h2>Package Overview</h2>
                    <p><?php echo $product['overview']?></p>
                    <ul>
                        <li><strong>Destinations Covered:</strong><?php echo $product['destinations']?></li>
                        <li><strong>Inclusions:</strong> <?php echo $product['Inclusions']?></li>
                        <li><strong>Exclusions:</strong> <?php echo $product['Exclusions']?></li>
                    </ul>
                    <p class="price">Starting from <?php echo $product['price']?> per person</p>

                    <label for="quantity" class="form-label">person:</label>
                    <input type="number" id="quantity" class="form-control quantity-input" value="1" min="1">

                    <a id="addToCartBtn" ><button  class="btn btn-primary" onclick="addtocart(<?php echo ($product['id']); ?>);">Add Cart</button></a>
                    <script>
                        document.getElementById('addToCartBtn').onclick = function(event) {
                            event.preventDefault(); // Prevent the default anchor click behavior
                            const quantity = document.getElementById('quantity').value; // Get quantity
                            const productId = <?php echo json_encode($product['id']); ?>; // Correctly use fetched product ID
                            this.href = "cart.php?id=" + productId + "&quantity=" + quantity; // Build the URL
                            window.location.href = this.href; // Redirect after setting the href
                        };
                    </script>
                </div>
            </div>

            <!-- Itinerary Section -->
            <section class="my-5">
                <h2>Itinerary</h2>
                <div class="accordion" id="itineraryAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#day1" aria-expanded="true" aria-controls="day1">
                                Day 1:
                            </button>
                        </h2>
                        <div id="day1" class="accordion-collapse collapse show" aria-labelledby="headingOne">
                            <div class="accordion-body">
                            <?php echo $product['itinerary1']?> 
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#day2" aria-expanded="false" aria-controls="day2">
                                Day 2:
                            </button>
                        </h2>
                        <div id="day2" class="accordion-collapse collapse" aria-labelledby="headingTwo">
                            <div class="accordion-body">
                            <?php echo $product['itinerary2']?> 
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#day3" aria-expanded="false" aria-controls="day3">
                                Day 3:
                            </button>
                        </h2>
                        <div id="day3" class="accordion-collapse collapse" aria-labelledby="headingThree">
                            <div class="accordion-body">
                            <?php echo $product['itinerary3']?> 
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Reviews Section
            <section class="my-5">
                <h2>What Our Clients Say</h2>
                <div class="row">
                    <div class="col-lg-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <p>"This was the most amazing trip of our lives! Highly recommend this package."</p>
                                <p class="text-muted">- Sarah and John</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <p>"Excellent service and beautiful destinations. Will book again!"</p>
                                <p class="text-muted">- David</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <p>"Bali was breathtaking. The itinerary was perfect and stress-free."</p>
                                <p class="text-muted">- Emily</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section> -->
        </main>

        <!-- Footer -->
        <div class="row">



            <?php include "footer.php" ?>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="script.js"></script>
    </body>

    </html>

<?php


} else {
    header("Location: index.php");
    exit();
}



?>