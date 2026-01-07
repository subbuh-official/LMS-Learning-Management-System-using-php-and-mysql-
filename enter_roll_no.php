<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tms');
define('DB_PORT', 3306);

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// Handle AJAX requests and result card page
if (isset($_GET['action'])) {
    header('Content-Type: application/json');
    
    switch ($_GET['action']) {
        case 'get_tests':
            echo getUniqueTests($conn);
            break;
        case 'get_student_result':
            if (isset($_GET['test_name']) && isset($_GET['roll_no'])) {
                echo getStudentResult($conn, $_GET['test_name'], $_GET['roll_no']);
            } else {
                echo json_encode(['error' => 'Test name and roll number are required']);
            }
            break;
        default:
            echo json_encode(['error' => 'Invalid action']);
    }
    exit;
}

// Handle result card page
if (isset($_GET['result_card']) && $_GET['result_card'] == '1') {
    displayResultCard($conn);
    exit;
}

// Function to get unique test names
function getUniqueTests($conn) {
    try {
        $sql = "SELECT DISTINCT test_name FROM results ORDER BY test_name";
        $result = $conn->query($sql);
        
        if (!$result) {
            throw new Exception("Query failed: " . $conn->error);
        }
        
        $tests = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $tests[] = $row['test_name'];
            }
        }
        
        return json_encode(['success' => true, 'tests' => $tests]);
    } catch (Exception $e) {
        return json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}

// Function to get specific student result by test name and roll number
function getStudentResult($conn, $testName, $rollNo) {
    try {
        // Escape parameters to prevent SQL injection
        $testName = $conn->real_escape_string($testName);
        $rollNo = $conn->real_escape_string($rollNo);
        
        $sql = "SELECT 
                    student_id, 
                    student_name, 
                    father_name, 
                    test_name,
                    subject,
                    total_marks,
                    obtain_marks
                FROM results 
                WHERE test_name = '$testName' AND student_id = '$rollNo'
                ORDER BY subject";
        
        $result = $conn->query($sql);
        
        if (!$result) {
            throw new Exception("Database query failed: " . $conn->error);
        }
        
        $student = null;
        
        if ($result->num_rows > 0) {
            $firstRow = $result->fetch_assoc();
            $student = [
                'student_id' => $firstRow['student_id'],
                'student_name' => $firstRow['student_name'],
                'father_name' => $firstRow['father_name'],
                'test_name' => $firstRow['test_name'],
                'subjects' => []
            ];
            
            // Reset pointer and process all rows
            $result->data_seek(0);
            
            while ($row = $result->fetch_assoc()) {
                $student['subjects'][] = [
                    'subject' => $row['subject'],
                    'total_marks' => $row['total_marks'],
                    'obtain_marks' => $row['obtain_marks']
                ];
            }
        }
        
        return json_encode(['success' => true, 'student' => $student]);
    } catch (Exception $e) {
        return json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}

// Function to display result card in new tab
function displayResultCard($conn) {
    if (!isset($_GET['test_name']) || !isset($_GET['roll_no'])) {
        die("Test name and roll number are required");
    }
    
    $testName = $_GET['test_name'];
    $rollNo = $_GET['roll_no'];
    
    // Get student data
    $studentData = json_decode(getStudentResult($conn, $testName, $rollNo), true);
    
    if (!$studentData['success'] || !$studentData['student']) {
        die("Student not found or error fetching data");
    }
    
    $student = $studentData['student'];
    
    // Calculate results
    $totalMarks = 0;
    $obtainedMarks = 0;
    $isOverallFail = false;
    
    $subjectsWithStatus = array_map(function($subject) use (&$totalMarks, &$obtainedMarks, &$isOverallFail) {
        $subjectPercentage = (($subject['obtain_marks'] / $subject['total_marks']) * 100);
        $isSubjectPass = $subjectPercentage >= 33;
        
        if (!$isSubjectPass) {
            $isOverallFail = true;
        }
        
        $totalMarks += $subject['total_marks'];
        $obtainedMarks += $subject['obtain_marks'];
        
        return [
            'subject' => $subject['subject'],
            'total_marks' => $subject['total_marks'],
            'obtain_marks' => $subject['obtain_marks'],
            'percentage' => number_format($subjectPercentage, 2),
            'isPass' => $isSubjectPass
        ];
    }, $student['subjects']);
    
    $overallPercentage = $totalMarks > 0 ? number_format(($obtainedMarks / $totalMarks) * 100, 2) : 0;
    
    // Determine grade
    $grade = '';
    if ($overallPercentage >= 90) $grade = 'A+';
    else if ($overallPercentage >= 80) $grade = 'A';
    else if ($overallPercentage >= 70) $grade = 'B';
    else if ($overallPercentage >= 60) $grade = 'C';
    else if ($overallPercentage >= 33) $grade = 'D';
    else $grade = 'F';
    
    if ($isOverallFail) {
        $grade = 'F';
    }
    
    // Display the result card
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Result Card - <?php echo $student['student_name']; ?></title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }
            
            body {
                background: #f8f9fa;
                color: #333;
                line-height: 1.6;
                padding: 0;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .result-card-container {
                width: 100%;
                max-width: 800px;
                margin: 20px;
            }
            
            .result-card {
                background: white;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                padding: 30px;
                border: 2px solid #e9ecef;
            }
            
            .card-header {
                text-align: center;
                margin-bottom: 25px;
                padding-bottom: 20px;
                border-bottom: 3px solid #1a2a6c;
            }
            
            .institute-name {
                font-size: clamp(1.5rem, 4vw, 2.2rem);
                font-weight: bold;
                color: #1a2a6c;
                margin-bottom: 8px;
            }
            
            .test-name {
                font-size: clamp(1.1rem, 3vw, 1.5rem);
                color: #b21f1f;
                margin-bottom: 8px;
            }
            
            .card-title {
                font-size: clamp(1rem, 2.5vw, 1.3rem);
                color: #555;
                font-weight: 600;
            }
            
            .student-info {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 15px;
                margin-bottom: 25px;
            }
            
            .info-item {
                padding: 12px 15px;
                background: #f8f9fa;
                border-radius: 8px;
                border-left: 4px solid #667eea;
            }
            
            .info-label {
                font-weight: 600;
                color: #555;
                display: inline-block;
                width: 120px;
                font-size: clamp(0.9rem, 2vw, 1rem);
            }
            
            .info-value {
                color: #333;
                font-weight: 500;
                font-size: clamp(0.9rem, 2vw, 1rem);
            }
            
            .marks-table-container {
                overflow-x: auto;
                margin-bottom: 25px;
            }
            
            .marks-table {
                width: 100%;
                border-collapse: collapse;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
                font-size: clamp(0.8rem, 2vw, 0.95rem);
            }
            
            .marks-table th {
                background: linear-gradient(135deg, #1a2a6c, #667eea);
                color: white;
                padding: 15px 12px;
                text-align: left;
                font-weight: 600;
                white-space: nowrap;
            }
            
            .marks-table td {
                padding: 12px 10px;
                border-bottom: 1px solid #e9ecef;
            }
            
            .marks-table tr:nth-child(even) {
                background: #f8f9fa;
            }
            
            .pass-status {
                color: #28a745;
                font-weight: 600;
            }
            
            .fail-status {
                color: #dc3545;
                font-weight: 600;
            }
            
            .total-row {
                font-weight: bold;
                background: #e3f2fd !important;
                font-size: clamp(0.9rem, 2vw, 1rem);
            }
            
            .percentage-row {
                background: #e8f5e8 !important;
                color: #2e7d32;
                font-weight: 600;
                font-size: clamp(0.9rem, 2vw, 1rem);
            }
            
            .fail-overall {
                background: #f8d7da !important;
                color: #721c24;
            }
            
            .result-summary {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 15px;
                margin-bottom: 25px;
            }
            
            .summary-card {
                padding: 20px;
                border-radius: 10px;
                text-align: center;
                background: linear-gradient(135deg, #667eea, #764ba2);
                color: white;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            }
            
            .summary-card.fail {
                background: linear-gradient(135deg, #dc3545, #c82333);
            }
            
            .summary-value {
                font-size: clamp(1.5rem, 4vw, 2rem);
                font-weight: bold;
                margin-bottom: 5px;
            }
            
            .summary-label {
                font-size: clamp(0.9rem, 2vw, 1rem);
                opacity: 0.9;
            }
            
            .signature-area {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                gap: 20px;
                margin-top: 30px;
                padding-top: 20px;
                border-top: 2px dashed #dee2e6;
            }
            
            .signature-box {
                text-align: center;
            }
            
            .signature-line {
                border-top: 2px solid #333;
                margin-top: 60px;
                padding-top: 8px;
                font-weight: 600;
                font-size: clamp(0.8rem, 2vw, 0.9rem);
            }
            
            .print-btn {
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 12px 24px;
                background: linear-gradient(135deg, #28a745, #20c997);
                color: white;
                border: none;
                border-radius: 8px;
                font-size: 1rem;
                cursor: pointer;
                font-weight: 600;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
                z-index: 1000;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            
            .print-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
            }
            
            .watermark {
                position: fixed;
                bottom: 15px;
                right: 15px;
                opacity: 0.3;
                font-size: 0.8rem;
                color: #666;
                z-index: -1;
            }
            
            /* Mobile specific styles */
            @media (max-width: 768px) {
                .result-card {
                    padding: 20px 15px;
                    margin: 10px;
                    border-radius: 10px;
                }
                
                .student-info {
                    grid-template-columns: 1fr;
                    gap: 10px;
                }
                
                .info-item {
                    padding: 10px 12px;
                }
                
                .info-label {
                    width: 100px;
                }
                
                .marks-table {
                    font-size: 0.8rem;
                }
                
                .marks-table th,
                .marks-table td {
                    padding: 10px 8px;
                }
                
                .result-summary {
                    grid-template-columns: 1fr;
                    gap: 10px;
                }
                
                .summary-card {
                    padding: 15px;
                }
                
                .print-btn {
                    position: relative;
                    top: auto;
                    right: auto;
                    width: 100%;
                    margin-top: 20px;
                }
                
                .signature-area {
                    grid-template-columns: 1fr;
                    gap: 15px;
                }
            }
            
            @media (max-width: 480px) {
                .marks-table {
                    font-size: 0.75rem;
                }
                
                .marks-table th,
                .marks-table td {
                    padding: 8px 6px;
                }
                
                .info-label {
                    width: 80px;
                    font-size: 0.8rem;
                }
                
                .info-value {
                    font-size: 0.8rem;
                }
            }
            
            /* Print styles */
            @media print {
                body {
                    background: white !important;
                    padding: 0 !important;
                    margin: 0 !important;
                }
                
                .result-card-container {
                    max-width: 100% !important;
                    margin: 0 !important;
                    box-shadow: none !important;
                }
                
                .result-card {
                    box-shadow: none !important;
                    border: 2px solid #000 !important;
                    padding: 20px !important;
                    margin: 0 !important;
                }
                
                .print-btn, .watermark {
                    display: none !important;
                }
                
                @page {
                    margin: 1cm;
                    size: A4;
                }
            }
        </style>
    </head>
    <body>
       
        
        <div class="result-card-container">
            <div class="result-card">
                <div class="card-header">
                    <div class="institute-name">UNIQUE ACADEMY OF SCIENCE AND ARTS</div>
                    <div class="test-name"><?php echo htmlspecialchars($student['test_name']); ?></div>
                    <div class="card-title">STUDENT RESULT CARD</div>
                </div>
                
                <div class="student-info">
                    <div class="info-item">
                        <span class="info-label">Student ID:</span>
                        <span class="info-value"><?php echo htmlspecialchars($student['student_id']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Student Name:</span>
                        <span class="info-value"><?php echo htmlspecialchars($student['student_name']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Father's Name:</span>
                        <span class="info-value"><?php echo htmlspecialchars($student['father_name']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Test Name:</span>
                        <span class="info-value"><?php echo htmlspecialchars($student['test_name']); ?></span>
                    </div>
                </div>
                
                <div class="marks-table-container">
                    <table class="marks-table">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Total Marks</th>
                                <th>Obtained Marks</th>
                                <th>Percentage</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($subjectsWithStatus as $subject): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($subject['subject']); ?></td>
                                <td><?php echo $subject['total_marks']; ?></td>
                                <td><?php echo $subject['obtain_marks']; ?></td>
                                <td><?php echo $subject['percentage']; ?>%</td>
                                <td class="<?php echo $subject['isPass'] ? 'pass-status' : 'fail-status'; ?>">
                                    <?php echo $subject['isPass'] ? 'PASS ✓' : 'FAIL ✗'; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <tr class="total-row">
                                <td><strong>Total</strong></td>
                                <td><strong><?php echo $totalMarks; ?></strong></td>
                                <td><strong><?php echo $obtainedMarks; ?></strong></td>
                                <td colspan="2"></td>
                            </tr>
                            <tr class="percentage-row <?php echo $isOverallFail ? 'fail-overall' : ''; ?>">
                                <td colspan="5">
                                    <strong>Overall Result: <?php echo $overallPercentage; ?>% | Grade: <?php echo $grade; ?> | Status: <?php echo $isOverallFail ? 'FAIL ✗' : 'PASS ✓'; ?></strong>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="result-summary">
                    <div class="summary-card <?php echo $isOverallFail ? 'fail' : ''; ?>">
                        <div class="summary-value"><?php echo $overallPercentage; ?>%</div>
                        <div class="summary-label">Overall Percentage</div>
                    </div>
                    <div class="summary-card <?php echo $isOverallFail ? 'fail' : ''; ?>">
                        <div class="summary-value"><?php echo $grade; ?></div>
                        <div class="summary-label">Grade</div>
                    </div>
                    <div class="summary-card <?php echo $isOverallFail ? 'fail' : ''; ?>">
                        <div class="summary-value"><?php echo $isOverallFail ? 'FAIL' : 'PASS'; ?></div>
                        <div class="summary-label">Final Status</div>
                    </div>
                </div>
                
                
        
        <div class="watermark">
            UNIQUE ACADEMY OF SCIENCE AND ARTS
        </div>
        
        <script>
            // Auto print option (optional)
            // window.onload = function() {
            //     setTimeout(() => {
            //         window.print();
            //     }, 1000);
            // };
        </script>
    </body>
    </html>
    <?php
    exit;
}

// Check if we need to show database connection info
if (isset($_GET['debug'])) {
    echo "<pre>";
    echo "Database Connection Status:\n";
    echo "Host: " . DB_HOST . "\n";
    echo "User: " . DB_USER . "\n";
    echo "Database: " . DB_NAME . "\n";
    echo "Port: " . DB_PORT . "\n";
    echo "Connection: " . ($conn->connect_error ? "FAILED - " . $conn->connect_error : "SUCCESS") . "\n";
    
    // Test table existence
    $tables = $conn->query("SHOW TABLES LIKE 'results'");
    echo "Results table exists: " . ($tables->num_rows > 0 ? "YES" : "NO") . "\n";
    
    // Show sample data
    $sample = $conn->query("SELECT * FROM results LIMIT 3");
    echo "Sample data:\n";
    if ($sample && $sample->num_rows > 0) {
        while ($row = $sample->fetch_assoc()) {
            print_r($row);
        }
    } else {
        echo "No data found in results table\n";
    }
    echo "</pre>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIQUE ACADEMY - Student Result Search</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            line-height: 1.6;
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
        }
        
        header {
            text-align: center;
            margin-bottom: 30px;
            padding: 30px 20px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
        }
        
        .logo {
            font-size: clamp(1.8rem, 5vw, 2.5rem);
            font-weight: 800;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #1a2a6c, #b21f1f, #fdbb2d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .subtitle {
            font-size: clamp(1rem, 3vw, 1.2rem);
            color: #555;
            font-weight: 500;
        }
        
        .search-form {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px 25px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
            font-size: 1.1rem;
        }
        
        select, button, input {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid #e1e5ee;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        select, input {
            background: white;
        }
        
        select:focus, input:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        button {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .loading {
            text-align: center;
            padding: 30px;
            font-size: 1.2rem;
            color: #555;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
        }
        
        .error {
            text-align: center;
            padding: 20px;
            background: #f8d7da;
            color: #721c24;
            border-radius: 10px;
            margin: 20px 0;
        }
        
        .watermark {
            text-align: center;
            margin-top: 20px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }
        
        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .search-form {
                padding: 20px 15px;
            }
            
            select, button, input {
                padding: 12px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">UNIQUE ACADEMY OF SCIENCE AND ARTS</div>
            <div class="subtitle">Student Result Search Portal</div>
        </header>
        
        <div class="search-form">
            <div class="form-group">
                <label for="testSelect"><i class="fas fa-file-alt"></i> Select Test</label>
                <select id="testSelect">
                    <option value="">-- Select a Test --</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="rollNumberInput"><i class="fas fa-id-card"></i> Enter Roll Number</label>
                <input type="text" id="rollNumberInput" placeholder="Enter student roll number">
            </div>
            
            <button id="searchStudent">
                <i class="fas fa-search"></i> Get Result Card
            </button>
        </div>
        
        <div id="resultContainer"></div>
        
        <div class="watermark">
            Developed for UNIQUE ACADEMY OF SCIENCE AND ARTS
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fetch unique test names from the database
            fetchTestNames();
            
            // Add event listener to search button
            document.getElementById('searchStudent').addEventListener('click', searchStudentResult);
            
            // Add event listener for Enter key
            document.getElementById('rollNumberInput').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchStudentResult();
                }
            });
        });
        
        function fetchTestNames() {
            const testSelect = document.getElementById('testSelect');
            
            testSelect.innerHTML = '<option value="">Loading tests...</option>';
            
            fetch('?action=get_tests')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.tests.length > 0) {
                        testSelect.innerHTML = '<option value="">-- Select a Test --</option>';
                        data.tests.forEach(testName => {
                            const option = document.createElement('option');
                            option.value = testName;
                            option.textContent = testName;
                            testSelect.appendChild(option);
                        });
                    } else {
                        testSelect.innerHTML = '<option value="">No tests found</option>';
                        if (data.error) {
                            showError('Error loading tests: ' + data.error);
                        }
                    }
                })
                .catch(error => {
                    console.error('Error fetching tests:', error);
                    testSelect.innerHTML = '<option value="">Error loading tests</option>';
                    showError('Network error loading tests.');
                });
        }
        
        function searchStudentResult() {
            const testSelect = document.getElementById('testSelect');
            const rollNumberInput = document.getElementById('rollNumberInput');
            
            const selectedTest = testSelect.value;
            const rollNumber = rollNumberInput.value.trim();
            
            if (!selectedTest) {
                alert('Please select a test first.');
                return;
            }
            
            if (!rollNumber) {
                alert('Please enter a roll number.');
                return;
            }
            
            // Show loading state
            const resultContainer = document.getElementById('resultContainer');
            resultContainer.innerHTML = `
                <div class="loading">
                    <i class="fas fa-spinner fa-spin"></i>
                    <p>Searching for student...</p>
                </div>
            `;
            
            // Open result in new tab
            const resultUrl = `?result_card=1&test_name=${encodeURIComponent(selectedTest)}&roll_no=${encodeURIComponent(rollNumber)}`;
            window.open(resultUrl, '_blank');
            
            // Clear loading state after a delay
            setTimeout(() => {
                resultContainer.innerHTML = '';
            }, 2000);
        }
        
        function showError(message) {
            const resultContainer = document.getElementById('resultContainer');
            resultContainer.innerHTML = `
                <div class="error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>${message}</p>
                </div>
            `;
        }
    </script>
</body>
</html>