<?php

include "connection.php";
session_start();

if (isset($_SESSION["u"])) {

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Travel Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="about.css">
    <link rel="icon" href="Resources/Logo/Raja.png" />
</head>

<body>

    <div class="row">
        <?php include "header.php" ?>
        <hr />
        <hr />
        <hr />
       

    </div>
    <!-- Header Section -->
    <header class="bg-dark text-light py-5 text-center">
        <h1 class="display-4">About Us</h1>
        <p class="lead">Explore the world with us and make your travel dreams a reality.</p>
    </header>

    <!-- About Section -->
    <section class="container my-5">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4">
                <img src="Resources/Logo/svg1.png" alt="About Us" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-6">
                <h2 class="mb-4">Who We Are</h2>
                <p>We are a passionate team of travel enthusiasts dedicated to creating unforgettable journeys for our clients. With years of experience in the travel industry, we pride ourselves on delivering personalized, world-class travel experiences.</p>
                <p>Whether you're looking for a relaxing getaway, an adventurous expedition, or a cultural immersion, we've got you covered!</p>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="bg-light py-5">
        <div class="container text-center">
            <h2 class="mb-4">Our Mission & Vision</h2>
            <p class="lead">"To inspire and enable everyone to explore the beauty of the world while ensuring sustainability and cultural respect."</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h4>Our Mission</h4>
                    <p>To provide exceptional travel experiences that enrich lives and create lasting memories.</p>
                </div>
                <div class="col-md-6">
                    <h4>Our Vision</h4>
                    <p>To be the most trusted travel partner, making exploration seamless and joyful for all.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="container my-5">
        <h2 class="text-center mb-4">What Our Clients Say</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow">
                    <img src="Resources/background/background.jpg" class="card-img-top" alt="Client 1">
                    <div class="card-body">
                        <h5 class="card-title">John Doe</h5>
                        <p class="card-text">"This was the most amazing trip of my life! Everything was perfectly organized, and the team went above and beyond."</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow">
                    <img src="Resources/carocel/sri-lanka-5222494_1280.jpg" class="card-img-top" alt="Client 2">
                    <div class="card-body">
                        <h5 class="card-title">Jane Smith</h5>
                        <p class="card-text">"I highly recommend their services. The attention to detail and personalized care made this journey unforgettable."</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow">
                    <img src="Resources/carocel/nature-4425147_1280.jpg" class="card-img-top" alt="Client 3">
                    <div class="card-body">
                        <h5 class="card-title">Emily Johnson</h5>
                        <p class="card-text">"From start to finish, the entire trip was seamless. I can't wait to plan my next adventure with them!"</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="bg-light py-5">
        <div class="container text-center">
            <h2 class="mb-4">Meet Our Team</h2>
            <div class="row">
                <div class="col-md-4">
                    <img src="Resources/Mypic/madawa.jpeg" alt="Team Member 1" class="rounded-circle mb-3" width="150" height="150">
                    <h5>Madawa Vishwajith</h5>
                    <p>Founder & CEO</p>
                </div>
                <div class="col-md-4">
                    <img src="Resources/Mypic/madawa.jpeg" alt="Team Member 2" class="rounded-circle mb-3" width="150" height="150">
                    <h5>Madawa Vishwajith</h5>
                    <p>Travel Consultant</p>
                </div>
                <div class="col-md-4">
                    <img src="Resources/Mypic/madawa.jpeg" alt="Team Member 3" class="rounded-circle mb-3" width="150" height="150">
                    <h5>Madawa Vishwajith</h5>
                    <p>Operations Manager</p>
                </div>
            </div>
        </div>
    </section>

    <div class="row">



<?php include "footer.php" ?>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
} else {
    echo "Not valid User";
}
?>