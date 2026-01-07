<?php
session_start();
include("../includes/db.php");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $classname = $db->real_escape_string($_POST['classname']);
    
    // Fetch all students from the selected class
    $sql = "SELECT student_id, student_name, father_name, group_name, student_id 
            FROM students 
            WHERE class = '$classname' 
            ORDER BY student_id, student_name";
    
    $result = $db->query($sql);
    
    if($result && $result->num_rows > 0) {
        $students = [];
        while($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
        
        echo json_encode([
            'status' => 'success',
            'count' => count($students),
            'students' => $students
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'No students found in this class'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
}
?>