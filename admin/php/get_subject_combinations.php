<?php
session_start();
if(!isset($_SESSION['admin'])){
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

include("../includes/db.php");

if($_SERVER['REQUEST_METHOD'] == "POST") {
    
    if(!isset($_POST['classname']) || !isset($_POST['groupname'])) {
        echo json_encode([
            'status' => 'error', 
            'message' => 'Class or Group parameter missing'
        ]);
        exit();
    }
    
    $class = mysqli_real_escape_string($db, $_POST['classname']);
    $group = mysqli_real_escape_string($db, $_POST['groupname']);
    
    // Pehle check karein subject_combinations table exist karti hai ya nahi
    $check_table = "SHOW TABLES LIKE 'subject_combinations'";
    $table_result = $db->query($check_table);
    
    if($table_result->num_rows > 0) {
        // Option A: Alag table se fetch karein
        $fetch = "SELECT DISTINCT combination_id, combination_name 
                  FROM subject_combinations 
                  WHERE class = '$class' 
                  AND group_name = '$group'
                  AND combination_name IS NOT NULL 
                  AND TRIM(combination_name) != ''
                  ORDER BY combination_name";
    } else {
        // Option B: Students table se fetch karein
        $fetch = "SELECT DISTINCT subject_combination as combination_name 
                  FROM students 
                  WHERE class = '$class' 
                  AND group_name = '$group'
                  AND subject_combination IS NOT NULL 
                  AND TRIM(subject_combination) != ''
                  ORDER BY subject_combination";
    }
    
    $res = $db->query($fetch);
    
    if($res) {
        if($res->num_rows > 0) {
            $combinations = array();
            while($row = $res->fetch_assoc()) {
                $combinations[] = $row;
            }
            
            echo json_encode([
                'status' => 'success',
                'combinations' => $combinations,
                'count' => count($combinations)
            ]);
            
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'No subject combinations found for Class ' . $class . ' - ' . $group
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