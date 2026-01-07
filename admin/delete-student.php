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
    <title>Delete Student - Unique Academy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            --dark: #1f2937;
            --light: #f8fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            
            min-height: 100vh;
           
        }

        .delete-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            max-width: 1200px;
            margin: 0 auto;
        }

        .page-title {
            text-align: center;
            color: var(--primary);
            margin-bottom: 30px;
            font-size: 2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Filters Section */
        .filters-container {
            background: #f8fafc;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            border: 1px solid #e2e8f0;
        }

        .filter-row {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 20px;
            align-items: end;
        }

        .filter-group {
            margin-bottom: 0;
        }

        .filter-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .search-container {
            display: flex;
            gap: 10px;
        }

        .search-container .form-control {
            flex: 1;
        }

        /* Button Styles */
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-success:hover {
            background: #0da271;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }

        /* Loading and Messages */
        .loading-message, .no-data-message {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
            font-size: 1.1rem;
            background: white;
            border-radius: 12px;
            border: 2px dashed #e2e8f0;
        }

        .loading-message i, .no-data-message i {
            font-size: 3rem;
            margin-bottom: 20px;
            color: var(--primary);
        }

        .no-data-message h3 {
            color: var(--dark);
            margin-bottom: 10px;
        }

        /* Students Grid */
        .students-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .student-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
        }

        .student-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .student-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f5f9;
        }

        .student-photo {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            object-fit: cover;
            border: 3px solid #e2e8f0;
        }

        .photo-placeholder {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            border: 3px dashed #cbd5e0;
        }

        .student-info {
            flex: 1;
        }

        .student-name {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .student-id {
            font-size: 0.9rem;
            color: #6b7280;
            font-weight: 600;
        }

        .student-details {
            margin-bottom: 20px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 8px 0;
            border-bottom: 1px solid #f8fafc;
        }

        .detail-label {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.9rem;
        }

        .detail-value {
            color: #6b7280;
            font-size: 0.9rem;
            text-align: right;
        }

        .student-actions {
            display: flex;
            gap: 10px;
        }

        .btn-delete {
            flex: 1;
            background: var(--danger);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-delete:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        /* Message Styles */
        .message {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
            animation: slideIn 0.3s ease;
        }

        .success-message {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .error-message {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            max-width: 500px;
            width: 90%;
            text-align: center;
        }

        .modal-icon {
            font-size: 4rem;
            color: var(--danger);
            margin-bottom: 20px;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 15px;
        }

        .modal-text {
            color: #6b7280;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .modal-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .filter-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .students-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .delete-container {
                padding: 20px;
            }
            
            .filters-container {
                padding: 20px;
            }
            
            .students-grid {
                grid-template-columns: 1fr;
            }
            
            .student-header {
                flex-direction: column;
                text-align: center;
            }
            
            .modal-actions {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .delete-container {
                padding: 15px;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .btn {
                padding: 10px 15px;
                font-size: 0.9rem;
            }
        }

        /* Custom select arrow */
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
            padding-right: 45px;
        }
    </style>
</head>
<body>
    <div class="delete-container">
        <h2 class="page-title">Delete Student</h2>
        
        <!-- Filters Section -->
        <div class="filters-container">
            <div class="filter-row">
                <div class="filter-group">
                    <label for="class_filter">Select Class *</label>
                    <select id="class_filter" name="class_filter" class="form-control" required>
                        <option value="">Select Class</option>
                        <option value="9">9th Grade</option>
                        <option value="10">10th Grade</option>
                        <option value="11">11th Grade</option>
                        <option value="12">12th Grade</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="gender_filter">Select Gender</label>
                    <select id="gender_filter" name="gender_filter" class="form-control">
                        <option value="">All Genders</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label>&nbsp;</label>
                    <div class="search-container">
                        <input type="text" id="search_input" class="form-control" placeholder="Search by name or ID...">
                        <button type="button" class="btn btn-primary" id="loadStudents">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages Container -->
        <div id="messageContainer"></div>

        <!-- Loading State -->
        <div id="loadingStudents" class="loading-message" style="display: none;">
            <i class="fas fa-spinner fa-spin"></i> Loading students...
        </div>

        <!-- No Students Message -->
        <div id="noStudents" class="no-data-message" style="display: none;">
            <i class="fas fa-users"></i>
            <h3>No Students Found</h3>
            <p>No students found for the selected criteria.</p>
        </div>

        <!-- Students Grid -->
        <div id="studentsGrid" class="students-grid" style="display: none;">
            <!-- Students cards will be loaded here -->
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3 class="modal-title">Confirm Deletion</h3>
            <p class="modal-text" id="modalText">
                Are you sure you want to delete this student? This action cannot be undone and all student data will be permanently lost.
            </p>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" id="cancelDelete">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger" id="confirmDelete">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            let currentStudents = [];
            let studentToDelete = null;

            // Load students when button clicked
            $('#loadStudents').on('click', function() {
                const classFilter = $('#class_filter').val();
                const genderFilter = $('#gender_filter').val();
                const searchQuery = $('#search_input').val().trim();

                if (!classFilter) {
                    showMessage('error', 'Please select a class first!');
                    return;
                }

                loadStudents(classFilter, genderFilter, searchQuery);
            });

            // Also load on Enter key in search
            $('#search_input').on('keypress', function(e) {
                if (e.which === 13) {
                    $('#loadStudents').click();
                }
            });

            // Load students function
            function loadStudents(className, gender = '', search = '') {
                $('#loadingStudents').show();
                $('#noStudents').hide();
                $('#studentsGrid').hide();
                $('#messageContainer').empty();

                $.ajax({
                    url: 'php/get-students-by-class-gender.php',
                    type: 'POST',
                    data: { 
                        class: className,
                        gender: gender,
                        search: search
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#loadingStudents').hide();
                        
                        if (response.success) {
                            currentStudents = response.data;
                            displayStudents(currentStudents);
                            
                            if (currentStudents.length > 0) {
                                $('#studentsGrid').show();
                                $('#noStudents').hide();
                                showMessage('success', `Found ${currentStudents.length} students for the selected criteria.`);
                            } else {
                                $('#studentsGrid').hide();
                                $('#noStudents').show();
                                showMessage('info', 'No students found for the selected criteria.');
                            }
                        } else {
                            showMessage('error', response.message || 'Failed to load students');
                            $('#studentsGrid').hide();
                            $('#noStudents').show();
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#loadingStudents').hide();
                        showMessage('error', 'Error loading students: ' + error);
                        $('#studentsGrid').hide();
                        $('#noStudents').show();
                        console.error('Error:', error);
                    }
                });
            }

            // Display students in grid
            function displayStudents(students) {
                const studentsGrid = $('#studentsGrid');
                studentsGrid.empty();

                students.forEach((student) => {
                    // Handle photo display
                    let photoHtml = '';
                    if (student.photo_path && student.photo_path.trim() !== '') {
                        let cleanPath = student.photo_path;
                        if (cleanPath.startsWith('../')) {
                            cleanPath = cleanPath.substring(3);
                        }
                        photoHtml = `
                            <img src="${cleanPath}" class="student-photo" alt="${student.student_name}" 
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="photo-placeholder" style="display: none;">
                                <i class="fas fa-user"></i>
                            </div>
                        `;
                    } else {
                        photoHtml = `
                            <div class="photo-placeholder">
                                <i class="fas fa-user"></i>
                            </div>
                        `;
                    }

                    const studentCard = `
                        <div class="student-card" data-student-id="${student.student_id}">
                            <div class="student-header">
                                ${photoHtml}
                                <div class="student-info">
                                    <div class="student-name">${student.student_name}</div>
                                    <div class="student-id">${student.student_id}</div>
                                </div>
                            </div>
                            
                            <div class="student-details">
                                <div class="detail-row">
                                    <span class="detail-label">Father Name:</span>
                                    <span class="detail-value">${student.father_name}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Gender:</span>
                                    <span class="detail-value">${student.gender}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Class:</span>
                                    <span class="detail-value">${student.class}th Grade</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Group:</span>
                                    <span class="detail-value">${student.group_name}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Subjects:</span>
                                    <span class="detail-value">${student.subject_combination}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Email:</span>
                                    <span class="detail-value">${student.email}</span>
                                </div>
                            </div>
                            
                            <div class="student-actions">
                                <button type="button" class="btn-delete" onclick="openDeleteModal('${student.student_id}', '${student.student_name}')">
                                    <i class="fas fa-trash"></i> Delete Student
                                </button>
                            </div>
                        </div>
                    `;
                    studentsGrid.append(studentCard);
                });
            }

            // Open delete confirmation modal
            window.openDeleteModal = function(studentId, studentName) {
                studentToDelete = studentId;
                $('#modalText').html(`
                    Are you sure you want to delete <strong>${studentName}</strong> (ID: ${studentId})? 
                    <br><br>
                    This action cannot be undone and all student data will be permanently lost.
                `);
                $('#deleteModal').fadeIn();
            };

            // Close modal
            $('#cancelDelete').on('click', function() {
                $('#deleteModal').fadeOut();
                studentToDelete = null;
            });

            // Confirm delete
            $('#confirmDelete').on('click', function() {
                if (studentToDelete) {
                    deleteStudent(studentToDelete);
                }
            });

            // Delete student function
            function deleteStudent(studentId) {
                $('#confirmDelete').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Deleting...');

                $.ajax({
                    url: 'php/process-delete-student.php',
                    type: 'POST',
                    data: { student_id: studentId },
                    dataType: 'json',
                    success: function(response) {
                        $('#confirmDelete').prop('disabled', false).html('<i class="fas fa-trash"></i> Delete');
                        
                        if (response.success) {
                            $('#deleteModal').fadeOut();
                            showMessage('success', response.message || 'Student deleted successfully!');
                            
                            // Reload students list
                            const classFilter = $('#class_filter').val();
                            const genderFilter = $('#gender_filter').val();
                            const searchQuery = $('#search_input').val().trim();
                            loadStudents(classFilter, genderFilter, searchQuery);
                        } else {
                            showMessage('error', response.message || 'Failed to delete student');
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#confirmDelete').prop('disabled', false).html('<i class="fas fa-trash"></i> Delete');
                        showMessage('error', 'Error deleting student: ' + error);
                        console.error('Error:', error);
                    }
                });
            }

            // Show message function
            function showMessage(type, message) {
                const icon = type === 'success' ? 'fa-check-circle' : 
                            type === 'error' ? 'fa-exclamation-triangle' : 
                            'fa-info-circle';
                
                const messageClass = type === 'success' ? 'success-message' : 
                                   type === 'error' ? 'error-message' : 
                                   'info-message';
                
                // Remove existing messages
                $('#messageContainer').empty();
                
                // Add new message
                $('#messageContainer').html(`
                    <div class="message ${messageClass}">
                        <i class="fas ${icon}"></i> ${message}
                    </div>
                `);
                
                // Auto remove success/info messages after 5 seconds
                if (type !== 'error') {
                    setTimeout(() => {
                        $('#messageContainer').fadeOut(300, function() {
                            $(this).empty().show();
                        });
                    }, 5000);
                }
            }
        });
    </script>
</body>
</html>