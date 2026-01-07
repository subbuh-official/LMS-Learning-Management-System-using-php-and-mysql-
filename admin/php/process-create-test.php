<?php
include("../includes/db.php");
if($_SERVER['REQUEST_METHOD']=="POST")
{
 $testname = $_POST['testname'];
 $classname = $_POST['classname'];
 $check = "SELECT * FROM tests WHERE test_name='$testname' AND class='$classname'";
 $res = $db->query($check);
 if($res->num_rows>0){
    echo "This 
    xTest For This Class Already Exists";
 }
 else{
    $store = "INSERT INTO tests(test_name,class) VALUES('$testname','$classname')";
    $response = $db->query($store);
    if($response){
        echo "Test Created Successfully";
    }
    else{
        echo "Failed In Creating new Test";
    }
 }
}
else
{
    echo "Unothorized";
}
?>