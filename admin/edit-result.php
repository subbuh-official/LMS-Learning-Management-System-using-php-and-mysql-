<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location: ./index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student Result - Unique Academy</title>
    <style>
        .edit-result-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        .form-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 25px;
            text-align: center;
            border-bottom: 2px solid #667eea;
            padding-bottom: 15px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #444;
        }

        .form-input, .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            background-color: #fff;
            transition: all 0.3s ease;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background-color: #5a6fd8;
            transform: translateY(-2px);
        }

        .btn-success {
            background-color: #10b981;
            color: white;
        }

        .btn-success:hover {
            background-color: #059669;
            transform: translateY(-2px);
        }

        .btn-info {
            background-color: #06b6d4;
            color: white;
        }

        .btn-info:hover {
            background-color: #0891b2;
            transform: translateY(-2px);
        }

        .btn-warning {
            background-color: #f59e0b;
            color: white;
        }

        .btn-warning:hover {
            background-color: #d97706;
            transform: translateY(-2px);
        }

        .btn-danger {
            background-color: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background-color: #dc2626;
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 8px 15px;
            font-size: 0.875rem;
        }

        .btn:disabled {
            background-color: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }

        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .message.success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .message.error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .students-section {
            margin-top: 30px;
            display: none;
        }

        .students-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .students-table th {
            background: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }

        .students-table td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .students-table tr:hover {
            background: #f8fafc;
        }

        .students-table tr.edited {
            background-color: #fef3c7;
        }

        .marks-input {
            width: 100px;
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 5px;
            text-align: center;
        }

        .marks-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e5e7eb;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .filter-section {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .filter-row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .stats-container {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .stat-card {
            flex: 1;
            min-width: 150px;
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #667eea;
        }

        .stat-label {
            font-size: 0.875rem;
            color: #6b7280;
            margin-top: 5px;
        }

        .edit-modal {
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
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: #374151;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
        }

        /* Search Bar Styles */
        .search-section {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }

        .search-row {
            display: flex;
            gap: 15px;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .search-group {
            flex: 1;
            min-width: 200px;
        }

        .search-input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            background-color: #fff;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .search-actions {
            display: flex;
            gap: 10px;
        }

        .no-results {
            text-align: center;
            padding: 20px;
            color: #6b7280;
            font-style: italic;
        }

        .highlight {
            background-color: #fff3cd;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .edit-result-container {
                padding: 20px;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 15px;
            }
            
            .btn {
                width: 100%;
            }
            
            .students-table {
                font-size: 0.875rem;
            }
            
            .marks-input {
                width: 80px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }
            
            .filter-row {
                flex-direction: column;
            }
            
            .filter-group {
                min-width: 100%;
            }
            
            .search-row {
                flex-direction: column;
            }
            
            .search-group {
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="edit-result-container">
        <h2 class="form-title">Edit Student Result</h2>
        
        <div id="messageContainer"></div>
        
        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-row">
                <div class="filter-group">
                    <label class="form-label" for="classname">Select Class</label>
                    <select class="form-select" id="classname" name="class" required>
                        <option value="">-- Select Class --</option>
                        <option value="9">Class 9</option>
                        <option value="10">Class 10</option>
                        <option value="11">Class 11</option>
                        <option value="12">Class 12</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label class="form-label" for="testname">Select Test</label>
                    <select class="form-select" id="testname" name="test" required disabled>
                        <option value="">-- First Select Class --</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label class="form-label" for="groupname">Select Group</label>
                    <select class="form-select" id="groupname" name="group" required disabled>
                        <option value="">-- Select Test First --</option>
                    </select>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="button" class="btn btn-info" id="fetchResultsBtn" disabled>
                    <i class="fas fa-search"></i> Fetch Results
                </button>
                <button type="button" class="btn btn-success" id="saveAllBtn" style="display: none;">
                    <i class="fas fa-save"></i> Save All Changes
                </button>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats-container" id="statsContainer" style="display: none;">
            <div class="stat-card">
                <div class="stat-value" id="totalStudents">0</div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="editedStudents">0</div>
                <div class="stat-label">Edited</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="pendingStudents">0</div>
                <div class="stat-label">Pending</div>
            </div>
        </div>

        <!-- Search Section -->
        <div class="search-section" id="searchSection">
            <div class="search-row">
                <div class="search-group">
                    <label class="form-label" for="searchInput">Search Students</label>
                    <input type="text" class="search-input" id="searchInput" placeholder="Search by name, roll number, or subject...">
                </div>
                <div class="search-group">
                    <label class="form-label" for="searchType">Search In</label>
                    <select class="form-select" id="searchType">
                        <option value="all">All Fields</option>
                        <option value="name">Student Name</option>
                        <option value="roll">Roll Number</option>
                        <option value="subject">Subject</option>
                    </select>
                </div>
                <div class="search-actions">
                    <button type="button" class="btn btn-primary" id="searchBtn">
                        <i class="fas fa-search"></i> Search
                    </button>
                    <button type="button" class="btn btn-secondary" id="clearSearchBtn">
                        <i class="fas fa-times"></i> Clear
                    </button>
                </div>
            </div>
        </div>

        <!-- Students Results Section -->
        <div class="students-section" id="studentsSection">
            <div class="section-title">
                Student Results - <span id="selectedInfo"></span>
            </div>
            
            <div class="table-responsive">
                <table class="students-table">
                    <thead>
                        <tr>
                            <th>Roll No.</th>
                            <th>Student Name</th>
                            <th>Subject</th>
                            <th>Total Marks</th>
                            <th>Marks Obtained</th>
                            <th>Percentage</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="studentsTableBody">
                        <!-- Results will be populated here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <center> 
        <div class="edit-modal" id="editModal">
            <div class="modal-content">
                <h3 class="modal-title">Edit Student Marks</h3>
                <form id="editMarksForm">
                    <input type="hidden" id="editStudentId">
                    <input type="hidden" id="editSubjectId">
                    <input type="hidden" id="editTestId">
                    
                    <div class="form-group">
                        <label class="form-label">Student Name</label>
                        <input type="text" class="form-input" id="editStudentName" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-input" id="editSubjectName" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Total Marks</label>
                        <input type="number" class="form-input" id="editTotalMarks" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Marks Obtained</label>
                        <input type="number" class="form-input" id="editMarksObtained" min="0" required>
                    </div>
                    
                    <div class="modal-actions">
                        <button type="button" class="btn btn-secondary" id="cancelEditBtn">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </center>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
$(document).ready(function(){
    let editedStudents = new Set();
    let allResults = [];
    let filteredResults = [];
    let currentSearchTerm = '';
    let currentSearchType = 'all';
    
    // Class change handler
    $("#classname").change(function(){
        var selectedClass = $(this).val();
        
        if(selectedClass) {
            $("#testname").prop('disabled', false).html('<option value="">Loading tests...</option>');
            $("#groupname").prop('disabled', true).html('<option value="">Select Test First</option>');
            $("#fetchResultsBtn").prop('disabled', true);
            
            // AJAX call to fetch tests
            $.ajax({
                type: "POST",
                url: "./php/get-tests.php",
                data: {
                    classname: selectedClass
                },
                dataType: "json",
                success: function(response){
                    if(response.status === 'success') {
                        var testOptions = '<option value="">-- Select Test --</option>';
                        
                        $.each(response.tests, function(index, test){
                            testOptions += '<option value="' + test.id + '">' + test.test_name + '</option>';
                        });
                        
                        $("#testname").html(testOptions);
                        showMessage('Tests loaded successfully!', 'success');
                    } else {
                        $("#testname").html('<option value="">' + response.message + '</option>');
                        showMessage(response.message, 'error');
                    }
                },
                error: function(xhr, status, error){
                    console.error("AJAX Error:", error);
                    $("#testname").html('<option value="">Error loading tests</option>');
                    showMessage('Error loading tests: ' + error, 'error');
                }
            });
        } else {
            resetAllFields();
        }
    });
    
    // Test change handler
    $("#testname").change(function(){
        var selectedClass = $("#classname").val();
        var selectedTest = $(this).val();
        
        if(selectedClass && selectedTest) {
            $("#groupname").prop('disabled', false).html('<option value="">Loading groups...</option>');
            $("#fetchResultsBtn").prop('disabled', true);
            
            // AJAX call to fetch groups
            $.ajax({
                type: "POST",
                url: "./php/get_group_name.php",
                data: {
                    classname: selectedClass
                },
                dataType: "json",
                success: function(response){
                    if(response.status === 'success') {
                        var groupOptions = '<option value="">-- Select Group --</option>';
                        
                        $.each(response.groups, function(index, group){
                            groupOptions += '<option value="' + group.group_name + '">' + group.group_name + '</option>';
                        });
                        
                        $("#groupname").html(groupOptions);
                        showMessage('Groups loaded successfully!', 'success');
                    } else {
                        $("#groupname").html('<option value="">' + response.message + '</option>');
                        showMessage(response.message, 'error');
                    }
                },
                error: function(xhr, status, error){
                    console.error("AJAX Error:", error);
                    $("#groupname").html('<option value="">Error loading groups</option>');
                    showMessage('Error loading groups: ' + error, 'error');
                }
            });
        } else {
            $("#groupname").prop('disabled', true).html('<option value="">Select Test First</option>');
            $("#fetchResultsBtn").prop('disabled', true);
        }
    });
    
    // Group change handler
    $("#groupname").change(function(){
        var selectedGroup = $(this).val();
        
        if(selectedGroup) {
            $("#fetchResultsBtn").prop('disabled', false);
        } else {
            $("#fetchResultsBtn").prop('disabled', true);
        }
    });
    
    // Fetch Results button click handler
    $("#fetchResultsBtn").click(function(e){
        e.preventDefault();
        
        var className = $("#classname").val();
        var testId = $("#testname").val();
        var groupName = $("#groupname").val();
        
        console.log("Fetching results for:", {
            className: className,
            testId: testId,
            groupName: groupName
        });
        
        if(!className || !testId || !groupName) {
            showMessage('Please select all required fields', 'error');
            return;
        }
        
        // Show loading
        $("#studentsTableBody").html('<tr><td colspan="7" style="text-align: center; padding: 20px;"><i class="fas fa-spinner fa-spin"></i> Loading results...</td></tr>');
        $("#studentsSection").show();
        $("#searchSection").show();
        $("#statsContainer").hide();
        $("#saveAllBtn").hide();
        editedStudents.clear();
        
        // Reset search
        $("#searchInput").val('');
        currentSearchTerm = '';
        
        // Disable button during request
        var $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Loading...');
        
        // Fetch student results
        $.ajax({
            type: "POST",
            url: "./php/get_student_results.php",
            data: {
                classname: className,
                test_id: testId,
                groupname: groupName
            },
            dataType: "json",
            timeout: 10000,
            success: function(response){
                console.log("Results Response:", response);
                
                if(response.status === 'success') {
                    allResults = response.results;
                    filteredResults = [...allResults]; // Copy for filtering
                    displayStudentResults(filteredResults);
                    $("#selectedInfo").text('Class ' + className + ' - ' + groupName + ' - Test: ' + $("#testname option:selected").text());
                    
                    // Show stats and save button
                    $("#statsContainer").show();
                    $("#saveAllBtn").show();
                    updateStats();
                    
                    showMessage('Results loaded successfully! Found ' + response.count + ' records', 'success');
                } else {
                    $("#studentsTableBody").html('<tr><td colspan="7" style="text-align: center; padding: 20px; color: #ef4444;">' + response.message + '</td></tr>');
                    showMessage(response.message, 'error');
                }
            },
            error: function(xhr, status, error){
                console.error("AJAX Error Details:");
                console.error("Status:", status);
                console.error("Error:", error);
                console.error("Response Text:", xhr.responseText);
                
                var errorMsg = 'Error loading results: ';
                
                if(status === 'timeout') {
                    errorMsg += 'Request timed out. Please try again.';
                } else if(status === 'parsererror') {
                    errorMsg += 'Invalid response from server. The server returned HTML instead of JSON.';
                    
                    if(xhr.responseText) {
                        var preview = xhr.responseText.substring(0, 200);
                        errorMsg += '<br><br><strong>Server Response Preview:</strong><br>' + preview;
                    }
                } else {
                    errorMsg += error;
                }
                
                $("#studentsTableBody").html('<tr><td colspan="7" style="text-align: center; padding: 20px; color: #ef4444;">' + errorMsg + '</td></tr>');
                showMessage(errorMsg, 'error');
            },
            complete: function() {
                // Re-enable button
                $btn.prop('disabled', false).html('<i class="fas fa-search"></i> Fetch Results');
            }
        });
    });
    
    // Search button click handler
    $("#searchBtn").click(function(){
        performSearch();
    });
    
    // Enter key in search input
    $("#searchInput").keypress(function(e){
        if(e.which == 13) {
            performSearch();
            return false;
        }
    });
    
    // Clear search button
    $("#clearSearchBtn").click(function(){
        $("#searchInput").val('');
        currentSearchTerm = '';
        filteredResults = [...allResults];
        displayStudentResults(filteredResults);
        updateStats();
        showMessage('Search cleared', 'info');
    });
    
    // Search type change handler
    $("#searchType").change(function(){
        currentSearchType = $(this).val();
        if(currentSearchTerm) {
            performSearch();
        }
    });
    
    // Function to perform search
    function performSearch() {
        currentSearchTerm = $("#searchInput").val().trim().toLowerCase();
        
        if(currentSearchTerm === '') {
            filteredResults = [...allResults];
        } else {
            filteredResults = allResults.filter(function(result) {
                switch(currentSearchType) {
                    case 'name':
                        return result.student_name.toLowerCase().includes(currentSearchTerm);
                    case 'roll':
                        return (result.roll_number || result.student_id).toString().toLowerCase().includes(currentSearchTerm);
                    case 'subject':
                        return result.subject_name.toLowerCase().includes(currentSearchTerm);
                    case 'all':
                    default:
                        return result.student_name.toLowerCase().includes(currentSearchTerm) ||
                               (result.roll_number || result.student_id).toString().toLowerCase().includes(currentSearchTerm) ||
                               result.subject_name.toLowerCase().includes(currentSearchTerm);
                }
            });
        }
        
        displayStudentResults(filteredResults);
        
        if(currentSearchTerm && filteredResults.length === 0) {
            showMessage('No students found matching your search criteria', 'info');
        } else if(currentSearchTerm) {
            showMessage('Found ' + filteredResults.length + ' student(s) matching your search', 'success');
        }
    }
    
    // Function to display student results
    function displayStudentResults(results) {
        var tableBody = $("#studentsTableBody");
        tableBody.empty();
        
        if(results.length === 0) {
            tableBody.html('<tr><td colspan="7" class="no-results">No results found</td></tr>');
            return;
        }
        
        $.each(results, function(index, result){
            var percentage = result.total_marks > 0 ? ((result.marks_obtained / result.total_marks) * 100).toFixed(2) : '0.00';
            
            // Highlight search terms if applicable
            var studentName = result.student_name;
            var rollNumber = result.roll_number || result.student_id;
            var subjectName = result.subject_name;
            
            if(currentSearchTerm) {
                if(currentSearchType === 'all' || currentSearchType === 'name') {
                    studentName = highlightText(studentName, currentSearchTerm);
                }
                if(currentSearchType === 'all' || currentSearchType === 'roll') {
                    rollNumber = highlightText(rollNumber.toString(), currentSearchTerm);
                }
                if(currentSearchType === 'all' || currentSearchType === 'subject') {
                    subjectName = highlightText(subjectName, currentSearchTerm);
                }
            }
            
            var row = '<tr data-student-id="' + result.student_id + '" data-subject-id="' + result.subject_id + '">' +
                '<td>' + rollNumber + '</td>' +
                '<td>' + studentName + '</td>' +
                '<td>' + subjectName + '</td>' +
                '<td>' + result.total_marks + '</td>' +
                '<td>' + result.marks_obtained + '</td>' +
                '<td>' + percentage + '%</td>' +
                '<td>' +
                '<div class="action-buttons">' +
                '<button type="button" class="btn btn-warning btn-sm edit-marks-btn" ' +
                'data-student-id="' + result.student_id + '" ' +
                'data-subject-id="' + result.subject_id + '" ' +
                'data-test-id="' + result.test_id + '">' +
                '<i class="fas fa-edit"></i> Edit' +
                '</button>' +
                '</div>' +
                '</td>' +
                '</tr>';
            tableBody.append(row);
        });
        
        // Edit marks button handler
        $(".edit-marks-btn").click(function(){
            var studentId = $(this).data('student-id');
            var subjectId = $(this).data('subject-id');
            var testId = $(this).data('test-id');
            
            // Find the result data
            var result = allResults.find(r => 
                r.student_id == studentId && 
                r.subject_id == subjectId && 
                r.test_id == testId
            );
            
            if(result) {
                openEditModal(result);
            }
        });
    }
    
    // Function to highlight search terms in text
    function highlightText(text, searchTerm) {
        if(!searchTerm) return text;
        
        var regex = new RegExp('(' + searchTerm + ')', 'gi');
        return text.replace(regex, '<span class="highlight">$1</span>');
    }
    
    // Function to open edit modal
    function openEditModal(result) {
        $("#editStudentId").val(result.student_id);
        $("#editSubjectId").val(result.subject_id);
        $("#editTestId").val(result.test_id);
        $("#editStudentName").val(result.student_name);
        $("#editSubjectName").val(result.subject_name);
        $("#editTotalMarks").val(result.total_marks);
        $("#editMarksObtained").val(result.marks_obtained);
        
        $("#editModal").show();
    }
    
    // Cancel edit button handler
    $("#cancelEditBtn").click(function(){
        $("#editModal").hide();
        $("#editMarksForm")[0].reset();
    });
    
    // Edit form submit handler
    $("#editMarksForm").submit(function(e){
        e.preventDefault();
        
        var studentId = $("#editStudentId").val();
        var subjectId = $("#editSubjectId").val();
        var testId = $("#editTestId").val();
        var marksObtained = $("#editMarksObtained").val();
        var totalMarks = $("#editTotalMarks").val();
        
        if(!marksObtained || marksObtained < 0 || marksObtained > totalMarks) {
            showMessage('Please enter valid marks (0-' + totalMarks + ')', 'error');
            return;
        }
        
        // Update the result in our data
        var resultIndex = allResults.findIndex(r => 
            r.student_id == studentId && 
            r.subject_id == subjectId && 
            r.test_id == testId
        );
        
        if(resultIndex !== -1) {
            allResults[resultIndex].marks_obtained = marksObtained;
            
            // Also update filtered results if needed
            var filteredIndex = filteredResults.findIndex(r => 
                r.student_id == studentId && 
                r.subject_id == subjectId && 
                r.test_id == testId
            );
            
            if(filteredIndex !== -1) {
                filteredResults[filteredIndex].marks_obtained = marksObtained;
            }
            
            // Mark as edited
            var editKey = studentId + '_' + subjectId + '_' + testId;
            editedStudents.add(editKey);
            
            // Update the table row
            var row = $('tr[data-student-id="' + studentId + '"][data-subject-id="' + subjectId + '"]');
            row.find('td:eq(4)').text(marksObtained);
            
            var percentage = totalMarks > 0 ? ((marksObtained / totalMarks) * 100).toFixed(2) : '0.00';
            row.find('td:eq(5)').text(percentage + '%');
            
            row.addClass('edited');
            
            updateStats();
            
            $("#editModal").hide();
            showMessage('Marks updated successfully!', 'success');
        }
    });
    
    // Save All Changes button handler
    $("#saveAllBtn").click(function(){
        if(editedStudents.size === 0) {
            showMessage('No changes to save', 'info');
            return;
        }
        
        var className = $("#classname").val();
        var testId = $("#testname").val();
        var groupName = $("#groupname").val();
        
        // Prepare data for saving
        var changes = [];
        
        $.each(allResults, function(index, result){
            var editKey = result.student_id + '_' + result.subject_id + '_' + result.test_id;
            
            if(editedStudents.has(editKey)) {
                changes.push({
                    student_id: result.student_id,
                    subject_id: result.subject_name, // Use subject_name instead of subject_id
                    test_id: result.test_id,
                    marks_obtained: result.marks_obtained
                });
            }
        });
        
        console.log("Saving changes:", changes);
        
        // Show loading
        $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
        
        // Send changes to server
        $.ajax({
            type: "POST",
            url: "./php/update_student_results.php",
            data: {
                classname: className,
                test_id: testId,
                groupname: groupName,
                changes: JSON.stringify(changes)
            },
            dataType: "json",
            success: function(response){
                console.log("Update Response:", response);
                
                if(response.status === 'success') {
                    showMessage('✅ All changes saved successfully! ' + response.message, 'success');
                    editedStudents.clear();
                    updateStats();
                    
                    // Reset save button
                    $("#saveAllBtn").prop('disabled', false).html('<i class="fas fa-save"></i> Save All Changes');
                    
                    // Remove edited class from rows
                    $('tr.edited').removeClass('edited');
                    
                    // Show warnings if any
                    if(response.warnings && response.warnings.length > 0) {
                        console.warn("Update warnings:", response.warnings);
                    }
                    
                } else {
                    showMessage('❌ Failed to save changes: ' + response.message, 'error');
                    $("#saveAllBtn").prop('disabled', false).html('<i class="fas fa-save"></i> Save All Changes');
                }
            },
            error: function(xhr, status, error){
                console.error("Update AJAX Error:", error);
                console.error("Response:", xhr.responseText);
                showMessage('❌ Error saving changes: ' + error, 'error');
                $("#saveAllBtn").prop('disabled', false).html('<i class="fas fa-save"></i> Save All Changes');
            }
        });
    });
    
    // Function to update statistics
    function updateStats() {
        $("#totalStudents").text(allResults.length);
        $("#editedStudents").text(editedStudents.size);
        $("#pendingStudents").text(allResults.length - editedStudents.size);
    }
    
    // Function to reset all fields
    function resetAllFields() {
        $("#testname").prop('disabled', true).html('<option value="">-- First Select Class --</option>');
        $("#groupname").prop('disabled', true).html('<option value="">Select Test First</option>');
        $("#fetchResultsBtn").prop('disabled', true);
        $("#studentsSection").hide();
        $("#searchSection").hide();
        $("#statsContainer").hide();
        $("#saveAllBtn").hide();
        editedStudents.clear();
    }
    
    // Message display function
    function showMessage(message, type) {
        var messageClass = type === 'success' ? 'message success' : 
                          type === 'error' ? 'message error' : 'message info';
        var messageHtml = '<div class="' + messageClass + '">' + message + '</div>';
        
        $("#messageContainer").html(messageHtml);
        
        // Auto hide after 5 seconds
        setTimeout(function(){
            $("#messageContainer").empty();
        }, 5000);
    }
});
</script>
</body>
</html>