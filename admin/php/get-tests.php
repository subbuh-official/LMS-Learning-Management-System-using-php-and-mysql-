<?php
session_start(); // Add session start
include("../includes/db.php");

// Debugging: Check if file is being accessed
error_log("get-tests.php accessed");

if($_SERVER['REQUEST_METHOD'] == "POST") {
    
    // Check if class parameter exists
    if(!isset($_POST['classname'])) {
        error_log("classname parameter missing");
        echo json_encode([
            'status' => 'error', 
            'message' => 'Class parameter missing'
        ]);
        exit();
    }
    
    // Security: Always sanitize input
    $class = mysqli_real_escape_string($db, $_POST['classname']);
    error_log("Fetching tests for class: " . $class);
    
    $fetch = "SELECT id, test_name FROM tests WHERE class='$class'";
    error_log("SQL Query: " . $fetch);
    
    $res = $db->query($fetch);
    
    if($res) {
        if($res->num_rows > 0) {
            $tests = array();
            while($row = $res->fetch_assoc()) {
                $tests[] = $row;
            }
            
            error_log("Found " . count($tests) . " tests");
            
            // Return JSON response for AJAX
            echo json_encode([
                'status' => 'success',
                'tests' => $tests
            ]);
            
        } else {
            error_log("No tests found for class: " . $class);
            echo json_encode([
                'status' => 'error',
                'message' => 'No tests found for this class'
            ]);
        }
    } else {
        error_log("Query failed: " . $db->error);
        echo json_encode([
            'status' => 'error',
            'message' => 'Database query failed: ' . $db->error
        ]);
    }
} else {
    error_log("Invalid request method: " . $_SERVER['REQUEST_METHOD']);
    echo json_encode([
        'status' => 'error', 
        'message' => 'Invalid request method'
    ]);
}
?>