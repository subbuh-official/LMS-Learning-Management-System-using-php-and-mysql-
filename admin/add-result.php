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
    <title>Add Student Result - Unique Academy</title>
    <style>
        .create-test-container {
            max-width: 900px;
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

        .progress-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }

        .progress-step {
            text-align: center;
            flex: 1;
            position: relative;
            z-index: 2;
        }

        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e5e7eb;
            color: #6b7280;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            font-weight: bold;
        }

        .step-active .step-number {
            background: #667eea;
            color: white;
        }

        .step-complete .step-number {
            background: #10b981;
            color: white;
        }

        .step-text {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .step-active .step-text {
            color: #667eea;
            font-weight: 600;
        }

        .progress-line {
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e5e7eb;
            z-index: 1;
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

        .students-table tr.mark-added {
            background-color: #f0fdf4;
            opacity: 0.7;
        }

        .students-table tr.mark-added td {
            color: #059669;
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

        .marks-input:disabled {
            background-color: #f3f4f6;
            color: #6b7280;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e5e7eb;
        }

        .field-info {
            color: #6b7280;
            font-size: 0.875rem;
            margin-top: 5px;
            display: block;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .remaining-count {
            background: #f3f4f6;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-weight: 600;
            color: #374151;
        }

        .remaining-count .number {
            background: #667eea;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.875rem;
        }

        @media (max-width: 768px) {
            .create-test-container {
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
        }
    </style>
</head>
<body>
    <div class="create-test-container">
        <h2 class="form-title">Add Student Result</h2>
        
        <!-- Progress Indicator -->
        <div class="progress-indicator">
            <div class="progress-line"></div>
            <div class="progress-step step-active" id="step1">
                <div class="step-number">1</div>
                <div class="step-text">Class & Test</div>
            </div>
            <div class="progress-step" id="step2">
                <div class="step-number">2</div>
                <div class="step-text">Group</div>
            </div>
            <div class="progress-step" id="step3">
                <div class="step-number">3</div>
                <div class="step-text">Subject Combination</div>
            </div>
            <div class="progress-step" id="step4">
                <div class="step-number">4</div>
                <div class="step-text">Enter Marks</div>
            </div>
        </div>
        
        <div id="messageContainer"></div>
        
        <form id="createTestForm">
            <!-- Class Selection -->
            <div class="form-group">
                <label class="form-label" for="class">Select Class</label>
                <select class="form-select" id="classname" name="class" required>
                    <option value="">-- Select Class --</option>
                    <option value="9">Class 9</option>
                    <option value="10">Class 10</option>
                    <option value="11">Class 11</option>
                    <option value="12">Class 12</option>
                </select>
            </div>
        
            <!-- Test Selection -->
            <div class="form-group">
                <label class="form-label" for="test">Select Test</label>
                <select class="form-select" id="testname" name="test" required disabled>
                    <option value="">-- First Select Class --</option>
                </select>
            </div>

            <!-- Group Selection -->
            <div class="form-group">
                <label class="form-label" for="group">Select Group</label>
                <select class="form-select" id="groupname" name="group" required disabled>
                    <option value="">-- Select Test First --</option>
                </select>
            </div>

            <!-- Subject Combination Selection -->
            <div class="form-group">
                <label class="form-label" for="combination">Select Subject Combination</label>
                <select class="form-select" id="combinationname" name="combination" required disabled>
                    <option value="">-- Select Group First --</option>
                </select>
            </div>
           
            <!-- Form Actions -->
            <div class="form-actions">
                <button type="button" class="btn btn-info" id="fetchStudentsBtn" disabled>
                    <i class="fas fa-users"></i> Fetch Students
                </button>
            </div>
        </form>

        <!-- Students Display Section -->
        <div class="students-section" id="studentsSection">
            <div class="section-title">
                Students List - <span id="selectedInfo"></span>
                <span id="studentsCount" class="badge" style="background: #10b981; color: white; padding: 4px 8px; border-radius: 20px; font-size: 0.875rem; margin-left: 10px;"></span>
            </div>
            
            <div class="remaining-count" id="remainingCount" style="display: none;">
                Remaining Students: <span class="number" id="remainingNumber">0</span>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="subjectSelect">Select Subject</label>
                <select class="form-select" id="subjectSelect" name="subject" required disabled>
                    <option value="">-- First Fetch Students --</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Total Marks</label>
                <input type="number" class="form-input" id="totalMarks" name="total_marks" value="100" min="1" max="200">
                <span class="field-info">Total marks will auto-update based on selected subject</span>
            </div>

            <div class="table-responsive">
                <table class="students-table">
                    <thead>
                        <tr>
                            <th>Roll No.</th>
                            <th>Student Name</th>
                            <th>Subject Combination</th>
                            <th>Marks Obtained</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="studentsTableBody">
                        <!-- Students will be populated here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
$(document).ready(function(){
    let totalStudents = 0;
    let marksAdded = 0;
    
    // Class change hone par tests fetch karo
    $("#classname").change(function(){
        var selectedClass = $(this).val();
        console.log("Class selected: " + selectedClass);
        
        if(selectedClass) {
            // Reset dependent fields
            resetAllFields();
            $("#testname").prop('disabled', false).html('<option value="">Loading tests...</option>');
            
            // Update progress
            updateProgress(1);
            
            // AJAX call to fetch tests
            $.ajax({
                type: "POST",
                url: "./php/get-tests.php",
                data: {
                    classname: selectedClass
                },
                dataType: "json",
                success: function(response){
                    console.log("Tests Response:", response);
                    
                    if(response.status === 'success') {
                        var testOptions = '<option value="">-- Select Test --</option>';
                        
                        $.each(response.tests, function(index, test){
                            testOptions += '<option value="' + test.test_id + '">' + test.test_name + '</option>';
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
            updateProgress(0);
        }
    });
    
    // Test change hone par groups fetch karo
    $("#testname").change(function(){
        var selectedClass = $("#classname").val();
        var selectedTest = $(this).val();
        
        if(selectedClass && selectedTest) {
            $("#groupname").prop('disabled', false).html('<option value="">Loading groups...</option>');
            $("#combinationname").prop('disabled', true).html('<option value="">Select Group First</option>');
            $("#fetchStudentsBtn").prop('disabled', true);
            
            // Update progress
            updateProgress(2);
            
            // AJAX call to fetch groups
            $.ajax({
                type: "POST",
                url: "./php/get_group_name.php",
                data: {
                    classname: selectedClass
                },
                dataType: "json",
                success: function(response){
                    console.log("Groups Response:", response);
                    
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
            $("#combinationname").prop('disabled', true).html('<option value="">Select Group First</option>');
            $("#fetchStudentsBtn").prop('disabled', true);
            updateProgress(1);
        }
    });
    
    // Group change hone par subject combinations fetch karo
    $("#groupname").change(function(){
        var selectedClass = $("#classname").val();
        var selectedGroup = $(this).val();
        
        if(selectedClass && selectedGroup) {
            $("#combinationname").prop('disabled', false).html('<option value="">Loading combinations...</option>');
            $("#fetchStudentsBtn").prop('disabled', true);
            
            // Update progress
            updateProgress(3);
            
            // AJAX call to fetch subject combinations
            $.ajax({
                type: "POST",
                url: "./php/get_subject_combinations.php",
                data: {
                    classname: selectedClass,
                    groupname: selectedGroup
                },
                dataType: "json",
                success: function(response){
                    console.log("Combinations Response:", response);
                    
                    if(response.status === 'success') {
                        var combinationOptions = '<option value="">-- Select Subject Combination --</option>';
                        
                        $.each(response.combinations, function(index, combination){
                            var value = combination.combination_id || combination.combination_name;
                            combinationOptions += '<option value="' + value + '">' + combination.combination_name + '</option>';
                        });
                        
                        $("#combinationname").html(combinationOptions);
                        showMessage('Subject combinations loaded successfully!', 'success');
                    } else {
                        $("#combinationname").html('<option value="">' + response.message + '</option>');
                        showMessage(response.message, 'error');
                    }
                },
                error: function(xhr, status, error){
                    console.error("AJAX Error:", error);
                    $("#combinationname").html('<option value="">Error loading combinations</option>');
                    showMessage('Error loading subject combinations: ' + error, 'error');
                }
            });
        } else {
            $("#combinationname").prop('disabled', true).html('<option value="">Select Group First</option>');
            $("#fetchStudentsBtn").prop('disabled', true);
            updateProgress(2);
        }
    });
    
    // Subject combination change hone par fetch students button enable karo
    $("#combinationname").change(function(){
        var selectedCombination = $(this).val();
        
        if(selectedCombination) {
            $("#fetchStudentsBtn").prop('disabled', false);
            updateProgress(4);
        } else {
            $("#fetchStudentsBtn").prop('disabled', true);
            updateProgress(3);
        }
    });
    
    // Fetch Students button click handler
    $("#fetchStudentsBtn").click(function(e){
        e.preventDefault();
        
        var className = $("#classname").val();
        var groupName = $("#groupname").val();
        var combination = $("#combinationname").val();
        
        if(!className || !groupName || !combination) {
            showMessage('Please select all required fields', 'error');
            return;
        }
        
        // Show loading
        $("#studentsTableBody").html('<tr><td colspan="5" style="text-align: center; padding: 20px;">Loading students...</td></tr>');
        $("#studentsSection").show();
        $("#subjectSelect").prop('disabled', true).html('<option value="">Loading subjects...</option>');
        $("#remainingCount").hide();
        
        // First fetch students
        $.ajax({
            type: "POST",
            url: "./php/get_students.php",
            data: {
                classname: className,
                groupname: groupName,
                combination: combination
            },
            dataType: "json",
            success: function(response){
                console.log("Students Response:", response);
                
                if(response.status === 'success') {
                    displayStudents(response.students);
                    $("#selectedInfo").text('Class ' + className + ' - ' + groupName + ' - ' + combination);
                    $("#studentsCount").text(response.count + ' students');
                    
                    // Now fetch subjects for this class, group and combination
                    fetchSubjects(className, groupName, combination);
                    
                } else {
                    $("#studentsTableBody").html('<tr><td colspan="5" style="text-align: center; padding: 20px; color: #ef4444;">' + response.message + '</td></tr>');
                    showMessage(response.message, 'error');
                }
            },
            error: function(xhr, status, error){
                console.error("AJAX Error:", error);
                $("#studentsTableBody").html('<tr><td colspan="5" style="text-align: center; padding: 20px; color: #ef4444;">Error loading students: ' + error + '</td></tr>');
                showMessage('Error loading students: ' + error, 'error');
            }
        });
    });
    
    // Function to fetch subjects
    function fetchSubjects(className, groupName, combination) {
        $.ajax({
            type: "POST",
            url: "./php/get_subjects.php",
            data: {
                classname: className,
                groupname: groupName,
                combination: combination
            },
            dataType: "json",
            success: function(response){
                console.log("Subjects Response:", response);
                
                if(response.status === 'success') {
                    var subjectOptions = '<option value="">-- Select Subject --</option>';
                    
                    $.each(response.subjects, function(index, subject){
                        subjectOptions += '<option value="' + subject.id + '" data-total-marks="' + (100) + '">' + 
                                         subject.subject_name + ' (' + (subject.subject_code || '') + ')' + '</option>';
                    });
                    
                    $("#subjectSelect").html(subjectOptions).prop('disabled', false);
                    showMessage('Students and subjects loaded successfully!', 'success');
                    
                } else {
                    $("#subjectSelect").html('<option value="">' + response.message + '</option>').prop('disabled', false);
                    showMessage('Students loaded but ' + response.message, 'error');
                }
            },
            error: function(xhr, status, error){
                console.error("AJAX Error:", error);
                $("#subjectSelect").html('<option value="">Error loading subjects</option>').prop('disabled', false);
                showMessage('Error loading subjects: ' + error, 'error');
            }
        });
    }
    
    // Subject change handler - auto update total marks
    $("#subjectSelect").change(function(){
        var selectedOption = $(this).find('option:selected');
        var totalMarks = selectedOption.data('total-marks') || 100;
        
        $("#totalMarks").val(totalMarks);
        
        // Update max marks for all input fields
        $(".marks-input").attr('max', totalMarks);
    });
    
    // Function to display students in table
    function displayStudents(students) {
        var tableBody = $("#studentsTableBody");
        tableBody.empty();
        
        if(students.length === 0) {
            tableBody.html('<tr><td colspan="5" style="text-align: center; padding: 20px;">No students found</td></tr>');
            return;
        }
        
        totalStudents = students.length;
        marksAdded = 0;
        updateRemainingCount();
        
        $.each(students, function(index, student){
            var row = '<tr data-student-id="' + student.student_id + '">' +
                '<td>' + (student.roll_number || student.student_id) + '</td>' +
                '<td>' + student.student_name + '</td>' +
                '<td>' + (student.subject_combination || 'N/A') + '</td>' +
                '<td>' +
                '<input type="number" class="marks-input" data-student-id="' + student.student_id + '" ' +
                'placeholder="Marks" min="0" max="' + ($("#totalMarks").val() || 100) + '">' +
                '</td>' +
                '<td>' +
                '<div class="action-buttons">' +
                '<button type="button" class="btn btn-success btn-sm add-marks-btn" data-student-id="' + student.student_id + '">' +
                '<i class="fas fa-plus"></i> Add' +
                '</button>' +
                '<button type="button" class="btn btn-primary btn-sm clear-marks">' +
                '<i class="fas fa-eraser"></i> Clear' +
                '</button>' +
                '</div>' +
                '</td>' +
                '</tr>';
            tableBody.append(row);
        });
        
        // Add marks button handler
        $(".add-marks-btn").click(function(){
            var studentId = $(this).data('student-id');
            var row = $(this).closest('tr');
            var marksInput = row.find('.marks-input');
            var marks = marksInput.val();
            
            if(!marks || marks === '') {
                showMessage('Please enter marks for this student', 'error');
                return;
            }
            
            var className = $("#classname").val();
            var subject = $("#subjectSelect").val();
            var totalMarks = $("#totalMarks").val();
              var testName = $("#testname option:selected").text(); // Get test name from selected option
    
            
            if(!className || !subject) {
                showMessage('Please select class and subject first', 'error');
                return;
            }
            
            // Disable buttons and show loading
            $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Adding...');
            
            // Send single student data to server
            var marksData = [{
                student_id: studentId,
                marks: marks
            }];
            
            console.log("Adding marks for student:", studentId, "Marks:", marks);
            
            $.ajax({
                type: "POST",
                url: "./php/save_marks.php",
                data: {
                    class: className,
                    group: $("#groupname").val(),
                    combination: $("#combinationname").val(),
                    testname:testName,
                    subject: subject,
                    total_marks: totalMarks,
                    marks_data: JSON.stringify(marksData)
                },
                dataType: "json",
                success: function(response){
                    console.log("Add Marks Response:", response);
                    
                    if(response.status === 'success') {
                        // Mark as added and hide row
                        row.addClass('mark-added');
                        marksInput.prop('disabled', true);
                        row.find('.add-marks-btn').remove();
                        row.find('.clear-marks').remove();
                        
                        marksAdded++;
                        updateRemainingCount();
                        
                        showMessage('✅ Marks added successfully for ' + row.find('td:eq(1)').text(), 'success');
                        
                        // Auto hide after 2 seconds
                        setTimeout(function(){
                            row.hide();
                        }, 2000);
                        
                    } else {
                        showMessage('❌ Failed to add marks: ' + response.message, 'error');
                        $(this).prop('disabled', false).html('<i class="fas fa-plus"></i> Add');
                    }
                },
                error: function(xhr, status, error){
                    console.error("AJAX Error:", error);
                    showMessage('❌ Error adding marks: ' + error, 'error');
                    $(this).prop('disabled', false).html('<i class="fas fa-plus"></i> Add');
                }
            });
        });
        
        // Clear marks button handler
        $(".clear-marks").click(function(){
            $(this).closest('tr').find('.marks-input').val('');
        });
        
        // Update max marks when total marks changes
        $("#totalMarks").change(function(){
            var maxMarks = $(this).val();
            $(".marks-input").attr('max', maxMarks);
        });
    }
    
    // Function to update remaining students count
    function updateRemainingCount() {
        var remaining = totalStudents - marksAdded;
        $("#remainingNumber").text(remaining);
        
        if(totalStudents > 0) {
            $("#remainingCount").show();
            
            if(remaining === 0) {
                showMessage('🎉 All students marks have been added successfully!', 'success');
                $("#remainingCount").html('<span style="color: #059669;">✅ All students completed!</span>');
            }
        }
    }
    
    // Function to reset all dependent fields
    function resetAllFields() {
        $("#testname").prop('disabled', true).html('<option value="">-- First Select Class --</option>');
        $("#groupname").prop('disabled', true).html('<option value="">Select Test First</option>');
        $("#combinationname").prop('disabled', true).html('<option value="">Select Group First</option>');
        $("#fetchStudentsBtn").prop('disabled', true);
        $("#studentsSection").hide();
        $("#subjectSelect").prop('disabled', true).html('<option value="">-- First Fetch Students --</option>');
        $("#remainingCount").hide();
        totalStudents = 0;
        marksAdded = 0;
    }
    
    // Message display function
    function showMessage(message, type) {
        var messageClass = type === 'success' ? 'message success' : 'message error';
        var messageHtml = '<div class="' + messageClass + '">' + message + '</div>';
        
        $("#messageContainer").html(messageHtml);
        
        // Auto hide after 5 seconds
        setTimeout(function(){
            $("#messageContainer").empty();
        }, 5000);
    }
    
    // Progress update function
    function updateProgress(step) {
        // Reset all steps
        $(".progress-step").removeClass("step-active step-complete");
        
        if(step >= 1) $("#step1").addClass("step-complete");
        if(step >= 2) $("#step2").addClass("step-complete");
        if(step >= 3) $("#step3").addClass("step-complete");
        if(step >= 4) $("#step4").addClass("step-complete");
        
        // Set active step
        if(step > 0) {
            $("#step" + Math.min(step, 4)).addClass("step-active");
        }
    }
});
</script>
</body>
</html>