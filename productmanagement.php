<?php

require_once 'connection.php';

$rs = Database::search("SELECT * FROM `product`");


$n = $rs->num_rows;

for ($i = 0; $i < $n; $i++) {

    $d = $rs->fetch_assoc();

?>


    <tr>
        <td><?php echo $d["id"]?></td>
        <td><?php echo $d["title"]?></td>
     
        <td><?php echo $d["price"]?></td>
    
        <td>
            <button class="btn btn-sm btn-light" onclick="updateproduct(<?php echo $d['id']; ?>);">Update</a></button>

           
             <button class="btn btn-sm btn-danger" onclick="deleteproduc('<?php echo $d['id']?>');">Delete</button>
        </td>
    </tr>



<?php

}



?>