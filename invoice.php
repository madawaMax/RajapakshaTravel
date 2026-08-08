<?php
session_start();

?>
<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Invoice | Raja Travel</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="invoice.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />

    <link rel="icon" href="resource/seller.png" />
</head>

<body class="mt-2 bg-black">

    <div class="container-fluid">
        <div class="row">

            <?php

            require "connection.php";

            if (isset($_SESSION["u"])) {

                $umail = $_SESSION["u"]["email"];
                $uid = $_SESSION["u"]["id"];


            ?>



                <div class="col-12">
                    <hr />
                </div>

                <div class="col-12 btn-toolbar justify-content-end">
                    <button class="btn btn-dark me-2" onclick="printInvoice();"><i class="bi bi-printer-fill"></i> print</button>
                   
                </div>

                <div class="col-12">
                    <hr />
                </div>

                <div class="col-12" id="page">
                    <div class="row">


                        <div class="col-12">
                            <hr class="border border-1 border-primary" />
                        </div>

                        <div class="col-12 mb-4">
                            <div class="row">
                                <div class="col-6">
                                    <h5 class="fw-bold text-light">INVOICE TO :</h5>

                                    <?php

                                    $address_rs = Database::search("SELECT * FROM `invoice` WHERE `user_id` = '" . $uid . "'");
                                    $address_data = $address_rs->fetch_assoc();

                                    ?>

                                    <h2 class="text-light"><?php echo $_SESSION["u"]["fname"] . " " . $_SESSION["u"]["lname"]; ?></h2>

                                    <span class="text-light"><?php echo $umail; ?></span>
                                </div>

                                <?php

                                $invoice_rs = Database::search("SELECT * FROM `invoice`");
                                $invoice_data = $invoice_rs->fetch_assoc();

                                ?>


                                <div class="col-6 text-end mt-4">
                                    <h1 class="text-light">INVOICE 0 <?php echo $invoice_data["i_id"]; ?></h1>
                                    <span class="fw-bold text-light">Date & Time of Invoice : </span><br />
                                    <span><?php echo $invoice_data["date"]; ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <table class="table table-dark table-striped text-light">

                                <thead>
                                    <tr class="border border-1 border-secondary">
                                        <th>#</th>
                                        <th>Order ID & Product</th>
                                        <th class="text-end">Unit Price</th>
                                        <th class="text-end">Person</th>
                                        <th class="text-end">Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="height: 72px;">
                                        <td class=" text-white fs-3"><?php echo $invoice_data["i_id"]; ?></td>
                                        <td>
                                            <span class="fw-bold text-light p-2"><?php echo $invoice_data["order_id"]; ?></span><br />

                                            <?php

                                            $product_rs = Database::search("SELECT * FROM `product` WHERE `id` = '" . $invoice_data["product_id"] . "'");
                                            $product_data = $product_rs->fetch_assoc();

                                            ?>

                                            <span class="fw-bold text-light fs-4 p-2"><?php echo $product_data["title"]; ?></span>
                                        </td>
                                        <td class="fw-bold fs-6 text-end pt-4 text-white" style="background-color: #bcd0c7;">Rs.<?php echo $product_data["price"]; ?> .00</td>
                                        <td class="fw-bold fs-6 text-end pt-4"><?php echo $invoice_data["qty"]; ?></td>
                                        <td class="fw-bold fs-6 text-end pt-4 text-white" style="background-color: #bcd0c7;">Rs. <?php echo $invoice_data["total"]; ?> .00</td>
                                    </tr>
                                </tbody>
                                <tfoot>

                                    <?php


                                    $t = $invoice_data["total"];


                                    ?>



                                  


                                </tfoot>

                            </table>
                        </div>



                        <div class="col-12">
                            <hr class="border border-1 border-success" />
                        </div>

                        <div class="col-12 text-center mb-3">
                            <label class="form-label fs-5 text-black-50 fw-bold">
                                Invoice was created on a computer and is valid without the Signature and Seal.
                            </label>
                        </div>

                    </div>
                </div>

            <?php

            }

            ?>

            <?php include "footer.php"; ?>

        </div>
    </div>

    <script src="script.js"></script>
  
</body>

</html>