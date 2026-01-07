<?php
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['admin'])){
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

include("../includes/db.php");

// Error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit();
}

// Log incoming data for debugging
error_log("=== INDIVIDUAL MARKS SAVE ===");
error_log("POST Data: " . print_r($_POST, true));

// Get all parameters - FIXED: Now directly using test name
$class = $_POST['class'] ?? '';
$group = $_POST['group'] ?? '';
$combination = $_POST['combination'] ?? '';
$subject_id = $_POST['subject'] ?? '';
$test_name = $_POST['testname'] ?? ''; // Directly get test name
$total_marks = $_POST['total_marks'] ?? 100;
$marks_data_json = $_POST['marks_data'] ?? '[]';

error_log("Processing: Class=$class, Subject=$subject_id, TestName=$test_name, TotalMarks=$total_marks");

// Validate required fields
if(empty($class) || empty($subject_id) || empty($test_name) || empty($marks_data_json)) {
    $error_msg = "Missing required fields: " . 
                 (empty($class) ? "class " : "") . 
                 (empty($subject_id) ? "subject " : "") . 
                 (empty($test_name) ? "testname " : "") . 
                 (empty($marks_data_json) ? "marks_data" : "");
    error_log("❌ $error_msg");
    echo json_encode(['status' => 'error', 'message' => $error_msg]);
    exit();
}

// Decode marks data
$marks_array = json_decode($marks_data_json, true);
if(!is_array($marks_array) || empty($marks_array)) {
    $error_msg = "Invalid or empty marks data";
    error_log("❌ $error_msg");
    echo json_encode(['status' => 'error', 'message' => $error_msg]);
    exit();
}

error_log("Marks data received: " . print_r($marks_array, true));

// Get subject name from subjects table
$subject_name = "Unknown Subject";
$subject_query = "SELECT subject_name FROM subjects WHERE id = '$subject_id'";
$subject_result = $db->query($subject_query);

if($subject_result && $subject_result->num_rows > 0) {
    $subject_data = $subject_result->fetch_assoc();
    $subject_name = $subject_data['subject_name'];
    error_log("✅ Subject found: $subject_name");
} else {
    error_log("⚠️ Subject not found with ID: $subject_id, using default name");
}

error_log("Test Name to be stored: $test_name");

$inserted = 0;
$errors = [];

// Process each student (should be only one in individual mode)
foreach($marks_array as $index => $record) {
    error_log("--- Processing student $index ---");
    
    $student_id = $record['student_id'] ?? null;
    $obtain_marks = $record['marks'] ?? null;
    
    error_log("Student ID: $student_id, Marks: $obtain_marks");
    
    // Validate student data
    if(empty($student_id)) {
        $error_msg = "Empty student ID";
        error_log("❌ $error_msg");
        $errors[] = $error_msg;
        continue;
    }
    
    if($obtain_marks === null || $obtain_marks === '') {
        $error_msg = "Empty marks for student ID: $student_id";
        error_log("❌ $error_msg");
        $errors[] = $error_msg;
        continue;
    }
    
    // Validate marks range
    if($obtain_marks < 0 || $obtain_marks > $total_marks) {
        $error_msg = "Invalid marks ($obtain_marks) for student $student_id. Max: $total_marks";
        error_log("❌ $error_msg");
        $errors[] = $error_msg;
        continue;
    }
    
    // Get student details
    $student_query = "SELECT student_name, father_name FROM students WHERE student_id = '$student_id'";
    error_log("Student Query: $student_query");
    
    $student_result = $db->query($student_query);
    
    if(!$student_result) {
        $error_msg = "Database error: " . $db->error;
        error_log("❌ $error_msg");
        $errors[] = $error_msg;
        continue;
    }
    
    if($student_result->num_rows === 0) {
        $error_msg = "Student not found with ID: $student_id";
        error_log("❌ $error_msg");
        $errors[] = $error_msg;
        continue;
    }
    
    // Student found, get details
    $student_data = $student_result->fetch_assoc();
    $student_name = $student_data['student_name'];
    $father_name = $student_data['father_name'] ?? '';
    
    error_log("✅ Student found: $student_name, Father: $father_name");
    
    // Check if marks already exist for this student, test and subject
    $check_sql = "SELECT id FROM results 
                  WHERE student_id = '$student_id' 
                  AND test_name = '$test_name' 
                  AND subject = '$subject_name'";
    
    error_log("Check existing marks: $check_sql");
    $check_result = $db->query($check_sql);
    
    if($check_result && $check_result->num_rows > 0) {
        // Update existing record
        $update_sql = "UPDATE results 
                      SET obtain_marks = '$obtain_marks', 
                          total_marks = '$total_marks',
                          updated_at = NOW() 
                      WHERE student_id = '$student_id' 
                      AND test_name = '$test_name' 
                      AND subject = '$subject_name'";
        
        error_log("Update SQL: $update_sql");
        
        if($db->query($update_sql)) {
            $inserted++;
            error_log("✅ UPDATED marks for $student_name: $obtain_marks/$total_marks (Test: $test_name)");
        } else {
            $error_msg = "Update failed for $student_name: " . $db->error;
            error_log("❌ $error_msg");
            $errors[] = $error_msg;
        }
    } else {
        // Insert new record
        $insert_sql = "INSERT INTO results 
                      (student_id, student_name, father_name, test_name, subject, total_marks, obtain_marks) 
                      VALUES 
                      ('$student_id', '$student_name', '$father_name', '$test_name', '$subject_name', '$total_marks', '$obtain_marks')";
        
        error_log("Insert SQL: $insert_sql");
        
        if($db->query($insert_sql)) {
            $inserted++;
            error_log("✅ INSERTED marks for $student_name: $obtain_marks/$total_marks (Test: $test_name)");
        } else {
            $error_msg = "Insert failed for $student_name: " . $db->error;
            error_log("❌ $error_msg");
            $errors[] = $error_msg;
        }
    }
}

error_log("=== PROCESSING COMPLETE ===");
error_log("Inserted/Updated: $inserted, Errors: " . count($errors));

// Prepare response
if($inserted > 0) {
    $message = "Marks saved successfully for test: $test_name!";
    if(count($errors) > 0) {
        $message .= " (with " . count($errors) . " warnings)";
    }
    
    echo json_encode([
        'status' => 'success',
        'message' => $message,
        'inserted' => $inserted,
        'errors' => $errors
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to save marks. ' . (implode(', ', $errors) ?: 'Unknown error'),
        'inserted' => $inserted,
        'errors' => $errors
    ]);
}
?>