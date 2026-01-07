<?php
session_start();
require("../includes/db.php");

if($_SERVER['REQUEST_METHOD'] == "POST") {
    $class = $db->real_escape_string($_POST['class']);
    $gender = isset($_POST['gender']) ? $db->real_escape_string($_POST['gender']) : '';
    
    // Build query - ADD PASSWORD FIELD
    $sql = "SELECT student_id, student_name, father_name, gender, class, group_name, 
                   subject_combination, email, photo_path, password 
            FROM students 
            WHERE class = '$class' 
            AND status = 'active'";
    
    if (!empty($gender)) {
        $sql .= " AND gender = '$gender'";
    }
    
    $sql .= " ORDER BY student_name ASC";
    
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
            'message' => 'No students found for the selected criteria!'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method!'
    ]);
}
?>