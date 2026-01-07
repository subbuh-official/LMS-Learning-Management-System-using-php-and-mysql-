<?php
session_start();
require("./includes/db.php");

if($_SERVER['REQUEST_METHOD'] == "POST") {
    $class = $db->real_escape_string($_POST['class']);
    
    $sql = "SELECT student_id, student_name, father_name, email FROM students 
            WHERE class = '$class' AND status = 'active' 
            ORDER BY student_name ASC";
    $result = $db->query($sql);
    
    $students = [];
    if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
        echo json_encode([
            'success' => true,
            'data' => $students
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'No students found in this class!'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method!'
    ]);
}
?>  