<?php
session_start();
require("../includes/db.php");
if($_SERVER['REQUEST_METHOD']=="POST")
{
     $email = $_POST['email'];
     $password = $_POST['password'];
     $check = "SELECT * FROM admin WHERE email='$email' AND password='$password'";
     $res = $db->query($check);
     if($res->num_rows != 0){
        $_SESSION['admin'] = $email;
        echo "success";
     }
     else{
        echo "User Not Found";
     }
}
else{
       echo "Unothorized Request";
}
?>