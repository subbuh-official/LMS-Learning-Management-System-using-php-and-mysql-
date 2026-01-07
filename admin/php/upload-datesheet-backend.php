<?php
session_start();
if(!isset($_SESSION['admin'])){
    echo json_encode(['success' => false, 'message' => 'Unauthorized access!']);
    exit();
}

// Database connection
include('../includes/db.php');

// Set content type to JSON
header('Content-Type: application/json');

// Debug logging
error_log("=== UPLOAD DATESHEET BACKEND ===");
error_log("Request Method: " . $_SERVER['REQUEST_METHOD']);
error_log("POST Data: " . print_r($_POST, true));
error_log("FILES Data: " . print_r($_FILES, true));

// Check if it's POST request
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method!']);
    exit();
}

// Get form data
$class = isset($_POST['class']) ? mysqli_real_escape_string($db, $_POST['class']) : '';
$test = isset($_POST['test']) ? mysqli_real_escape_string($db, $_POST['test']) : '';
$uploaded_by = "Admin"; // You can get from session

error_log("Processing upload for class: " . $class . " and test: " . $test);

// Validate class and test
if (empty($class)) {
    echo json_encode(['success' => false, 'message' => 'Class is required!']);
    exit();
}

if (empty($test)) {
    echo json_encode(['success' => false, 'message' => 'Test is required!']);
    exit();
}

// Check if file was uploaded
if (!isset($_FILES['pdf_file']) || $_FILES['pdf_file']['error'] !== UPLOAD_ERR_OK) {
    $error_code = $_FILES['pdf_file']['error'] ?? 'No file uploaded';
    error_log("File upload error: " . $error_code);
    echo json_encode(['success' => false, 'message' => 'Please select a PDF file to upload! Error: ' . $error_code]);
    exit();
}

$file = $_FILES['pdf_file'];
error_log("File uploaded: " . $file['name'] . " Size: " . $file['size']);

// Validate file type
$allowed_types = ['application/pdf'];
$file_type = mime_content_type($file['tmp_name']);

if (!in_array($file_type, $allowed_types)) {
    error_log("Invalid file type: " . $file_type);
    echo json_encode(['success' => false, 'message' => 'Only PDF files are allowed!']);
    exit();
}

// Validate file size (max 10MB)
if ($file['size'] > 10 * 1024 * 1024) {
    error_log("File too large: " . $file['size']);
    echo json_encode(['success' => false, 'message' => 'File size must be less than 10MB!']);
    exit();
}

// Create uploads directory if not exists
$upload_dir = "../uploads/datesheets/";
if (!file_exists($upload_dir)) {
    if (!mkdir($upload_dir, 0777, true)) {
        error_log("Failed to create upload directory: " . $upload_dir);
        echo json_encode(['success' => false, 'message' => 'Failed to create upload directory!']);
        exit();
    }
    error_log("Created upload directory: " . $upload_dir);
}

// Generate unique filename
$file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = "datesheet_class_" . $class . "_test_" . preg_replace('/[^a-zA-Z0-9]/', '_', $test) . "_" . time() . "." . $file_extension;
$file_path = $upload_dir . $filename;

error_log("Generated filename: " . $filename);
error_log("File path: " . $file_path);

// Check if datesheet already exists for this class and test
$check_query = "SELECT * FROM datesheets WHERE class = '$class' AND test = '$test'";
error_log("Check query: " . $check_query);
$check_result = mysqli_query($db, $check_query);

if ($check_result === false) {
    $error = mysqli_error($db);
    error_log("Database error in check: " . $error);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $error]);
    exit();
}

// Move uploaded file
if (move_uploaded_file($file['tmp_name'], $file_path)) {
    error_log("File moved successfully to: " . $file_path);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Update existing datesheet
        $existing = mysqli_fetch_assoc($check_result);
        $old_file = $upload_dir . $existing['pdf_file'];
        
        error_log("Updating existing datesheet for class: " . $class . " and test: " . $test);
        
        // Delete old file
        if (file_exists($old_file)) {
            if (!unlink($old_file)) {
                error_log("Failed to delete old file: " . $old_file);
            } else {
                error_log("Deleted old file: " . $old_file);
            }
        }
        
        $update_query = "UPDATE datesheets SET pdf_file = '$filename', file_size = '{$file['size']}', uploaded_at = NOW(), uploaded_by = '$uploaded_by' WHERE class = '$class' AND test = '$test'";
        error_log("Update query: " . $update_query);
        $result = mysqli_query($db, $update_query);
        
        if ($result) {
            error_log("Datesheet updated successfully");
            echo json_encode(['success' => true, 'message' => 'Datesheet updated successfully for ' . $test . '!']);
        } else {
            $error = mysqli_error($db);
            error_log("Update failed: " . $error);
            // Delete uploaded file if database update failed
            unlink($file_path);
            echo json_encode(['success' => false, 'message' => 'Error updating datesheet: ' . $error]);
        }
    } else {
        // Insert new datesheet
        error_log("Inserting new datesheet for class: " . $class . " and test: " . $test);
        
        $insert_query = "INSERT INTO datesheets (class, test, pdf_file, file_size, uploaded_by) VALUES ('$class', '$test', '$filename', '{$file['size']}', '$uploaded_by')";
        error_log("Insert query: " . $insert_query);
        $result = mysqli_query($db, $insert_query);
        
        if ($result) {
            error_log("Datesheet inserted successfully");
            echo json_encode(['success' => true, 'message' => 'Datesheet uploaded successfully for ' . $test . '!']);
        } else {
            $error = mysqli_error($db);
            error_log("Insert failed: " . $error);
            // Delete uploaded file if database insert failed
            unlink($file_path);
            echo json_encode(['success' => false, 'message' => 'Error uploading datesheet: ' . $error]);
        }
    }
} else {
    error_log("Failed to move uploaded file");
    echo json_encode(['success' => false, 'message' => 'Error uploading file!']);
}

// Close database connection
mysqli_close($db);
?>