<?php
session_start();
require("../includes/db.php");

if($_SERVER['REQUEST_METHOD'] == "POST") {
    $student_id = $db->real_escape_string($_POST['student_id']);
    
    // First, get student photo path to delete the file
    $get_student = "SELECT photo_path FROM students WHERE student_id = '$student_id'";
    $result = $db->query($get_student);
    
    if($result->num_rows > 0) {
        $student = $result->fetch_assoc();
        
        // Delete photo file if exists
        if($student['photo_path'] && file_exists("../" . $student['photo_path'])) {
            unlink("../" . $student['photo_path']);
        }
        
        // Delete student from database (soft delete by setting status to 'deleted')
        $sql = "DELETE FROM students WHERE student_id = '$student_id'";
        
        if($db->query($sql)) {
            echo json_encode([
                'success' => true,
                'message' => 'Student deleted successfully!'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Error deleting student: ' . $db->error
            ]);
        }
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