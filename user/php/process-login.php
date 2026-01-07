<?php
session_start();
include("../includes/db.php");
if($_SERVER['REQUEST_METHOD']=="POST")
{
     $email = $_POST['email'];
     $password = $_POST['password'];
     $check = "SELECT * FROM students WHERE email='$email' AND password='$password'";
     $res = $db->query($check);
     if($res->num_rows > 0){
        $_SESSION['user']=$email;
        echo "success";
     }
     else{
        echo "Wrong Username Or Password";
     }
}
else {
    echo "Unothorized Request";
}
?>