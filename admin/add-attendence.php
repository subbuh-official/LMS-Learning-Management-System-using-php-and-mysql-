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
    <title>Add Student Attendance - Unique Academy</title>
    <style>
        .create-attendance-container {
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

        .students-table tr.attendance-marked {
            background-color: #f0fdf4;
            opacity: 0.7;
        }

        .students-table tr.attendance-marked td {
            color: #059669;
        }

        .attendance-select {
            width: 120px;
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 5px;
            background: white;
        }

        .attendance-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .attendance-select:disabled {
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

        .date-input-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .bulk-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-present {
            background: #d1fae5;
            color: #065f46;
        }

        .status-absent {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 768px) {
            .create-attendance-container {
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
            
            .attendance-select {
                width: 100px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }
            
            .date-input-group {
                grid-template-columns: 1fr;
            }
            
            .bulk-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="create-attendance-container">
        <h2 class="form-title">Add Student Attendance</h2>
        
        <!-- Progress Indicator -->
        <div class="progress-indicator">
            <div class="progress-line"></div>
            <div class="progress-step step-active" id="step1">
                <div class="step-number">1</div>
                <div class="step-text">Class & Date</div>
            </div>
            <div class="progress-step" id="step2">
                <div class="step-number">2</div>
                <div class="step-text">Mark Attendance</div>
            </div>
        </div>
        
        <div id="messageContainer"></div>
        
        <form id="createAttendanceForm">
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

            <!-- Date Selection -->
            <div class="form-group">
                <label class="form-label">Select Date</label>
                <div class="date-input-group">
                    <div>
                        <label class="form-label">Day</label>
                        <select class="form-select" id="day" name="day" required>
                            <option value="">-- Day --</option>
                            <?php for($i = 1; $i <= 31; $i++): ?>
                                <option value="<?php echo $i; ?>" <?php echo $i == date('j') ? 'selected' : ''; ?>>
                                    <?php echo $i; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Month</label>
                        <select class="form-select" id="month" name="month" required>
                            <option value="">-- Month --</option>
                            <?php
                            $months = [
                                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                            ];
                            $currentMonth = date('n');
                            foreach($months as $num => $name): ?>
                                <option value="<?php echo $num; ?>" <?php echo $num == $currentMonth ? 'selected' : ''; ?>>
                                    <?php echo $name; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Year</label>
                        <select class="form-select" id="year" name="year" required>
                            <option value="">-- Year --</option>
                            <?php
                            $currentYear = date('Y');
                            for($i = $currentYear - 1; $i <= $currentYear + 1; $i++): ?>
                                <option value="<?php echo $i; ?>" <?php echo $i == $currentYear ? 'selected' : ''; ?>>
                                    <?php echo $i; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                <span class="field-info">Selected Date: <span id="selectedDateDisplay">--</span></span>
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
                Attendance Marking - Class <span id="selectedClassDisplay"></span>
                <span id="studentsCount" class="badge" style="background: #10b981; color: white; padding: 4px 8px; border-radius: 20px; font-size: 0.875rem; margin-left: 10px;"></span>
            </div>
            
            <div class="remaining-count" id="remainingCount" style="display: none;">
                Remaining Students: <span class="number" id="remainingNumber">0</span>
            </div>

            <!-- Bulk Actions -->
            <div class="bulk-actions">
                <button type="button" class="btn btn-success btn-sm" id="markAllPresent">
                    <i class="fas fa-check-circle"></i> Mark All Present
                </button>
                <button type="button" class="btn btn-danger btn-sm" id="markAllAbsent">
                    <i class="fas fa-times-circle"></i> Mark All Absent
                </button>
                <button type="button" class="btn btn-warning btn-sm" id="clearAllAttendance">
                    <i class="fas fa-eraser"></i> Clear All
                </button>
                <button type="button" class="btn btn-primary btn-sm" id="saveAllAttendance">
                    <i class="fas fa-save"></i> Save All Attendance
                </button>
            </div>

            <div class="table-responsive">
                <table class="students-table">
                    <thead>
                        <tr>
                            <th>Roll No.</th>
                            <th>Student Name</th>
                            <th>Father's Name</th>
                            <th>Group</th>
                            <th>Status</th>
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
    let attendanceMarked = 0;
    let currentStudentsData = [];
    
    // Update selected date display
    function updateDateDisplay() {
        const day = $("#day").val();
        const month = $("#month").val();
        const year = $("#year").val();
        
        if(day && month && year) {
            const monthNames = ["January", "February", "March", "April", "May", "June",
                "July", "August", "September", "October", "November", "December"];
            $("#selectedDateDisplay").text(`${day} ${monthNames[month-1]}, ${year}`);
        } else {
            $("#selectedDateDisplay").text("--");
        }
    }
    
    // Initialize date display
    updateDateDisplay();
    
    // Date change handlers
    $("#day, #month, #year").change(function(){
        updateDateDisplay();
        checkFormCompletion();
    });
    
    // Class change handler
    $("#classname").change(function(){
        var selectedClass = $(this).val();
        console.log("Class selected: " + selectedClass);
        
        if(selectedClass) {
            // Update progress
            updateProgress(1);
            checkFormCompletion();
        } else {
            resetAllFields();
            updateProgress(0);
        }
    });
    
    // Check if form is complete to enable fetch button
    function checkFormCompletion() {
        const className = $("#classname").val();
        const day = $("#day").val();
        const month = $("#month").val();
        const year = $("#year").val();
        
        if(className && day && month && year) {
            $("#fetchStudentsBtn").prop('disabled', false);
            updateProgress(2);
        } else {
            $("#fetchStudentsBtn").prop('disabled', true);
            updateProgress(1);
        }
    }
    
    // Fetch Students button click handler
    $("#fetchStudentsBtn").click(function(e){
        e.preventDefault();
        
        var className = $("#classname").val();
        var day = $("#day").val();
        var month = $("#month").val();
        var year = $("#year").val();
        
        if(!className || !day || !month || !year) {
            showMessage('Please select all required fields', 'error');
            return;
        }
        
        // Show loading
        $("#studentsTableBody").html('<tr><td colspan="6" style="text-align: center; padding: 20px;">Loading students...</td></tr>');
        $("#studentsSection").show();
        $("#remainingCount").hide();
        
        // Fetch students directly by class
        $.ajax({
            type: "POST",
            url: "./php/get_students_by_class.php", // New PHP file needed
            data: {
                classname: className
            },
            dataType: "json",
            success: function(response){
                console.log("Students Response:", response);
                
                if(response.status === 'success') {
                    currentStudentsData = response.students;
                    displayStudents(currentStudentsData);
                    $("#selectedClassDisplay").text(className);
                    $("#studentsCount").text(response.count + ' students');
                    
                    showMessage('Students loaded successfully!', 'success');
                    
                } else {
                    $("#studentsTableBody").html('<tr><td colspan="6" style="text-align: center; padding: 20px; color: #ef4444;">' + response.message + '</td></tr>');
                    showMessage(response.message, 'error');
                }
            },
            error: function(xhr, status, error){
                console.error("AJAX Error:", error);
                $("#studentsTableBody").html('<tr><td colspan="6" style="text-align: center; padding: 20px; color: #ef4444;">Error loading students: ' + error + '</td></tr>');
                showMessage('Error loading students: ' + error, 'error');
            }
        });
    });
    
    // Function to display students in table
    function displayStudents(students) {
        var tableBody = $("#studentsTableBody");
        tableBody.empty();
        
        if(students.length === 0) {
            tableBody.html('<tr><td colspan="6" style="text-align: center; padding: 20px;">No students found</td></tr>');
            return;
        }
        
        totalStudents = students.length;
        attendanceMarked = 0;
        updateRemainingCount();
        
        $.each(students, function(index, student){
            var row = '<tr data-student-id="' + student.student_id + '">' +
                '<td>' + (student.roll_number || student.student_id) + '</td>' +
                '<td>' + student.student_name + '</td>' +
                '<td>' + (student.father_name || 'N/A') + '</td>' +
                '<td>' + (student.group_name || 'N/A') + '</td>' +
                '<td>' +
                '<select class="attendance-select" data-student-id="' + student.student_id + '">' +
                '<option value="">-- Select --</option>' +
                '<option value="Present">Present</option>' +
                '<option value="Absent">Absent</option>' +
                '</select>' +
                '<span class="status-badge" style="display: none; margin-left: 8px;"></span>' +
                '</td>' +
                '<td>' +
                '<div class="action-buttons">' +
                '<button type="button" class="btn btn-success btn-sm save-attendance-btn" data-student-id="' + student.student_id + '">' +
                '<i class="fas fa-save"></i> Save' +
                '</button>' +
                '<button type="button" class="btn btn-warning btn-sm clear-attendance">' +
                '<i class="fas fa-eraser"></i> Clear' +
                '</button>' +
                '</div>' +
                '</td>' +
                '</tr>';
            tableBody.append(row);
        });
        
        // Setup event handlers
        setupAttendanceHandlers();
    }
    
    // Setup attendance event handlers
    function setupAttendanceHandlers() {
        // Save attendance button handler
        $(".save-attendance-btn").click(function(){
            var studentId = $(this).data('student-id');
            var row = $(this).closest('tr');
            var statusSelect = row.find('.attendance-select');
            var status = statusSelect.val();
            
            if(!status) {
                showMessage('Please select attendance status for this student', 'error');
                return;
            }
            
            saveStudentAttendance(studentId, status, row);
        });
        
        // Clear attendance button handler
        $(".clear-attendance").click(function(){
            var row = $(this).closest('tr');
            row.find('.attendance-select').val('');
            row.find('.status-badge').hide().removeClass('status-present status-absent');
            row.removeClass('attendance-marked');
            
            // Update counts
            attendanceMarked--;
            updateRemainingCount();
        });
        
        // Attendance select change handler
        $(".attendance-select").change(function(){
            var row = $(this).closest('tr');
            var status = $(this).val();
            var badge = row.find('.status-badge');
            
            if(status) {
                badge.text(status).show();
                if(status === 'Present') {
                    badge.removeClass('status-absent').addClass('status-present');
                } else {
                    badge.removeClass('status-present').addClass('status-absent');
                }
            } else {
                badge.hide().removeClass('status-present status-absent');
            }
        });
    }
    
    // Save individual student attendance
    function saveStudentAttendance(studentId, status, row) {
        var className = $("#classname").val();
        var day = $("#day").val();
        var month = $("#month").val();
        var year = $("#year").val();
        
        if(!className || !day || !month || !year) {
            showMessage('Please select all required fields', 'error');
            return;
        }
        
        // Find student data
        var student = currentStudentsData.find(s => s.student_id == studentId);
        if(!student) {
            showMessage('Student data not found', 'error');
            return;
        }
        
        // Disable buttons and show loading
        row.find('.save-attendance-btn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
        
        // Send attendance data to server
        $.ajax({
            type: "POST",
            url: "./php/save_attendance.php",
            data: {
                student_id: studentId,
                name: student.student_name,
                father_name: student.father_name || '',
                class: className,
                day: day,
                month: month,
                year: year,
                status: status
            },
            dataType: "json",
            success: function(response){
                console.log("Save Attendance Response:", response);
                
                if(response.status === 'success') {
                    // Mark as saved
                    row.addClass('attendance-marked');
                    row.find('.attendance-select').prop('disabled', true);
                    row.find('.save-attendance-btn').remove();
                    row.find('.clear-attendance').remove();
                    
                    attendanceMarked++;
                    updateRemainingCount();
                    
                    showMessage('✅ Attendance marked successfully for ' + student.student_name, 'success');
                    
                } else {
                    showMessage('❌ Failed to save attendance: ' + response.message, 'error');
                    row.find('.save-attendance-btn').prop('disabled', false).html('<i class="fas fa-save"></i> Save');
                }
            },
            error: function(xhr, status, error){
                console.error("AJAX Error:", error);
                showMessage('❌ Error saving attendance: ' + error, 'error');
                row.find('.save-attendance-btn').prop('disabled', false).html('<i class="fas fa-save"></i> Save');
            }
        });
    }
    
    // Bulk Actions
    $("#markAllPresent").click(function(){
        $(".attendance-select").val('Present').trigger('change');
    });
    
    $("#markAllAbsent").click(function(){
        $(".attendance-select").val('Absent').trigger('change');
    });
    
    $("#clearAllAttendance").click(function(){
        $(".attendance-select").val('').trigger('change');
        $(".status-badge").hide().removeClass('status-present status-absent');
        $("tr").removeClass('attendance-marked');
        
        attendanceMarked = 0;
        updateRemainingCount();
    });
    
    $("#saveAllAttendance").click(function(){
        var unsavedStudents = $(".save-attendance-btn:not(:disabled)");
        
        if(unsavedStudents.length === 0) {
            showMessage('All attendance has already been saved!', 'success');
            return;
        }
        
        // Show confirmation
        if(!confirm(`Save attendance for ${unsavedStudents.length} students?`)) {
            return;
        }
        
        // Disable button and show loading
        $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving All...');
        
        // Save all unsaved attendance
        var savePromises = [];
        
        unsavedStudents.each(function(){
            var studentId = $(this).data('student-id');
            var row = $(this).closest('tr');
            var status = row.find('.attendance-select').val();
            
            if(status) {
                var promise = new Promise((resolve) => {
                    saveStudentAttendance(studentId, status, row);
                    // Simple delay to avoid overwhelming the server
                    setTimeout(resolve, 100);
                });
                savePromises.push(promise);
            }
        });
        
        // Wait for all saves to complete
        Promise.all(savePromises).then(() => {
            $("#saveAllAttendance").prop('disabled', false).html('<i class="fas fa-save"></i> Save All Attendance');
            showMessage('All attendance saved successfully!', 'success');
        });
    });
    
    // Function to update remaining students count
    function updateRemainingCount() {
        var remaining = totalStudents - attendanceMarked;
        $("#remainingNumber").text(remaining);
        
        if(totalStudents > 0) {
            $("#remainingCount").show();
            
            if(remaining === 0) {
                showMessage('🎉 All students attendance has been marked successfully!', 'success');
                $("#remainingCount").html('<span style="color: #059669;">✅ All students completed!</span>');
            }
        }
    }
    
    // Function to reset all dependent fields
    function resetAllFields() {
        $("#fetchStudentsBtn").prop('disabled', true);
        $("#studentsSection").hide();
        $("#remainingCount").hide();
        totalStudents = 0;
        attendanceMarked = 0;
        currentStudentsData = [];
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
        
        // Set active step
        if(step > 0) {
            $("#step" + Math.min(step, 2)).addClass("step-active");
        }
    }
});
</script>
</body>
</html>