<?php

include "connection.php";

$pageno = 0;
$page = $_POST["p"];

if (0 != $page) {
    $pageno = $page;
} else {
    $pageno = 1;
}

$q = "SELECT * FROM `product`
INNER JOIN `product_image` ON `product`.id = `product_image`.product_id
 WHERE `product`.id = `product_image`.product_id";

$rs = Database::search($q);

$n = $rs->num_rows;


$result_per_page = 4;
$num_of_pages = ceil($n / $result_per_page);

$pageresult = ($pageno - 1) * $result_per_page;

$q2 = $q . " LIMIT $result_per_page OFFSET $pageresult";
$rs2 = Database::search($q2);
$n2 = $rs2->num_rows;

if ($n2 == 0) {
    echo ("no product here");
} else {

    for ($i = 0; $i < $n2; $i++) {
        # code...

        $d = $rs2->fetch_assoc();

?>


        <div class="card col-6 col-lg-2 mt-2 mb-2 " style="width: 15rem;">
            <a href="singlepackage.php?id=<?php echo $d['product_id']?>">
                <img src="<?php echo $d["image1"] ?>" class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
            </a>

            <div class="card-body ms-0 m-0 text-center">
                <h5 class="card-title fs-6 fw-bold"> <span class="badge bg-info"><?php echo $d["title"] ?></span></h5>
                <span class="card-text text-primary">Rs. <?php echo $d["price"] ?></span> <br />
                <span class="card-text text-success fw-bold"> Package Available</span><br /><br />

                <button class="col-12 btn btn-outline-info mt-2" onclick="">Add to Cart</button>



            </div>
        </div>



    <?php

    }

    ?>




    <!-- pageination -->

    <div class="mt-5 d-flex justify-content-end ">
        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <li class="page-item"><a class="page-link" <?php
                                                            if ($pageno <= 1) {
                                                                echo ("page no");
                                                            } else {

                                                            ?> onclick="loadPackage(<?php echo ($pageno - 1) ?>);" <?php
                                                                                                                    }
                                                                                                                        ?>>Previous</a></li>


                <?php
                for ($y = 1; $y <= $num_of_pages; $y++) {


                    if ($y == $pageno) {

                ?>

                        <li class="page-item active">
                            <a class="page-link" onclick="loadPackage(<?php echo $y ?>);"><?php echo ($y) ?></a>
                        </li>

                    <?php
                    } else {

                    ?>

                        <li class="page-item ">
                            <a class="page-link" onclick="loadPackage(<?php echo $y ?>);"><?php echo ($y) ?></a></a>
                        </li>

                <?php

                    }
                }

                ?>


                <li class="page-item"><a class="page-link" <?php
                                                            if ($pageno >= $num_of_pages) {
                                                                echo ("page not found");
                                                            } else {
                                                            ?> onclick="loadPackage(<?php echo ($pageno + 1) ?>);" <?php
                                                                                                                    }
                                                                                                                        ?>>Next</a></li>
            </ul>
        </nav>
    </div>

    <!-- pageination -->




<?php
}

?>