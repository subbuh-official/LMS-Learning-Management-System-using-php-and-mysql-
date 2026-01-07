<?php
session_start();
require("../includes/db.php");

if($_SERVER['REQUEST_METHOD'] == "POST") {
    // Get form data
    $student_id = $db->real_escape_string($_POST['student_id']);
    $student_name = $db->real_escape_string($_POST['student_name']);
    $father_name = $db->real_escape_string($_POST['father_name']);
    $gender = $db->real_escape_string($_POST['gender']);
    $religion = $db->real_escape_string($_POST['religion']);
    $class = $db->real_escape_string($_POST['class']);
    $group = $db->real_escape_string($_POST['group']);
    $subject_combination = $db->real_escape_string($_POST['subject_combination']);
    $email = $db->real_escape_string($_POST['email']);
    $password = isset($_POST['password']) ? $db->real_escape_string($_POST['password']) : '';
    $existing_photo = isset($_POST['existing_photo']) ? $db->real_escape_string($_POST['existing_photo']) : '';
    
    // Check if student exists
    $check_student = "SELECT * FROM students WHERE student_id = '$student_id'";
    $student_result = $db->query($check_student);
    
    if($student_result->num_rows == 0) {
        echo "Student not found!";
        exit;
    }
    
    // Check if email already exists for other students
    $check_email = "SELECT student_id FROM students WHERE email='$email' AND student_id != '$student_id'";
    $email_result = $db->query($check_email);
    
    if($email_result->num_rows > 0) {
        echo "Email already exists! Please use a different email address.";
        exit;
    }
    
    // Handle file upload
    $photo_path = $existing_photo; // Keep existing photo by default
    
    if(isset($_FILES['student_photo']) && $_FILES['student_photo']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        if(in_array($_FILES['student_photo']['type'], $allowed_types) && 
           $_FILES['student_photo']['size'] <= $max_size) {
            
            $upload_dir = "../uploads/students/";
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['student_photo']['name'], PATHINFO_EXTENSION);
            $filename = $student_id . '_' . time() . '.' . $file_extension;
            $photo_path_db = 'uploads/students/' . $filename;
            $full_path = $upload_dir . $filename;
            
            if(move_uploaded_file($_FILES['student_photo']['tmp_name'], $full_path)) {
                $photo_path = $photo_path_db;
                
                // Delete old photo if exists
                if($existing_photo && $existing_photo != '' && file_exists("../" . $existing_photo)) {
                    unlink("../" . $existing_photo);
                }
            } else {
                echo "Error uploading photo!";
                exit;
            }
        } else {
            echo "Invalid file type or size! Please upload JPG, JPEG or PNG files under 2MB.";
            exit;
        }
    }
    
    // Build update query
    $sql = "UPDATE students SET 
            student_name = '$student_name',
            father_name = '$father_name',
            gender = '$gender',
            religion = '$religion',
            class = '$class',
            group_name = '$group',
            subject_combination = '$subject_combination',
            email = '$email',
            photo_path = '$photo_path',
            updated_at = NOW()";
    
    // Add password update only if provided
    if(!empty($password)) {
        $sql .= ", password = '$password'";
    }
    
    $sql .= " WHERE student_id = '$student_id'";
    
    if($db->query($sql)) {
        echo "success";
    } else {
        echo "Error updating student: " . $db->error;
    }
} else {
    echo "Invalid request method!";
}
?>