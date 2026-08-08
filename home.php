<?php

session_start();

if (isset($_SESSION["u"])) {

?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Index</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link href="index.css" rel="stylesheet">
        <link rel="icon" href="Resources/Logo/Raja.png" />
    </head>

    <body onload="loadPackage(0);" >

        <div class="container-fluid">

            <div class="row">
                <?php include "header.php" ?>
                <hr />
                <hr />
                <hr />
                <hr />

            </div>

            <div class="row">
                <div class="col-12  ">
                    <div class="row">
                        <div class="  imgdiv">
                            <img src="Resources/Logo/Raja.png" class="img">
                            <h5 class="mt-5 20">RAJAPAKSHA TOUR</h5>
                        </div>
                    </div>
                </div>
            </div>

            <!-- carocel -->

            <div class="row">
                <div class="col-12 mt-5">
                    <div class="row justify-content-center">
                        <div style="width: 900px; height: 480px;">
                            <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-indicators">
                                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                                </div>
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="Resources/carocel/nature-4425147_1280.jpg" class="d-block w-100" alt="...">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h5>RAJAPAKSHA TOUR</h5>
                                            <p>Some representative placeholder content for the first slide.</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="Resources/carocel/sri-lanka-5222494_1280.jpg" class="d-block w-100" alt="...">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h5>RAJAPAKSHA TOUR</h5>
                                            <p>Some representative placeholder content for the second slide.</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="Resources/carocel/pexels-shaani-sewwandi-1401278-2937148.jpg" class="d-block w-100" alt="...">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h5>RAJAPAKSHA TOUR</h5>
                                            <p>Some representative placeholder content for the third slide.</p>
                                        </div>
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- carocel -->

            <div class="row">
                <div class="col-12">
                    <div class="row">
                        <div class="  imgdiv">
                            <h5 class="mt-5">featured PAckages
                            </h5>
                        </div>

                        <!-- card -->

                        <div class="col-12">

                            <div class="row justify-content-center gap-2" id="cartid">
                               







                            </div>
                            <!-- card -->



                         

                            <!-- category list -->

                            <hr />

                            <div class="imgdiv">
                                <h2 class="mt-5"> Our Popular Packages</h2>

                            </div>



                            <div class="col-12">

                                <div class="row justify-content-center gap-2">
                                    <div class="card col-6 col-lg-2 mt-2 mb-2 " style="width: 12rem;">
                                        <img src="Resources/ratepackage/c4.jpg" class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
                                        <div class="card-body ms-0 m-0 text-center">

                                            <h5 class="card-title fs-6 fw-bold"> <span class="badge bg-info">New</span></h5>
                                            <span class="card-text text-success fw-bold"> Package Available</span><br /><br />

                                        </div>
                                    </div>




                                    <div class="card col-6 col-lg-2 mt-2 mb-2 " style="width: 12rem;">
                                        <img src="Resources/ratepackage/g3.jpg" class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
                                        <div class="card-body ms-0 m-0 text-center">

                                            <h5 class="card-title fs-6 fw-bold"> <span class="badge bg-info">New</span></h5>
                                            <span class="card-text text-success fw-bold"> Package Available</span><br /><br />

                                        </div>
                                    </div>




                                    <div class="card col-6 col-lg-2 mt-2 mb-2 " style="width: 12rem;">
                                        <img src="Resources/ratepackage/y4.jpg" class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
                                        <div class="card-body ms-0 m-0 text-center">

                                            <h5 class="card-title fs-6 fw-bold"> <span class="badge bg-info">New</span></h5>
                                            <span class="card-text text-success fw-bold"> Package Available</span><br /><br />

                                        </div>
                                    </div>




                                    <div class="card col-6 col-lg-2 mt-2 mb-2 " style="width: 12rem;">
                                        <img src="Resources/ratepackage/n1.jpg" class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
                                        <div class="card-body ms-0 m-0 text-center">

                                            <h5 class="card-title fs-6 fw-bold"> <span class="badge bg-info">New</span></h5>
                                            <span class="card-text text-success fw-bold"> Package Available</span><br /><br />

                                        </div>
                                    </div>




                                    <div class="card col-6 col-lg-2 mt-2 mb-2 " style="width: 12rem;">
                                        <img src="Resources/ratepackage/jaffna-1771973_1280.jpg" class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
                                        <div class="card-body ms-0 m-0 text-center">

                                            <h5 class="card-title fs-6 fw-bold"> <span class="badge bg-info">New</span></h5>
                                            <span class="card-text text-success fw-bold"> Items Available</span><br /><br />

                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!-- category list -->

                        </div>
                    </div>


                </div>
            </div>

            <!-- footer -->

            <div class="row">



                <?php include "footer.php" ?>
            </div>
            <!-- footer -->
        </div>


        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <script src="script.js"></script>
    </body>

    </html>


<?php


} else {
    header("Location: index.php");
    exit();
}



?>