<?php 

include "connection.php";

$fname = $_POST["f"];
$lname = $_POST["l"];
$email = $_POST["e"];
$username = $_POST["u"];
$password = $_POST["p"];

if(empty($fname)){
    echo ("Please Enter Your user First Name.");
}else if(empty($lname)){
    echo ("Please Enter Your user Last Name.");
}else if(empty($email)){
    echo ("Please Enter Your Email Address.");
}else if(strlen($email) > 100){
    echo ("Email Address Must Contain LOWER THAN 100 characters.");
}else if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    echo ("Invalid Email Address.");
}else if(empty($username)){
    echo ("Please Enter Your User Name.");
}else if(strlen($username)>20){
    echo ("user Name Must Contain LOWER THAN 20 characters.");
}else if(empty($password)){
    echo ("Please Enter Your Password.");
}else if(strlen($password) < 5 || strlen($password) > 20){
    echo ("Password Must Contain 5 to 20 Characters.");
}else{

    $rs = Database::search("SELECT * FROM `user` WHERE `email`='".$email."' OR `user_name`='".$username."'");
    $n = $rs->num_rows;

    if($n > 0){
        echo ("User with the same Email Address or same Mobile Number already exists.");
    }else{

        $d = new DateTime();
        $tz = new DateTimeZone("Asia/Colombo");
        $d->setTimezone($tz);
        $date = $d->format("Y-m-d H:i:s");

        Database::iud("INSERT INTO `user`
        (`fname`,`lname`,`email`,`password`,`join_date_time`,`user_name`,user_type_id,`action_ac_id`) VALUES 
        ('".$fname."','".$lname."','".$email."','".$password."','".$date."','".$username."','2','1')");

        echo ("success");
    }


}
?>