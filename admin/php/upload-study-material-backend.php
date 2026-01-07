<?php
session_start();
include("../includes/db.php");

// Set content type to JSON
header('Content-Type: application/json');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get form data
        $title = trim($_POST['title']);
        $description = trim($_POST['description'] ?? '');
        $class = $_POST['class'];
        $subject = $_POST['subject'] ?? '';
        $uploaded_by = $_POST['uploaded_by'] ?? 'Admin';

        // Validate required fields
        if (empty($title) || empty($class)) {
            throw new Exception('Title and Class are required fields');
        }

        // Check if file is uploaded
        if (!isset($_FILES['document_file']) || $_FILES['document_file']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Please select a valid file');
        }

        $file = $_FILES['document_file'];
        
        // File validation
        $allowed_extensions = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'txt'];
        
        $file_name = $file['name'];
        $file_tmp = $file['tmp_name'];
        $file_size = $file['size'];
        
        // Get file extension
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Validate file extension
        if (!in_array($file_ext, $allowed_extensions)) {
            throw new Exception('Invalid file type. Allowed: PDF, DOC, DOCX, PPT, PPTX, TXT');
        }
        
        // Validate file size (25MB)
        if ($file_size > 25 * 1024 * 1024) {
            throw new Exception('File size must be less than 25MB');
        }
        
        // Create upload directory if not exists
        $upload_dir = "../admin/php/.uploads/study_materials/";
        if (!is_dir($upload_dir)) {
            if (!mkdir($upload_dir, 0777, true)) {
                throw new Exception('Failed to create upload directory');
            }
        }

        // Create class directory if not exists
        $class_dir = $upload_dir . "class_" . $class . "/";
        if (!is_dir($class_dir)) {
            if (!mkdir($class_dir, 0777, true)) {
                throw new Exception('Failed to create class directory');
            }
        }

        // Generate unique file name to prevent overwriting
        $new_file_name = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file_name);
        $file_path = $class_dir . $new_file_name;

        // Store relative path in database (for student access)
        $relative_path = "../admin/php/.uploads/study_materials/class_" . $class . "/" . $new_file_name;
        
        // Move uploaded file
        if (move_uploaded_file($file_tmp, $file_path)) {
            // Insert into database
            $stmt = $db->prepare("INSERT INTO study_materials 
                                (title, description, class, subject, file_name, file_path, file_size, file_type, uploaded_by) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            if (!$stmt) {
                throw new Exception('Database prepare error: ' . $db->error);
            }
            
            // Get file type
            $file_type = $file['type'];
            if (function_exists('mime_content_type')) {
                $file_type = mime_content_type($file_path) ?: $file['type'];
            }
            
            $stmt->bind_param("ssssssiss", 
                $title, 
                $description, 
                $class, 
                $subject, 
                $file_name, 
                $relative_path,  // Store relative path for student access
                $file_size, 
                $file_type, 
                $uploaded_by
            );
            
            if ($stmt->execute()) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Study material uploaded successfully!',
                    'file_id' => $stmt->insert_id,
                    'file_path' => $relative_path // For debugging
                ]);
            } else {
                // Delete the uploaded file if database insertion fails
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
                throw new Exception('Database error: ' . $stmt->error);
            }
            
            $stmt->close();
            
        } else {
            throw new Exception('Failed to upload file. Please try again. Check directory permissions.');
        }
        
    } catch (Exception $e) {
        // Clean up any uploaded file if error occurred
        if (isset($file_path) && file_exists($file_path)) {
            unlink($file_path);
        }
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>