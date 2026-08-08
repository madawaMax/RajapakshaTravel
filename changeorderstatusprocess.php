<?php 

include "connection.php";

$uid = $_POST["u"];

//echo($uid)

if(empty($uid)){
    echo("please enter Username");
}else{

   $rs =  Database::search("SELECT * FROM `user` INNER JOIN `invoice` ON `invoice`.`user_id` = `user`.`id` WHERE `user_name`='".$uid."'");
  $n =  $rs->num_rows;

  if($n==1){
   // echo("success");
   $d = $rs->fetch_assoc();

   if($d["status_s_id"]==1){
    echo("complete ");

   Database::iud("UPDATE `invoice` SET `status_s_id`='2' ");
   }else{
    echo("pending ");
    Database::iud("UPDATE `invoice` SET `status_s_id`='1'");
   }
  }else {
    echo("invalid");
  }
}
?>