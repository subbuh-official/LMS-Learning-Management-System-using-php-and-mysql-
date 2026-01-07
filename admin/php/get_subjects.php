<?php
session_start();
if(!isset($_SESSION['admin'])){
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

include("../includes/db.php");

if($_SERVER['REQUEST_METHOD'] == "POST") {
    
    if(!isset($_POST['classname']) || !isset($_POST['groupname']) || !isset($_POST['combination'])) {
        echo json_encode([
            'status' => 'error', 
            'message' => 'Class, Group or Combination parameter missing'
        ]);
        exit();
    }
    
    $class = mysqli_real_escape_string($db, $_POST['classname']);
    $group = mysqli_real_escape_string($db, $_POST['groupname']);
    $combination = mysqli_real_escape_string($db, $_POST['combination']);
    
    // Directly fetch from subjects table with all conditions
    $fetch = "SELECT id, subject_name, subject_code
              FROM subjects 
              WHERE class = '$class' 
              AND group_name = '$group'
              AND subject_combination = '$combination'
              AND subject_name IS NOT NULL 
              AND TRIM(subject_name) != ''
              ORDER BY subject_name";
    
    $res = $db->query($fetch);
    
    if($res) {
        if($res->num_rows > 0) {
            $subjects = array();
            while($row = $res->fetch_assoc()) {
                $subjects[] = $row;
            }
            
            echo json_encode([
                'status' => 'success',
                'subjects' => $subjects,
                'count' => count($subjects)
            ]);
            
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'No subjects found for Class ' . $class . ' - ' . $group . ' - ' . $combination
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Database query failed: ' . $db->error
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Invalid request method'
    ]);
}
?>