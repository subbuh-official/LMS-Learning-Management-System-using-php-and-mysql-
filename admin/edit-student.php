<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location: ./index.php");
}
?>

<div class="form-container">
    <h2 class="page-title">Edit Student</h2>
    
    <!-- Step 1: Select Class -->
    <div id="step1" class="step active">
        <div class="step-header">
            <span class="step-number">1</span>
            <h3>Select Class</h3>
        </div>
        <div class="form-group">
            <label for="class_select">Select Class *</label>
            <select id="class_select" name="class_select" class="form-control" required>
                <option value="">Select Class</option>
                <option value="9">9th Grade</option>
                <option value="10">10th Grade</option>
                <option value="11">11th Grade</option>
                <option value="12">12th Grade</option>
            </select>
        </div>
        <div class="step-actions">
            <button type="button" class="btn btn-primary" id="nextToStep2" disabled>
                <i class="fas fa-arrow-right"></i> Next
            </button>
        </div>
    </div>

    <!-- Step 2: Select Student -->
    <div id="step2" class="step">
        <div class="step-header">
            <span class="step-number">2</span>
            <h3>Select Student</h3>
        </div>
        <div id="loadingStudents" class="loading-message">
            <i class="fas fa-spinner fa-spin"></i> Loading students...
        </div>
        <div id="studentsList" class="students-list" style="display: none;">
            <div class="form-group">
                <label for="student_select">Select Student *</label>
                <select id="student_select" name="student_select" class="form-control" required>
                    <option value="">Select Student</option>
                </select>
            </div>
        </div>
        <div class="step-actions">
            <button type="button" class="btn btn-secondary" id="backToStep1">
                <i class="fas fa-arrow-left"></i> Back
            </button>
            <button type="button" class="btn btn-primary" id="nextToStep3" disabled>
                <i class="fas fa-arrow-right"></i> Next
            </button>
        </div>
    </div>

    <!-- Step 3: Edit Student Details -->
    <div id="step3" class="step">
        <div class="step-header">
            <span class="step-number">3</span>
            <h3>Edit Student Details</h3>
        </div>
        <div id="loadingStudentData" class="loading-message">
            <i class="fas fa-spinner fa-spin"></i> Loading student data...
        </div>
        
        <form id="editStudentForm" method="POST" enctype="multipart/form-data" style="display: none;">
            <input type="hidden" id="student_id" name="student_id">
            <input type="hidden" id="existing_photo" name="existing_photo">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="student_name">Student Name *</label>
                    <input type="text" id="student_name" name="student_name" class="form-control" placeholder="Enter full name" required>
                </div>
                
                <div class="form-group">
                    <label for="father_name">Father Name *</label>
                    <input type="text" id="father_name" name="father_name" class="form-control" placeholder="Enter father's name" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="gender">Gender *</label>
                    <select id="gender" name="gender" class="form-control" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="religion">Religion *</label>
                    <select id="religion" name="religion" class="form-control" required>
                        <option value="">Select Religion</option>
                        <option value="Islam">Islam</option>
                        <option value="Christianity">Christianity</option>
                        <option value="Hinduism">Hinduism</option>
                        <option value="Sikhism">Sikhism</option>
                        <option value="Buddhism">Buddhism</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="class">Class *</label>
                    <select id="class" name="class" class="form-control" required>
                        <option value="">Select Class</option>
                        <option value="9">9th Grade</option>
                        <option value="10">10th Grade</option>
                        <option value="11">11th Grade</option>
                        <option value="12">12th Grade</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="group">Group *</label>
                    <select id="group" name="group" class="form-control" required>
                        <option value="">Select Group</option>
                        <option value="Science">Science</option>
                        <option value="Arts">Arts</option>
                        <option value="Commerce">Commerce</option>
                        <option value="Computer Science">Computer Science</option>
                        <option value="Medical">Medical</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="subject_combination">Subject Combination *</label>
                <select id="subject_combination" name="subject_combination" class="form-control" required>
                    <option value="">Select Subject Combination</option>
                    <!-- Options will be populated dynamically -->
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter email address" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-container">
                        <input type="password" id="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
                        <button type="button" class="btn-generate" id="generatePassword">
                            <i class="fas fa-key"></i> Generate
                        </button>
                    </div>
                    <small class="form-text">Leave blank to keep current password</small>
                </div>
            </div>

            <div class="form-group">
                <label for="student_photo">Student Photo</label>
                <div class="current-photo" id="currentPhotoContainer">
                    <!-- Current photo will be displayed here -->
                </div>
                <div class="file-upload-container">
                    <input type="file" id="student_photo" name="student_photo" class="file-input" accept="image/*">
                    <label for="student_photo" class="file-upload-label">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span class="file-text">Change Photo (Optional)</span>
                    </label>
                    <div class="file-preview" id="filePreview"></div>
                </div>
                <small class="form-text">Accepted formats: JPG, JPEG, PNG. Max size: 2MB</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Student
                </button>
                <button type="button" class="btn btn-secondary" id="backToStep2">
                    <i class="fas fa-arrow-left"></i> Back
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.form-container {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    max-width: 800px;
    margin: 0 auto;
}

.page-title {
    text-align: center;
    color: var(--primary);
    margin-bottom: 30px;
    font-size: 2rem;
    font-weight: 700;
}

/* Step Styles */
.step {
    display: none;
}

.step.active {
    display: block;
    animation: fadeIn 0.5s ease;
}

.step-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e2e8f0;
}

.step-number {
    background: var(--primary);
    color: white;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 1.1rem;
}

.step-header h3 {
    margin: 0;
    color: var(--dark);
    font-size: 1.3rem;
}

.step-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e2e8f0;
}

.loading-message {
    text-align: center;
    padding: 40px;
    color: var(--primary);
    font-size: 1.1rem;
}

.loading-message i {
    font-size: 2rem;
    margin-bottom: 15px;
}

.students-list {
    margin-bottom: 20px;
}

/* Form Styles */
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--dark);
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
    transform: translateY(-1px);
}

.password-container {
    position: relative;
    display: flex;
    gap: 10px;
}

.password-container .form-control {
    flex: 1;
}

.btn-generate {
    background: var(--success);
    color: white;
    border: none;
    padding: 12px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.btn-generate:hover {
    background: #0da271;
    transform: translateY(-1px);
}

/* Current Photo Styles */
.current-photo {
    margin-bottom: 15px;
    text-align: center;
}

.current-photo p {
    font-weight: 600;
    margin-bottom: 10px;
    color: var(--dark);
}

.current-photo-img {
    max-width: 150px;
    max-height: 150px;
    border-radius: 8px;
    border: 2px solid #e2e8f0;
    padding: 5px;
    background: white;
}

/* File Upload Styles */
.file-upload-container {
    position: relative;
}

.file-input {
    position: absolute;
    left: -9999px;
    opacity: 0;
}

.file-upload-label {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 15px;
    border: 2px dashed #cbd5e0;
    border-radius: 8px;
    background: #f8fafc;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
}

.file-upload-label:hover {
    border-color: var(--primary);
    background: #f0f4ff;
}

.file-upload-label i {
    font-size: 1.2rem;
    color: var(--primary);
}

.file-text {
    font-weight: 500;
    color: var(--dark);
}

.file-preview {
    margin-top: 15px;
    text-align: center;
}

.preview-image {
    max-width: 200px;
    max-height: 200px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.file-info {
    margin-top: 10px;
    font-size: 0.9rem;
    color: #6b7280;
}

.form-text {
    display: block;
    margin-top: 5px;
    font-size: 0.85rem;
    color: #6b7280;
}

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

.btn-secondary {
    background: #6b7280;
    color: white;
}

.btn-secondary:hover {
    background: #4b5563;
    transform: translateY(-2px);
}

.success-message {
    background: #d1fae5;
    color: #065f46;
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    border-left: 4px solid #10b981;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideIn 0.3s ease;
}

.error-message {
    background: #fee2e2;
    color: #991b1b;
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    border-left: 4px solid #ef4444;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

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

/* Responsive Design */
@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .form-container {
        padding: 20px;
        margin: 0 10px;
    }
    
    .step-actions {
        flex-direction: column;
    }
    
    .password-container {
        flex-direction: column;
    }
    
    .btn-generate {
        width: 100%;
        justify-content: center;
    }
}

/* Loading state */
.btn-loading {
    position: relative;
    color: transparent;
}

.btn-loading::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    top: 50%;
    left: 50%;
    margin-left: -10px;
    margin-top: -10px;
    border: 2px solid #ffffff;
    border-radius: 50%;
    border-top-color: transparent;
    animation: spin 1s ease-in-out infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
</style>

<script>
$(document).ready(function() {
    let selectedClass = '';
    let selectedStudentId = '';

    // Step 1: Class Selection
    $('#class_select').on('change', function() {
        selectedClass = $(this).val();
        $('#nextToStep2').prop('disabled', !selectedClass);
    });

    // Next to Step 2
    $('#nextToStep2').on('click', function() {
        loadStudentsByClass(selectedClass);
        showStep(2);
    });

    // Back to Step 1
    $('#backToStep1').on('click', function() {
        showStep(1);
    });

    // Step 2: Student Selection
    $('#student_select').on('change', function() {
        selectedStudentId = $(this).val();
        $('#nextToStep3').prop('disabled', !selectedStudentId);
    });

    // Next to Step 3
    $('#nextToStep3').on('click', function() {
        loadStudentData(selectedStudentId);
        showStep(3);
    });

    // Back to Step 2
    $('#backToStep2').on('click', function() {
        showStep(2);
    });

    // Load students by class - FIXED URL
    function loadStudentsByClass(className) {
        $('#loadingStudents').show();
        $('#studentsList').hide();
        $('#student_select').html('<option value="">Select Student</option>');
        $('#nextToStep3').prop('disabled', true);

        $.ajax({
            url: './get-students-by-class.php', // FIXED URL PATH
            type: 'POST',
            data: { class: className },
            dataType: 'json',
            success: function(response) {
                $('#loadingStudents').hide();
                if (response.success) {
                    const students = response.data;
                    if (students.length > 0) {
                        students.forEach(student => {
                            $('#student_select').append(`
                                <option value="${student.student_id}">
                                    ${student.student_name} - ${student.father_name}
                                </option>
                            `);
                        });
                        $('#studentsList').show();
                    } else {
                        showMessage('error', 'No students found in this class!');
                    }
                } else {
                    showMessage('error', response.message || 'Failed to load students');
                }
            },
            error: function(xhr, status, error) {
                $('#loadingStudents').hide();
                console.error('AJAX Error:', error);
                console.error('Status:', status);
                console.error('Response:', xhr.responseText);
                showMessage('error', 'Error loading students. Please check console for details.');
            }
        });
    }

    // Load student data for editing
    function loadStudentData(studentId) {
        $('#loadingStudentData').show();
        $('#editStudentForm').hide();

        $.ajax({
            url: './php/get-student-data.php',
            type: 'POST',
            data: { student_id: studentId },
            dataType: 'json',
            success: function(response) {
                $('#loadingStudentData').hide();
                if (response.success) {
                    const student = response.data;
                    populateForm(student);
                    $('#editStudentForm').show();
                } else {
                    showMessage('error', response.message || 'Failed to load student data');
                }
            },
            error: function(xhr, status, error) {
                $('#loadingStudentData').hide();
                console.error('Error loading student data:', error);
                showMessage('error', 'Error loading student data: ' + error);
            }
        });
    }

    // Populate form with student data - FIXED PHOTO DISPLAY
    function populateForm(student) {
        $('#student_id').val(student.student_id);
        $('#student_name').val(student.student_name);
        $('#father_name').val(student.father_name);
        $('#gender').val(student.gender);
        $('#religion').val(student.religion);
        $('#class').val(student.class);
        $('#group').val(student.group_name);
        $('#subject_combination').val(student.subject_combination);
        $('#email').val(student.email);
        $('#existing_photo').val(student.photo_path);
        
        // Set current photo - FIXED
        const currentPhotoContainer = $('#currentPhotoContainer');
        currentPhotoContainer.empty();
        
        if (student.photo_path && student.photo_path.trim() !== '') {
            let cleanPath = student.photo_path;
            // Remove ../ if present
            if (cleanPath.startsWith('../')) {
                cleanPath = cleanPath.substring(3);
            }
            
            currentPhotoContainer.html(`
                <p>Current Photo:</p>
                <img src="${cleanPath}" class="current-photo-img" alt="${student.student_name}" 
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <div style="display: none; padding: 10px; background: #f8fafc; border-radius: 8px; text-align: center;">
                    <i class="fas fa-user"></i>
                    <p style="margin: 5px 0 0 0; color: #64748b;">Photo not available</p>
                </div>
            `);
        } else {
            currentPhotoContainer.html(`
                <div style="padding: 20px; background: #f8fafc; border-radius: 8px; text-align: center;">
                    <i class="fas fa-user fa-3x" style="color: #94a3b8;"></i>
                    <p style="margin: 10px 0 0 0; color: #64748b; font-weight: 600;">No photo available</p>
                </div>
            `);
        }
        
        // Update subject combinations based on class
        updateSubjectCombinations(student.class);
    }

    // Show/hide steps
    function showStep(stepNumber) {
        $('.step').removeClass('active');
        $(`#step${stepNumber}`).addClass('active');
    }

    // File upload preview
    $('#student_photo').on('change', function(e) {
        const file = e.target.files[0];
        const preview = $('#filePreview');
        
        if (file) {
            // Check file type
            if (!file.type.match('image.*')) {
                showMessage('error', 'Please select an image file (JPG, JPEG, PNG)');
                $(this).val('');
                preview.html('');
                return;
            }
            
            // Check file size (2MB)
            if (file.size > 2 * 1024 * 1024) {
                showMessage('error', 'File size must be less than 2MB');
                $(this).val('');
                preview.html('');
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.html(`
                    <img src="${e.target.result}" class="preview-image" alt="Preview">
                    <div class="file-info">
                        <strong>${file.name}</strong> (${(file.size / 1024).toFixed(2)} KB)
                    </div>
                `);
            };
            reader.readAsDataURL(file);
        } else {
            preview.html('');
        }
    });

    // Form submission
    $('#editStudentForm').on('submit', function(e) {
        e.preventDefault();
        
        // Show loading state
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        submitBtn.addClass('btn-loading');
        submitBtn.prop('disabled', true);

        // Create FormData object for file upload
        const formData = new FormData(this);

        $.ajax({
            url: './php/process-edit-student.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.trim() === 'success') {
                    showMessage('success', 'Student updated successfully!');
                    // Reload student data to show updated photo
                    setTimeout(() => {
                        loadStudentData(selectedStudentId);
                    }, 1000);
                } else {
                    showMessage('error', response);
                }
            },
            error: function(xhr, status, error) {
                showMessage('error', 'Error: ' + error);
            },
            complete: function() {
                submitBtn.removeClass('btn-loading');
                submitBtn.html(originalText);
                submitBtn.prop('disabled', false);
            }
        });
    });

    // Auto-generate password
    $('#generatePassword').on('click', function() {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%';
        let password = '';
        for (let i = 0; i < 10; i++) {
            password += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        $('#password').val(password);
        showMessage('success', 'New password generated!');
    });

    // Update subject combinations based on class
    function updateSubjectCombinations(selectedClass) {
        const subjectSelect = $('#subject_combination');
        
        // Clear existing options except first
        subjectSelect.find('option:not(:first)').remove();
        
        if (selectedClass === '9' || selectedClass === '10') {
            subjectSelect.append(`
                <option value="CS | M">CS | M</option>
                <option value="CS | NM">CS | M</option>
                <option value="Bio | M">Bio | M</option>
                <option value="Bio | NM">Bio | NM</option>
                <option value="ARTS(edu) | M">ARTS(edu) | M</option>
                <option value="ARTS(edu) | NM">ARTS(edu) | NM</option>
                <option value="ARTS(edu + cs) | M">ARTS(edu + cs) | M</option>
                <option value="ARTS(edu + cs) | NM">ARTS(edu + cs) | NM</option>
                <option value="ARTS(cs) | M">ARTS(cs) | M</option>
                 <option value="ARTS(cs) | NM">ARTS(cs) | NM</option>
                  <option value="ARTS | M">ARTS | M</option>
                   <option value="ARTS | NM">ARTS | NM</option>`);
        } else if (selectedClass === '11' || selectedClass === '12') {
            subjectSelect.append(`
               <option value="FSC | pre engineering">FSC | pre engineering</option>
                <option value="FSC | pre medical">FSC | pre medical</option>
                <option value="ICS | stats">ICS | stats</option>
                <option value="ICS | physics">ICS | physics</option>
                <option value="FA | simple">FA | simple</option>
                <option value="FA | it">FA | it</option>
                <option value="ICOM">ICOM</option>
            `);
        }
    }

    // Class change handler in edit form
    $('#class').on('change', function() {
        updateSubjectCombinations($(this).val());
    });

    // Show message function
    function showMessage(type, message) {
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
        const messageClass = type === 'success' ? 'success-message' : 'error-message';
        
        // Remove existing messages
        $('.success-message, .error-message').remove();
        
        // Add new message at the top of form container
        $('.form-container').prepend(`
            <div class="${messageClass}">
                <i class="fas ${icon}"></i> ${message}
            </div>
        `);
        
        // Remove message after 5 seconds
        setTimeout(() => {
            $('.success-message, .error-message').fadeOut(300, function() {
                $(this).remove();
            });
        }, 5000);
    }
});
</script>