<?php
session_start();
include("../includes/db.php");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $db->real_escape_string($_POST['student_id']);
    $month = isset($_POST['month']) ? $db->real_escape_string($_POST['month']) : '';
    $year = isset($_POST['year']) ? $db->real_escape_string($_POST['year']) : '';
    
    // Build query based on filters
    $where_conditions = ["student_id = '$student_id'"];
    
    if (!empty($month)) {
        $where_conditions[] = "month = '$month'";
    }
    
    if (!empty($year)) {
        $where_conditions[] = "year = '$year'";
    }
    
    $where_clause = implode(' AND ', $where_conditions);
    
    // Fetch attendance records
    $sql = "SELECT day, month, year, status 
            FROM attendence 
            WHERE student_id='$student_id' AND month='$month' AND year='$year' 
            ORDER BY year DESC, month DESC, day DESC";
    
    $result = $db->query($sql);
    
    if($result && $result->num_rows > 0) {
        $attendance = [];
        while($row = $result->fetch_assoc()) {
            $attendance[] = $row;
        }
        
        // Calculate summary
        $summary_sql = "SELECT 
                            COUNT(*) as total_days,
                            SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_days
                        FROM attendence 
                        WHERE $where_clause";
        
        $summary_result = $db->query($summary_sql);
        $summary = $summary_result->fetch_assoc();
        
        echo json_encode([
            'status' => 'success',
            'attendance' => $attendance,
            'summary' => $summary
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'No attendance records found for the selected period'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
}
?>