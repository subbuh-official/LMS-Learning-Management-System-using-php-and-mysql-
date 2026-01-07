<?php
session_start();
if(!isset($_SESSION['admin'])){
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

include("../includes/db.php");

if($_SERVER['REQUEST_METHOD'] == "POST") {
    
    if(!isset($_POST['classname'])) {
        echo json_encode([
            'status' => 'error', 
            'message' => 'Class parameter missing'
        ]);
        exit();
    }
    
    $class = mysqli_real_escape_string($db, $_POST['classname']);
    
    // Directly fetch group_name from students table
    $fetch = "SELECT DISTINCT group_name 
              FROM students 
              WHERE class = '$class' 
              AND group_name IS NOT NULL 
              AND group_name != ''
              ORDER BY group_name";
    
    $res = $db->query($fetch);
    
    if($res && $res->num_rows > 0) {
        $groups = array();
        while($row = $res->fetch_assoc()) {
            $groups[] = $row;
        }
        
        echo json_encode([
            'status' => 'success',
            'groups' => $groups
        ]);
        
    } else {
       
        echo json_encode([
            'status' => 'error',
            'message' => 'No groups found for this class'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Invalid request method'
    ]);
}
?>