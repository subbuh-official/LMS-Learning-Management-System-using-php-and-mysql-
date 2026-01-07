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
    
    // Check if subject_combination column exists in students table
    $check_column = "SHOW COLUMNS FROM students LIKE 'subject_combination'";
    $column_result = $db->query($check_column);
    
    if($column_result->num_rows > 0) {
        // Students table mein subject_combination column hai
        $fetch = "SELECT student_id, student_name, subject_combination
                  FROM students 
                  WHERE class = '$class' 
                  AND group_name = '$group'
                  AND subject_combination = '$combination'
                  ORDER BY student_id, student_name";
    } else {
        // Agar subject_combination column nahi hai, toh sirf class aur group se fetch karo
        $fetch = "SELECT student_id, student_name
                  FROM students 
                  WHERE class = '$class' 
                  AND group_name = '$group'
                  ORDER BY student_id, student_name";
    }
    
    $res = $db->query($fetch);
    
    if($res) {
        if($res->num_rows > 0) {
            $students = array();
            while($row = $res->fetch_assoc()) {
                $students[] = $row;
            }
            
            echo json_encode([
                'status' => 'success',
                'students' => $students,
                'count' => count($students)
            ]);
            
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'No students found for Class ' . $class . ' - ' . $group . ' - ' . $combination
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