<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location: ./index.php");
}
?>

<div class="form-container">
    <h2 class="page-title">Add New Student</h2>
    
    <form id="addStudentForm" method="POST" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group">
                <label for="student_name">Student Name *</label>
                <input type="text" id="student_name" name="student_name" class="form-control" placeholder="Enter full name" required>
            </div>

             <div class="form-row">
            <div class="form-group">
                <label for="student_id">Roll No *</label>
                <input type="text" id="student_id" name="student_id" class="form-control" placeholder="Enter Roll No" required>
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
                   <option value="ARTS | NM">ARTS | NM</option>
            </select>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Enter email address" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password *</label>
                <div class="password-container">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
                   
                </div>
                <small class="form-text">Password must be at least 6 characters long</small>
            </div>
        </div>

        <div class="form-group">
            <label for="student_photo">Student Photo *</label>
            <div class="file-upload-container">
                <input type="file" id="student_photo" name="student_photo" class="file-input" accept="image/*" required>
                <label for="student_photo" class="file-upload-label">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span class="file-text">Choose Student Photo</span>
                </label>
                <div class="file-preview" id="filePreview"></div>
            </div>
            <small class="form-text">Accepted formats: JPG, JPEG, PNG. Max size: 2MB</small>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Add Student
            </button>
            <button type="reset" class="btn btn-secondary">
                <i class="fas fa-redo"></i> Reset Form
            </button>
        </div>
    </form>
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
    padding: 20px;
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
    font-size: 1.5rem;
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

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 30px;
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
    
    .form-actions {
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

    $('#addStudentForm').on('submit', function(e) {
        e.preventDefault();
        
        // Basic validation
        const password = $('#password').val();
        if (password.length < 6) {
            showMessage('error', 'Password must be at least 6 characters long');
            return;
        }

        // Check if file is selected
        const photoFile = $('#student_photo')[0].files[0];
        if (!photoFile) {
            showMessage('error', 'Please select a student photo');
            return;
        }

        // Show loading state
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        submitBtn.addClass('btn-loading');
        submitBtn.prop('disabled', true);

        // Create FormData object for file upload
        const formData = new FormData(this);

        $.ajax({
            url: './php/process-add-student.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.trim() === 'success') {
                    showMessage('success', 'Student added successfully!');
                    $('#addStudentForm')[0].reset();
                    $('#filePreview').html('');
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

    // Auto-generate email based on name
    $('#student_id').on('blur', function() {
        const name = $(this).val().toLowerCase().replace(/\s+/g, '.');
        if (name && !$('#email').val()) {
            $('#email').val(name + '@uniqueacademy.com');
        }
    });

    // Auto-generate password
    $('#generatePassword').on('click', function() {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%';
        let password = '';
        for (let i = 0; i < 10; i++) {
            password += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        $('#password').val(password);
        
        // Show password strength
        showMessage('success', 'Strong password generated!');
    });

    // Show message function
    function showMessage(type, message) {
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
        const messageClass = type === 'success' ? 'success-message' : 'error-message';
        
        // Remove existing messages
        $('.success-message, .error-message').remove();
        
        // Add new message
        $('#addStudentForm').before(`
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

    // Class change handler for subject combinations
    $('#class').on('change', function() {
        const selectedClass = $(this).val();
        const subjectSelect = $('#subject_combination');
        
        // Clear existing options except first
        subjectSelect.find('option:not(:first)').remove();
        
        if (selectedClass === '9' || selectedClass === '10') {
            // For 9th and 10th grade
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
            // For 11th and 12th grade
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
    });
});
</script>