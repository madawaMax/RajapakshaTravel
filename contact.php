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
        <title>Contact Us</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="contact.css" rel="stylesheet" />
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
        <header class="text-light py-5 text-center">
            <div class="container">
                <h1 class="display-4">Contact Us</h1>
                <p class="lead">We’re here to help you plan your perfect trip. Reach out to us anytime!</p>
            </div>
        </header>

        <!-- Contact Information Section -->
        <section class="container my-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4">
                    <img src="Resources/Logo/Raja.png" alt="Contact Us" class="img-fluid rounded shadow">
                </div>
                <div class="col-lg-6">
                    <h2 class="mb-4">Get in Touch</h2>
                    <ul class="list-unstyled contact-info">
                        <li><strong>Address:</strong> 123 Colombo Srilanka</li>
                        <li><strong>Email:</strong> madawavishwajith7@gmail.com</li>
                        <li><strong>Phone:</strong>0768582404</li>
                        <li><strong>Working Hours:</strong> Mon - Fri: 9:00 AM - 6:00 PM</li>
                    </ul>
                    <div class="mt-4">

                        <a href="#" class="btn btn-outline-primary">Email Us</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Form Section -->
        <section class="bg-light py-5">
            <div class="container">
                <h2 class="text-center mb-4">Send Us a Message</h2>
                <form class="row g-3">
                    <div class="col-md-6">
                        <label for="inputName" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="inputName" placeholder="Enter your name" required>
                    </div>
                    <div class="col-md-6">
                        <label for="inputEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="inputEmail" placeholder="Enter your email" required>
                    </div>
                    <div class="col-12">
                        <label for="inputSubject" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="inputSubject" placeholder="Enter subject" required>
                    </div>
                    <div class="col-12">
                        <label for="inputMessage" class="form-label">Message</label>
                        <textarea class="form-control" id="inputMessage" rows="4" placeholder="Write your message here" required></textarea>
                    </div>
                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Map Section -->
        <section class="my-5">
            <div class="container">
                <h2 class="text-center mb-4">Find Us Here</h2>
                <div class="row">
                    <div class="col-12">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7921.3963588002225!2d79.84973809836565!3d6.926635051509596!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae259111145904f%3A0xbcdb800439ab1198!2sSuduwella%2C%20Colombo!5e0!3m2!1sen!2slk!4v1736534412613!5m2!1sen!2slk" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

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