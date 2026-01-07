<?php
session_start();
require("../includes/db.php");

if($_SERVER['REQUEST_METHOD'] == "POST") {
    // Get form data
    $subject_name = $db->real_escape_string($_POST['subject_name']);
    $class = $db->real_escape_string($_POST['class']);
    $group = $db->real_escape_string($_POST['group']);
    $subject_combination = $db->real_escape_string($_POST['subject_combination']);
     $subject_code = $db->real_escape_string($_POST['subject_code']);
    
    // Check if Subject already exists
    $check_subject = "SELECT * FROM subjects WHERE subject_name='$subject_name' AND class='$class' AND subject_combination='$subject_combination'";
    $subject_result = $db->query($check_subject);
    
    if($subject_result->num_rows > 0) {
        echo "Subject already exists! Please use a different Subject Name.";
        exit;
    }
    
    // Insert into database
    $sql = "INSERT INTO subjects (subject_name, subject_code, class, group_name, subject_combination, created_at) 
            VALUES ('$subject_name', '$subject_code', '$class', '$group', '$subject_combination', NOW())";
    
    if($db->query($sql)) {
        echo "success";
    } else {
        echo "Error: " . $db->error;
    }
} else {
    echo "Invalid request method!";
}
?>