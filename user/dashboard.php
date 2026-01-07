<?php
session_start();
include("./includes/db.php");

if (empty($_SESSION['user'])) {
    header("Location: ./index.php");
    exit();
} else {
    $email = $_SESSION['user'];

    // Fetch student record
    $std = "SELECT * FROM students WHERE email='$email'";
    $stdres = $db->query($std);
    $stdarr = $stdres->fetch_assoc();

    // Student data from database
    $student_id = $stdarr['student_id'];
    $name = $stdarr['student_name'];
    $father_name = $stdarr['father_name'];
    $gender = $stdarr['gender'];
    $religion = $stdarr['religion'];
    $class = $stdarr['class'];
    $group_name = $stdarr['group_name'];
    $Subjectcombination = $stdarr['subject_combination'];
    $email = $stdarr['email'];
    $pic = $stdarr['photo_path'];
    $status = $stdarr['status'];
    $created_at = $stdarr['created_at'];
    $updated_at = $stdarr['updated_at'];

    // Fetch results
    $results_query = "SELECT test_name, subject, total_marks, obtain_marks 
                      FROM results 
                      WHERE student_id = '$student_id' 
                      ORDER BY test_name, subject";
    $results_result = $db->query($results_query);

    $test_results = [];
    $overall_percentage = 0;
    $total_tests = 0;

    while ($row = $results_result->fetch_assoc()) {
        $test_name = $row['test_name'];
        $percentage = ($row['obtain_marks'] / $row['total_marks']) * 100;

        // Ensure key exists
        if (!isset($test_results[$test_name])) {
            $test_results[$test_name] = [
                'subjects' => [],
                'total_percentage' => 0,
                'subject_count' => 0,
                'total_obtained_marks' => 0,
                'total_max_marks' => 0
            ];
        }

        // Add subject data
        $test_results[$test_name]['subjects'][] = [
            'subject' => $row['subject'],
            'obtain_marks' => $row['obtain_marks'],
            'total_marks' => $row['total_marks'],
            'percentage' => $percentage
        ];

        // Totals for test
        $test_results[$test_name]['total_percentage'] += $percentage;
        $test_results[$test_name]['subject_count']++;
        $test_results[$test_name]['total_obtained_marks'] += $row['obtain_marks'];
        $test_results[$test_name]['total_max_marks'] += $row['total_marks'];
    }

    // Calculate averages
    foreach ($test_results as $test_name => &$test_data) {
        if ($test_data['subject_count'] > 0) {
            $test_data['overall_percentage'] = $test_data['total_percentage'] / $test_data['subject_count'];
            $test_data['total_percentage_calc'] = ($test_data['total_obtained_marks'] / $test_data['total_max_marks']) * 100;
            $overall_percentage += $test_data['overall_percentage'];
            $total_tests++;
        }
    }
    // FIX: Remove reference to prevent last array element overwrite
    unset($test_data);

    // Overall percentage
    if ($total_tests > 0) {
        $overall_percentage = $overall_percentage / $total_tests;
    }

    // Grade function
    function calculateGrade($percentage)
    {
        if ($percentage >= 90) return ['grade' => 'A+', 'status' => 'Outstanding', 'color' => 'grade-a'];
        elseif ($percentage >= 80) return ['grade' => 'A', 'status' => 'Excellent', 'color' => 'grade-a'];
        elseif ($percentage >= 70) return ['grade' => 'B+', 'status' => 'Very Good', 'color' => 'grade-b'];
        elseif ($percentage >= 60) return ['grade' => 'B', 'status' => 'Good', 'color' => 'grade-b'];
        elseif ($percentage >= 50) return ['grade' => 'C', 'status' => 'Satisfactory', 'color' => 'grade-c'];
        else return ['grade' => 'F', 'status' => 'Needs Improvement', 'color' => 'grade-c'];
    }

    $overall_grade = calculateGrade($overall_percentage);

    // Fetch datesheets
    $datesheet_query = "SELECT test, pdf_file FROM datesheets WHERE class = '$class'";
    $datesheet_result = $db->query($datesheet_query);
    $datesheets = [];
    while ($ds = $datesheet_result->fetch_assoc()) {
        $datesheets[] = $ds;
    }

    // Fetch attendance data - Overall (all time)
    $overall_attendance_query = "SELECT 
                                    COUNT(*) as total_days,
                                    SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_days
                                 FROM attendence 
                                 WHERE student_id = '$student_id'";
    
    $overall_attendance_result = $db->query($overall_attendance_query);
    $overall_attendance_data = $overall_attendance_result->fetch_assoc();
    
    $overall_attendance_percentage = 0;
    $overall_present_days = 0;
    $overall_total_days = 0;
    
    if ($overall_attendance_data && $overall_attendance_data['total_days'] > 0) {
        $overall_present_days = $overall_attendance_data['present_days'];
        $overall_total_days = $overall_attendance_data['total_days'];
        $overall_attendance_percentage = ($overall_present_days / $overall_total_days) * 100;
    }

    // Fetch attendance data for each month
    $monthly_attendance_query = "SELECT 
                                    month, year,
                                    COUNT(*) as total_days,
                                    SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_days
                                 FROM attendence 
                                 WHERE student_id = '$student_id'
                                 GROUP BY year, month
                                 ORDER BY year DESC, month DESC";
    
    $monthly_attendance_result = $db->query($monthly_attendance_query);
    $monthly_attendance_data = [];
    
    while ($row = $monthly_attendance_result->fetch_assoc()) {
        $monthly_attendance_data[] = $row;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3a0ca3;
            --success: #4cc9f0;
            --warning: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --hover-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fb;
            color: var(--dark);
            line-height: 1.6;
        }
        
        .dashboard {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .datesheet-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: var(--card-shadow);
            border-left: 4px solid var(--secondary);
            transition: all 0.3s;
        }
        
        .datesheet-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }
        
        .datesheet-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--light-gray);
        }
        
        .datesheet-item:last-child {
            border-bottom: none;
        }
        
        .datesheet-item h4 {
            font-size: 16px;
            color: var(--primary);
            margin: 0;
        }
        
        .datesheet-item a {
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 13px;
            transition: background 0.3s;
        }
        
        .datesheet-item a:hover {
            background: var(--secondary);
        }
        
        /* Header Styles */
        .header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
            font-weight: 700;
        }
        
        .logo i {
            font-size: 18px;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }
        
        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            background-size: cover;
            background-position: center;
        }
        
        .user-details h3 {
            font-size: 16px;
            margin-bottom: 2px;
        }
        
        .user-details p {
            font-size: 13px;
            opacity: 0.8;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 30px;
        }
        
        .welcome-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .welcome-text h1 {
            color: var(--primary);
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .welcome-text p {
            color: var(--gray);
            font-size: 16px;
        }
        
        .date-display {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: var(--card-shadow);
            min-width: 180px;
        }
        
        .date-display .day {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .date-display .date {
            font-size: 16px;
            margin-bottom: 5px;
        }
        
        .date-display .time {
            font-size: 18px;
            font-weight: bold;
            font-family: 'Courier New', monospace;
        }
        
        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s;
            border-left: 5px solid var(--primary);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }
        
        .stat-1 .stat-icon {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
        }
        
        .stat-2 .stat-icon {
            background: linear-gradient(135deg, #4cc9f0, #3a86ff);
        }
        
        .stat-3 .stat-icon {
            background: linear-gradient(135deg, #f72585, #b5179e);
        }
        
        .stat-4 .stat-icon {
            background: linear-gradient(135deg, #4895ef, #4361ee);
        }
        
        .stat-info h3 {
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .stat-info p {
            color: var(--gray);
            font-size: 15px;
        }
        
        /* Attendance Progress */
        .attendance-progress {
            margin-top: 10px;
        }
        
        .progress-bar {
            width: 100%;
            height: 8px;
            background: var(--light-gray);
            border-radius: 10px;
            overflow: hidden;
            margin: 5px 0;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--success), #10b981);
            border-radius: 10px;
            transition: width 0.3s ease;
        }
        
        .progress-text {
            font-size: 12px;
            color: var(--gray);
            display: flex;
            justify-content: space-between;
        }
        
        /* Content Sections */
        .content-sections {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
        }
        
        @media (max-width: 992px) {
            .content-sections {
                grid-template-columns: 1fr;
            }
        }
        
        .content-area {
            background: white;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            padding: 25px;
            margin-bottom: 25px;
        }
        
        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--light-gray);
        }
        
        .content-header h2 {
            color: var(--primary);
            font-size: 22px;
        }
        
        /* Result Cards */
        .result-cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .result-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: var(--card-shadow);
            border-left: 4px solid var(--primary);
            transition: all 0.3s;
            position: relative;
        }
        
        .result-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }
        
        .result-card-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .test-name {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
        }
        
        .result-percentage {
            font-size: 32px;
            font-weight: bold;
            color: var(--primary);
            text-align: center;
            margin: 10px 0;
        }
        
        .result-grade {
            text-align: center;
            margin-bottom: 15px;
        }
        
        .grade-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }
        
        .result-summary {
            text-align: center;
            margin-bottom: 15px;
            padding: 10px;
            background: var(--light);
            border-radius: 8px;
        }
        
        .marks-summary {
            font-size: 14px;
            color: var(--gray);
        }
        
        .marks-summary strong {
            color: var(--primary);
        }
        
        .view-details-btn {
            width: 100%;
            padding: 10px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .view-details-btn:hover {
            background: var(--secondary);
        }
        
        /* Attendance Section */
        .attendance-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: var(--card-shadow);
            border-left: 4px solid #10b981;
            margin-bottom: 20px;
        }
        
        .attendance-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .attendance-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
        }
        
        .attendance-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .stat-box {
            text-align: center;
            padding: 15px;
            background: var(--light);
            border-radius: 8px;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 12px;
            color: var(--gray);
            text-transform: uppercase;
        }
        
        /* Pie Chart Container */
        .pie-chart-container {
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }
        
        .chart-wrapper {
            width: 200px;
            height: 200px;
            position: relative;
        }
        
        /* Profile Section Styles */
        .profile-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: var(--card-shadow);
            margin-bottom: 25px;
        }
        
        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--light-gray);
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background-size: cover;
            background-position: center;
            background-color: var(--light-gray);
            border: 4px solid var(--primary-light);
        }
        
        .profile-info h2 {
            color: var(--primary);
            margin-bottom: 5px;
            font-size: 24px;
        }
        
        .profile-info p {
            color: var(--gray);
            margin-bottom: 3px;
        }
        
        .profile-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .detail-group {
            margin-bottom: 15px;
        }
        
        .detail-label {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 5px;
            font-size: 14px;
        }
        
        .detail-value {
            color: var(--dark);
            padding: 8px 12px;
            background: var(--light);
            border-radius: 6px;
            border-left: 3px solid var(--primary);
        }
        
        /* Quick Links */
        .quick-links {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .link-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: var(--card-shadow);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            border: 1px solid var(--light-gray);
        }
        
        .link-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
            border-color: var(--primary-light);
        }
        
        .link-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 12px;
            color: white;
        }
        
        .link-1 .link-icon {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
        }
        
        .link-2 .link-icon {
            background: linear-gradient(135deg, #4cc9f0, #3a86ff);
        }
        
        .link-3 .link-icon {
            background: linear-gradient(135deg, #f72585, #b5179e);
        }
        
        .link-4 .link-icon {
            background: linear-gradient(135deg, #4895ef, #4361ee);
        }
        
        .link-card h3 {
            font-size: 16px;
            margin-bottom: 5px;
        }
        
        .link-card p {
            color: var(--gray);
            font-size: 13px;
        }
        
        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background: white;
            border-radius: 12px;
            padding: 30px;
            max-width: 900px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: var(--hover-shadow);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--light-gray);
        }
        
        .modal-title {
            color: var(--primary);
            font-size: 24px;
            margin: 0;
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--gray);
            transition: color 0.3s;
        }
        
        .close-modal:hover {
            color: var(--primary);
        }
        
        /* Student Info in Modals */
        .student-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: var(--light);
            border-radius: 8px;
        }
        
        .info-item {
            display: flex;
            flex-direction: column;
        }
        
        .info-label {
            font-weight: 600;
            color: var(--primary);
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .info-value {
            color: var(--dark);
            font-size: 16px;
        }
        
        /* Test Summary */
        .test-summary {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .test-summary h3 {
            margin-bottom: 10px;
            font-size: 20px;
        }
        
        /* Table Styles */
        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        table th {
            background: var(--primary);
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        
        table td {
            padding: 12px;
            border-bottom: 1px solid var(--light-gray);
        }
        
        table tr:hover {
            background: var(--light);
        }
        
        .subject-grade {
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 12px;
        }
        
        /* Attendance Filter */
        .attendance-filter {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            align-items: end;
        }
        
        .filter-group {
            flex: 1;
            min-width: 150px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: var(--primary);
        }
        
        .form-select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--light-gray);
            border-radius: 6px;
            background: white;
            font-size: 14px;
        }
        
        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--secondary);
        }
        
        /* Status Styles */
        .status-present {
            color: #10b981;
            font-weight: 600;
        }
        
        .status-absent {
            color: #ef4444;
            font-weight: 600;
        }
        
        /* Monthly Attendance Cards */
        .monthly-attendance-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .month-card {
            background: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: var(--card-shadow);
            border-left: 4px solid var(--primary);
            transition: all 0.3s;
        }
        
        .month-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--hover-shadow);
        }
        
        .month-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .month-name {
            font-weight: 600;
            color: var(--primary);
        }
        
        .month-percentage {
            font-size: 18px;
            font-weight: bold;
            color: #10b981;
        }
        
        .month-stats {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            color: var(--gray);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }
            
            .main-content {
                padding: 20px;
            }
            
            .welcome-section {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .result-cards-container {
                grid-template-columns: 1fr;
            }
            
            .quick-links {
                grid-template-columns: 1fr;
            }
            
            .content-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
            
            .profile-details {
                grid-template-columns: 1fr;
            }
            
            .attendance-stats {
                grid-template-columns: 1fr;
            }
            
            .attendance-filter {
                flex-direction: column;
            }
            
            .student-info {
                grid-template-columns: 1fr;
            }
            
            .monthly-attendance-cards {
                grid-template-columns: 1fr;
            }
        }
        
        /* Animation for cards */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .stat-card, .content-area, .result-card, .link-card {
            animation: fadeIn 0.5s ease-out;
        }
        
        /* Grade colors */
        .grade-a {
            background-color: rgba(76, 201, 240, 0.2);
            color: #3a86ff;
        }
        
        .grade-b {
            background-color: rgba(255, 193, 7, 0.2);
            color: #ffc107;
        }
        
        .grade-c {
            background-color: rgba(253, 126, 20, 0.2);
            color: #fd7e14;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <!-- Header -->
        <div class="header">
            <div class="header-top">
                <div class="logo">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Student Portal</span>
                </div>
                <div class="user-menu">
                    <div class="user-info" onclick="showProfileModal()">
                        <div class="user-avatar" style="background-image:url(<?php echo "../admin/".$pic; ?>);">
                            <?php if(empty($pic)): ?>
                                <i class="fas fa-user"></i>
                            <?php endif; ?>
                        </div>
                        <div class="user-details">
                            <h3><?php echo $name; ?></h3>
                            <p><?php echo $class; ?> - <?php echo $Subjectcombination; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Welcome Section -->
            <div class="welcome-section">
                <div class="welcome-text">
                    <h1>Welcome back, <?php echo $name; ?>!</h1>
                    <p>Here's your academic overview for this session</p>
                </div>
                <div class="date-display">
                    <div class="day" id="currentDay">Loading...</div>
                    <div class="date" id="currentDate">Loading...</div>
                    <div class="time" id="currentTime">Loading...</div>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="stats-container">
                <div class="stat-card stat-1">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($overall_percentage, 1); ?>%</h3>
                        <p>Overall Percentage</p>
                    </div>
                </div>
                <div class="stat-card stat-2">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($overall_attendance_percentage, 1); ?>%</h3>
                        <p>Overall Attendance</p>
                        <div class="attendance-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?php echo $overall_attendance_percentage; ?>%"></div>
                            </div>
                            <div class="progress-text">
                                <span><?php echo $overall_present_days; ?> Present</span>
                                <span><?php echo $overall_total_days; ?> Total</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="stat-card stat-3">
                    <div class="stat-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count($test_results); ?></h3>
                        <p>Tests Completed</p>
                    </div>
                </div>
                <div class="stat-card stat-4">
                    <div class="stat-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $overall_grade['grade']; ?></h3>
                        <p>Current Grade</p>
                    </div>
                </div>
            </div>
            
            <!-- Content Sections -->
            <div class="content-sections">
                <!-- Left Column -->
                <div class="left-column">
                    <!-- Results Section -->
                    <div class="content-area">
                        <div class="content-header">
                            <h2>Academic Results</h2>
                            <button class="btn" style="background: var(--primary); color: white; padding: 8px 15px; border-radius: 5px; border: none; cursor: pointer;">
                                <i class="fas fa-download"></i> Download Report
                            </button>
                        </div>
                        
                        <div class="result-cards-container">
                            <?php if(empty($test_results)): ?>
                                <div class="result-card" style="text-align: center; padding: 40px;">
                                    <i class="fas fa-clipboard-list" style="font-size: 48px; color: var(--gray); margin-bottom: 15px;"></i>
                                    <h3 style="color: var(--gray); margin-bottom: 10px;">No Results Available</h3>
                                    <p style="color: var(--gray);">Your results will appear here once they are published.</p>
                                </div>
                            <?php else: ?>
                                <?php foreach($test_results as $test_name => $test_data): ?>
                                    <?php 
                                    $test_percentage = $test_data['overall_percentage'];
                                    $test_grade = calculateGrade($test_percentage);
                                    ?>
                                    <div class="result-card" data-test="<?php echo htmlspecialchars($test_name); ?>">
                                        <div class="result-card-header">
                                            <h3 class="test-name"><?php echo htmlspecialchars($test_name); ?></h3>
                                        </div>
                                        <div class="result-percentage">
                                            <?php echo number_format($test_percentage, 1); ?>%
                                        </div>
                                        <div class="result-grade">
                                            <span class="grade-badge <?php echo $test_grade['color']; ?>">
                                                Grade: <?php echo $test_grade['grade']; ?>
                                            </span>
                                        </div>
                                        <div class="result-summary">
                                            <div class="marks-summary">
                                                Total Marks: <strong><?php echo $test_data['total_obtained_marks']; ?>/<?php echo $test_data['total_max_marks']; ?></strong>
                                            </div>
                                            <div class="marks-summary">
                                                Subjects: <strong><?php echo $test_data['subject_count']; ?></strong>
                                            </div>
                                        </div>
                                        <button class="view-details-btn" onclick="showResultDetails('<?php echo htmlspecialchars($test_name); ?>')">
                                            <i class="fas fa-eye"></i> View Details
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Attendance Section -->
                    <div class="content-area">
                        <div class="content-header">
                            <h2>Attendance Overview</h2>
                            <button class="btn" style="background: var(--primary); color: white; padding: 8px 15px; border-radius: 5px; border: none; cursor: pointer;" onclick="showAttendanceModal()">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                        </div>
                        
                        <div class="attendance-card">
                            <div class="attendance-header">
                                <h3 class="attendance-title">Overall Attendance</h3>
                                <div class="attendance-percentage" style="font-size: 24px; font-weight: bold; color: #10b981;">
                                    <?php echo number_format($overall_attendance_percentage, 1); ?>%
                                </div>
                            </div>
                            
                            <div class="pie-chart-container">
                                <div class="chart-wrapper">
                                    <canvas id="attendancePieChart"></canvas>
                                </div>
                            </div>
                            
                            <div class="attendance-stats">
                                <div class="stat-box">
                                    <div class="stat-value"><?php echo $overall_present_days; ?></div>
                                    <div class="stat-label">Present Days</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-value"><?php echo $overall_total_days - $overall_present_days; ?></div>
                                    <div class="stat-label">Absent Days</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-value"><?php echo $overall_total_days; ?></div>
                                    <div class="stat-label">Total Days</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-value"><?php echo count($monthly_attendance_data); ?></div>
                                    <div class="stat-label">Months Recorded</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="right-column">
                    <!-- Date Sheets -->
                    <div class="content-area">
                        <div class="content-header">
                            <h2>Date Sheets</h2>
                        </div>
                        <?php if(empty($datesheets)): ?>
                            <div class="datesheet-card" style="text-align:center;">
                                <i class="fas fa-calendar-times" style="font-size:48px;color:var(--gray);margin-bottom:10px;"></i>
                                <h4 style="color:var(--gray);">No Date Sheets Available</h4>
                                <p style="color:var(--gray);">Your class has no date sheets yet.</p>
                            </div>
                        <?php else: ?>
                            <div class="datesheet-card">
                                <?php foreach($datesheets as $ds): ?>
                                    <div class="datesheet-item">
                                        <h4><?php echo htmlspecialchars($ds['test']); ?></h4>
                                        <a href="<?php echo '../admin/uploads/datesheets/' . htmlspecialchars($ds['pdf_file']); ?>" target="_blank">
                                            <i class="fas fa-file-pdf"></i> View PDF
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Quick Links -->
                 <!-- In the Quick Links section of your student dashboard -->
<div class="quick-links">
    <div class="link-card link-1" onclick="showProfileModal()">
        <div class="link-icon">
            <i class="fas fa-user"></i>
        </div>
        <h3>My Profile</h3>
        <p>View your personal information</p>
    </div>
    <div class="link-card link-2" onclick="loadStudyMaterials()">
        <div class="link-icon">
            <i class="fas fa-book"></i>
        </div>
        <h3>Study Material</h3>
        <p>Access course materials</p>
    </div>
</div>

    <!-- Result Details Modal -->
    <div class="modal-overlay" id="resultModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="modalTestName">Result Details</h2>
                <button class="close-modal" onclick="closeResultModal()">&times;</button>
            </div>
            
            <div class="student-info">
                <div class="info-item">
                    <span class="info-label">Student ID</span>
                    <span class="info-value"><?php echo $student_id; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Student Name</span>
                    <span class="info-value"><?php echo $name; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Father's Name</span>
                    <span class="info-value"><?php echo $father_name; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Class</span>
                    <span class="info-value"><?php echo $class; ?></span>
                </div>
            </div>
            
            <div class="test-summary" id="testSummary">
                <!-- Test summary will be populated by JavaScript -->
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Obtained Marks</th>
                            <th>Total Marks</th>
                            <th>Percentage</th>
                            <th>Grade</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="modalTableBody">
                        <!-- Results will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Profile Modal -->
    <div class="modal-overlay" id="profileModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Student Profile</h2>
                <button class="close-modal" onclick="closeProfileModal()">&times;</button>
            </div>
            
            <div class="profile-section">
                <div class="profile-header">
                    <div class="profile-avatar" style="background-image:url(<?php echo "../admin/".$pic; ?>);">
                        <?php if(empty($pic)): ?>
                            <i class="fas fa-user" style="font-size: 48px; color: var(--gray); line-height: 120px; text-align: center;"></i>
                        <?php endif; ?>
                    </div>
                    <div class="profile-info">
                        <h2><?php echo $name; ?></h2>
                        <p><strong>Student ID:</strong> <?php echo $student_id; ?></p>
                        <p><strong>Class:</strong> <?php echo $class; ?></p>
                        <p><strong>Group:</strong> <?php echo $group_name; ?></p>
                        <p><strong>Status:</strong> <span style="color: <?php echo $status == 'active' ? 'green' : 'red'; ?>"><?php echo ucfirst($status); ?></span></p>
                    </div>
                </div>
                
                <div class="profile-details">
                    <div class="detail-group">
                        <div class="detail-label">Personal Information</div>
                        <div class="detail-value">
                            <strong>Father's Name:</strong> <?php echo $father_name; ?><br>
                            <strong>Gender:</strong> <?php echo $gender; ?><br>
                            <strong>Religion:</strong> <?php echo $religion; ?>
                        </div>
                    </div>
                    
                    <div class="detail-group">
                        <div class="detail-label">Academic Information</div>
                        <div class="detail-value">
                            <strong>Subject Combination:</strong> <?php echo $Subjectcombination; ?><br>
                            <strong>Group:</strong> <?php echo $group_name; ?><br>
                            <strong>Class:</strong> <?php echo $class; ?>
                        </div>
                    </div>
                    
                    <div class="detail-group">
                        <div class="detail-label">Contact Information</div>
                        <div class="detail-value">
                            <strong>Email:</strong> <?php echo $email; ?><br>
                            <strong>Student ID:</strong> <?php echo $student_id; ?>
                        </div>
                    </div>
                    
                    <div class="detail-group">
                        <div class="detail-label">Account Information</div>
                        <div class="detail-value">
                            <strong>Status:</strong> <span style="color: <?php echo $status == 'active' ? 'green' : 'red'; ?>"><?php echo ucfirst($status); ?></span><br>
                            <strong>Account Created:</strong> <?php echo date('F j, Y', strtotime($created_at)); ?><br>
                            <strong>Last Updated:</strong> <?php echo date('F j, Y', strtotime($updated_at)); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Details Modal -->
    <div class="modal-overlay" id="attendanceModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Attendance Details</h2>
                <button class="close-modal" onclick="closeAttendanceModal()">&times;</button>
            </div>
            
            <div class="student-info">
                <div class="info-item">
                    <span class="info-label">Student ID</span>
                    <span class="info-value"><?php echo $student_id; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Student Name</span>
                    <span class="info-value"><?php echo $name; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Class</span>
                    <span class="info-value"><?php echo $class; ?></span>
                </div>
            </div>

            <!-- Monthly Attendance Cards -->
            <div class="monthly-attendance-cards" id="monthlyAttendanceCards">
                <!-- Monthly cards will be populated by JavaScript -->
            </div>

            <!-- Attendance Filter -->
            <div class="attendance-filter">
                <div class="filter-group">
                    <label class="form-label">Select Month</label>
                    <select class="form-select" id="attendanceMonth">
                        <option value="">-- All Months --</option>
                        <option value="1">January</option>
                        <option value="2">February</option>
                        <option value="3">March</option>
                        <option value="4">April</option>
                        <option value="5">May</option>
                        <option value="6">June</option>
                        <option value="7">July</option>
                        <option value="8">August</option>
                        <option value="9">September</option>
                        <option value="10">October</option>
                        <option value="11">November</option>
                        <option value="12">December</option>
                        
                        <!--?php
                        $months = [
                            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                        ];
                        foreach($months as $num => $name): ?>
                            <option value="<?php echo $num; ?>">
                                <?php echo $name; ?>
                            </option-->
                        
                    </select>
                </div>
                <div class="filter-group">
                    <label class="form-label">Select Year</label>
                    <select class="form-select" id="attendanceYear">
                        <option value="">-- All Years --</option>
                        <?php
                        $currentYear = date('Y');
                        for($i = $currentYear - 1; $i <= $currentYear; $i++): ?>
                            <option value="<?php echo $i; ?>">
                                <?php echo $i; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="filter-group">
                    <button class="btn btn-primary" onclick="loadAttendanceDetails()">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
            </div>

            <!-- Attendance Summary -->
            <div id="attendanceSummary" style="margin-bottom: 20px;">
                <!-- Summary will be loaded here -->
            </div>
            
            <div class="table-container">
                <table class="attendance-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Day</th>
                            <th>Month</th>
                            <th>Year</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="attendanceTableBody">
                        <!-- Attendance data will be populated here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        // Dynamic Date and Time Function
        function updateDateTime() {
            const now = new Date();
            
            // Format day
            const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            const dayName = days[now.getDay()];
            
            // Format date
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            const dateString = now.toLocaleDateString('en-US', options);
            
            // Format time
            let hours = now.getHours();
            let minutes = now.getMinutes();
            let seconds = now.getSeconds();
            const ampm = hours >= 12 ? 'PM' : 'AM';
            
            hours = hours % 12;
            hours = hours ? hours : 12;
            minutes = minutes < 10 ? '0' + minutes : minutes;
            seconds = seconds < 10 ? '0' + seconds : seconds;
            
            const timeString = `${hours}:${minutes}:${seconds} ${ampm}`;
            
            // Update the DOM
            document.getElementById('currentDay').textContent = dayName;
            document.getElementById('currentDate').textContent = dateString;
            document.getElementById('currentTime').textContent = timeString;
        }
        
        // Update date and time immediately and then every second
        updateDateTime();
        setInterval(updateDateTime, 1000);

        
        
        // JSON data from PHP
        const resultData = <?php echo json_encode($test_results, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?>;
        const monthlyAttendanceData = <?php echo json_encode($monthly_attendance_data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?>;

        // Initialize Pie Chart
        function initAttendancePieChart() {
            const ctx = document.getElementById('attendancePieChart').getContext('2d');
            const presentDays = <?php echo $overall_present_days; ?>;
            const absentDays = <?php echo $overall_total_days - $overall_present_days; ?>;
            
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Present', 'Absent'],
                    datasets: [{
                        data: [presentDays, absentDays],
                        backgroundColor: [
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(239, 68, 68, 0.8)'
                        ],
                        borderColor: [
                            'rgba(16, 185, 129, 1)',
                            'rgba(239, 68, 68, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 12
                                },
                                padding: 15
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: ${value} days (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }

        function showResultDetails(testName) {
            const testData = resultData[testName];
            if (!testData) return alert('No data found for ' + testName);

            document.getElementById('modalTestName').textContent = testName + ' - Result Details';
            const totalPercentage = (testData.total_obtained_marks / testData.total_max_marks) * 100;
            const gradeInfo = calculateGrade(totalPercentage);

            document.getElementById('testSummary').innerHTML = `
                <h3>${testName} Summary</h3>
                <div>${testData.total_obtained_marks}/${testData.total_max_marks} Marks</div>
                <div>${totalPercentage.toFixed(1)}% - ${gradeInfo.grade} (${gradeInfo.status})</div>
            `;

            const body = document.getElementById('modalTableBody');
            body.innerHTML = '';
            testData.subjects.forEach(s => {
                const g = calculateGrade(s.percentage);
                body.innerHTML += `
                    <tr>
                        <td>${s.subject}</td>
                        <td>${s.obtain_marks}</td>
                        <td>${s.total_marks}</td>
                        <td>${s.percentage.toFixed(1)}%</td>
                        <td><span class="subject-grade ${g.color}">${g.grade}</span></td>
                        <td>${g.status}</td>
                    </tr>`;
            });
            document.getElementById('resultModal').style.display = 'flex';
        }

        function closeResultModal() {
            document.getElementById('resultModal').style.display = 'none';
        }

        function showProfileModal() {
            document.getElementById('profileModal').style.display = 'flex';
        }

        function closeProfileModal() {
            document.getElementById('profileModal').style.display = 'none';
        }

        function showAttendanceModal() {
            document.getElementById('attendanceModal').style.display = 'flex';
            populateMonthlyAttendanceCards();
            loadAttendanceDetails(); // Load initial data
        }

        function closeAttendanceModal() {
            document.getElementById('attendanceModal').style.display = 'none';
        }

        function calculateGrade(percentage) {
            if (percentage >= 90) return {grade: 'A+', status: 'Outstanding', color: 'grade-a'};
            if (percentage >= 80) return {grade: 'A', status: 'Excellent', color: 'grade-a'};
            if (percentage >= 70) return {grade: 'B+', status: 'Very Good', color: 'grade-b'};
            if (percentage >= 60) return {grade: 'B', status: 'Good', color: 'grade-b'};
            if (percentage >= 50) return {grade: 'C', status: 'Satisfactory', color: 'grade-c'};
            return {grade: 'F', status: 'Needs Improvement', color: 'grade-c'};
        }

        // Populate monthly attendance cards
        function populateMonthlyAttendanceCards() {
            const container = document.getElementById('monthlyAttendanceCards');
            container.innerHTML = '';
            
            if (monthlyAttendanceData.length === 0) {
                container.innerHTML = `
                    <div style="grid-column: 1 / -1; text-align: center; padding: 20px; color: var(--gray);">
                        <i class="fas fa-calendar-times" style="font-size: 48px; margin-bottom: 10px;"></i>
                        <p>No attendance records available.</p>
                    </div>
                `;
                return;
            }
            
            monthlyAttendanceData.forEach(monthData => {
                const percentage = monthData.total_days > 0 ? 
                    (monthData.present_days / monthData.total_days * 100) : 0;
                const monthName = getMonthName(monthData.month);
                
                container.innerHTML += `
                    <div class="month-card">
                        <div class="month-header">
                            <span class="month-name">${monthName} ${monthData.year}</span>
                            <span class="month-percentage">${percentage.toFixed(1)}%</span>
                        </div>
                        <div class="month-stats">
                            <span>${monthData.present_days} Present</span>
                            <span>${monthData.total_days} Total</span>
                        </div>
                    </div>
                `;
            });
        }

        

        // Load attendance details based on filter
        function loadAttendanceDetails() {
            const month = document.getElementById('attendanceMonth').value;
            const year = document.getElementById('attendanceYear').value;
            
            // Show loading
            document.getElementById('attendanceTableBody').innerHTML = `
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px;">
                        <i class="fas fa-spinner fa-spin"></i> Loading attendance data...
                    </td>
                </tr>
            `;
            
            // AJAX request to fetch attendance data
            $.ajax({
                url: './php/get_student_attendance.php',
                type: 'POST',
                data: {
                    student_id: '<?php echo $student_id; ?>',
                    month: month,
                    year: year
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        displayAttendanceData(response.attendance, response.summary);
                    } else {
                        document.getElementById('attendanceTableBody').innerHTML = `
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 20px; color: #ef4444;">
                                    ${response.message}
                                </td>
                            </tr>
                        `;
                        document.getElementById('attendanceSummary').innerHTML = '';
                    }
                },
                error: function(xhr, status, error) {
                    document.getElementById('attendanceTableBody').innerHTML = `
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 20px; color: #ef4444;">
                                Error loading attendance data: ${error}
                            </td>
                        </tr>
                    `;
                    document.getElementById('attendanceSummary').innerHTML = '';
                }
            });
        }

        // Display attendance data in table
        function displayAttendanceData(attendanceData, summary) {
            const tableBody = document.getElementById('attendanceTableBody');
            tableBody.innerHTML = '';
            
            if (attendanceData.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px;">
                            No attendance records found for the selected period.
                        </td>
                    </tr>
                `;
            } else {
                attendanceData.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${record.day}</td>
                        <td>${getDayName(record.day, record.month, record.year)}</td>
                        <td>${getMonthName(record.month)}</td>
                        <td>${record.year}</td>
                        <td class="${record.status === 'Present' ? 'status-present' : 'status-absent'}">
                            ${record.status}
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
            }
            
            // Display summary
            if (summary) {
                const percentage = summary.total_days > 0 ? (summary.present_days / summary.total_days * 100) : 0;
                document.getElementById('attendanceSummary').innerHTML = `
                    <div class="attendance-card">
                        <div class="attendance-header">
                            <h3 class="attendance-title">Filtered Attendance Summary</h3>
                            <div class="attendance-percentage" style="font-size: 24px; font-weight: bold; color: #10b981;">
                                ${percentage.toFixed(1)}%
                            </div>
                        </div>
                        <div class="attendance-stats">
                            <div class="stat-box">
                                <div class="stat-value">${summary.present_days}</div>
                                <div class="stat-label">Present Days</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-value">${summary.total_days - summary.present_days}</div>
                                <div class="stat-label">Absent Days</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-value">${summary.total_days}</div>
                                <div class="stat-label">Total Days</div>
                            </div>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: ${percentage}%"></div>
                        </div>
                        <div class="progress-text">
                            <span>${summary.present_days} Present</span>
                            <span>${summary.total_days} Total Days</span>
                        </div>
                    </div>
                `;
            }
        }

        // Helper function to get day name
        function getDayName(day, month, year) {
            const date = new Date(year, month - 1, day);
            const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            return days[date.getDay()];
        }

        // Helper function to get month name
        function getMonthName(month) {
            const months = [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ];
            return months[month - 1] || 'Unknown';
        }

        // Add hover effects to cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.stat-card, .result-card, .link-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Initialize pie chart
            initAttendancePieChart();
        });

        // Close modals when clicking outside
        window.onclick = function(event) {
            const resultModal = document.getElementById('resultModal');
            const profileModal = document.getElementById('profileModal');
            const attendanceModal = document.getElementById('attendanceModal');
            
            if (event.target === resultModal) {
                closeResultModal();
            }
            if (event.target === profileModal) {
                closeProfileModal();
            }
            if (event.target === attendanceModal) {
                closeAttendanceModal();
            }

        }
        function loadStudyMaterials() {
    // If using SPA
    if (typeof loadContent === 'function') {
        loadContent('study-materials.php', 'Study Materials');
    } else {
        // If separate pages
        window.location.href = 'study-materials.php';
    }
}
    </script>
</body>
</html>
<?php } ?>