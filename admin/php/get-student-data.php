<?php
session_start();
require("../includes/db.php");

if($_SERVER['REQUEST_METHOD'] == "POST") {
    $student_id = $db->real_escape_string($_POST['student_id']);
    
    $sql = "SELECT * FROM students WHERE student_id = '$student_id'";
    $result = $db->query($sql);
    
    if($result->num_rows > 0) {
        $student = $result->fetch_assoc();
        echo json_encode([
            'success' => true,
            'data' => $student
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Student not found!'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method!'
    ]);
}
?>