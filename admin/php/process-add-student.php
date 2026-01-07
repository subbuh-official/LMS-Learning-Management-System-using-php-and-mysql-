<?php
session_start();
require("../includes/db.php");

if($_SERVER['REQUEST_METHOD'] == "POST") {
    // Get form data
    $student_name = $db->real_escape_string($_POST['student_name']);
    $father_name = $db->real_escape_string($_POST['father_name']);
    $gender = $db->real_escape_string($_POST['gender']);
    $religion = $db->real_escape_string($_POST['religion']);
    $class = $db->real_escape_string($_POST['class']);
    $group = $db->real_escape_string($_POST['group']);
    $subject_combination = $db->real_escape_string($_POST['subject_combination']);
     $student_id = $db->real_escape_string($_POST['student_id']);
    $email = $db->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    
    // Check if email already exists
    $check_email = "SELECT id FROM students WHERE email='$email'";
    $email_result = $db->query($check_email);
    
    if($email_result->num_rows > 0) {
        echo "Email already exists! Please use a different email address.";
        exit;
    }
    

    
    // Handle file upload
    $photo_path = '';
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
            $photo_path = $upload_dir . $filename;
            
            if(move_uploaded_file($_FILES['student_photo']['tmp_name'], $photo_path)) {
                $photo_path = 'uploads/students/' . $filename;
            } else {
                echo "Error uploading photo!";
                exit;
            }
        } else {
            echo "Invalid file type or size! Please upload JPG, JPEG or PNG files under 2MB.";
            exit;
        }
    } else {
        echo "Please select a student photo!";
        exit;
    }
    
    // Insert into database
    $sql = "INSERT INTO students (student_id, student_name, father_name, gender, religion, class, group_name, subject_combination, email, password, photo_path, created_at) 
            VALUES ('$student_id', '$student_name', '$father_name', '$gender', '$religion', '$class', '$group', '$subject_combination', '$email', '$password', '$photo_path', NOW())";
    
    if($db->query($sql)) {
        echo "success";
    } else {
        echo "Error: " . $db->error;
    }
} else {
    echo "Invalid request method!";
}
?>