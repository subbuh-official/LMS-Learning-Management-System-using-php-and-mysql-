<?php
session_start();
include("../includes/db.php");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $db->real_escape_string($_POST['student_id']);
    $name = $db->real_escape_string($_POST['name']);
    $father_name = $db->real_escape_string($_POST['father_name']);
    $class = $db->real_escape_string($_POST['class']);
    $day = $db->real_escape_string($_POST['day']);
    $month = $db->real_escape_string($_POST['month']);
    $year = $db->real_escape_string($_POST['year']);
    $status = $db->real_escape_string($_POST['status']);
    
    // Check if attendance already exists for this student on this date
    $check_sql = "SELECT id FROM attendence WHERE student_id = '$student_id' AND day = '$day' AND month = '$month' AND year = '$year'";
    $check_result = $db->query($check_sql);
    
    if($check_result && $check_result->num_rows > 0) {
        // Update existing record
        $update_sql = "UPDATE attendence SET status = '$status' WHERE student_id = '$student_id' AND day = '$day' AND month = '$month' AND year = '$year'";
        if($db->query($update_sql)) {
            echo json_encode(['status' => 'success', 'message' => 'Attendance updated successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update attendance: ' . $db->error]);
        }
    } else {
        // Insert new record
        $insert_sql = "INSERT INTO attendence (student_id, name, father_name, class, day, month, year, status) 
                      VALUES ('$student_id', '$name', '$father_name', '$class', '$day', '$month', '$year', '$status')";
        
        if($db->query($insert_sql)) {
            echo json_encode(['status' => 'success', 'message' => 'Attendance saved successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to save attendance: ' . $db->error]);
        }
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>