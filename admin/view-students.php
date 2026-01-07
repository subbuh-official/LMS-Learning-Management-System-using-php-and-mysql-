<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location: ./index.php");
}
?>

<div class="view-students-container">
    <h2 class="page-title">View Students</h2>
    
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
                <button type="button" class="btn btn-primary" id="loadStudents">
                    <i class="fas fa-search"></i> Load Students
                </button>
            </div>
        </div>
    </div>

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

    <!-- Students Table -->
    <div id="studentsTableContainer" class="table-container" style="display: none;">
        <div class="table-header">
            <h3 id="tableTitle">Students List</h3>
            <div class="table-actions">
                <button type="button" class="btn btn-success" id="exportExcel">
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>
                <button type="button" class="btn btn-info" id="openPrintView">
                    <i class="fas fa-print"></i> Print View
                </button>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="students-table" id="studentsTable">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Father Name</th>
                        <th>Gender</th>
                        <th>Password</th>
                        <th>Group</th>
                        <th>Subjects</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody id="studentsTableBody">
                    <!-- Students data will be loaded here -->
                </tbody>
            </table>
        </div>
        
        <div class="table-footer">
            <div class="total-count">
                Total Students: <span id="totalStudents">0</span>
            </div>
        </div>
    </div>
</div>

<style>
.view-students-container {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    margin: 0 auto;
}

.page-title {
    text-align: center;
    color: var(--primary);
    margin-bottom: 30px;
    font-size: 2rem;
    font-weight: 700;
}

/* Filters Styles */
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
    white-space: nowrap;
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

.btn-success {
    background: var(--success);
    color: white;
}

.btn-success:hover {
    background: #0da271;
    transform: translateY(-2px);
}

.btn-info {
    background: var(--primary);
    color: white;
}

.btn-info:hover {
    background: #5a6fd8;
    transform: translateY(-2px);
}

/* Loading and No Data Messages */
.loading-message, .no-data-message {
    text-align: center;
    padding: 60px 20px;
    color: #6b7280;
    font-size: 1.1rem;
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

/* Table Styles */
.table-container {
    margin-top: 20px;
}

.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e2e8f0;
}

.table-header h3 {
    color: var(--dark);
    margin: 0;
    font-size: 1.4rem;
}

.table-actions {
    display: flex;
    gap: 10px;
}

.table-responsive {
    overflow-x: auto;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
}

.students-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

.students-table th {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: white;
    padding: 15px 12px;
    text-align: left;
    font-weight: 600;
    font-size: 0.9rem;
    border: none;
}

.students-table th:first-child {
    border-top-left-radius: 10px;
}

.students-table th:last-child {
    border-top-right-radius: 10px;
}

.students-table td {
    padding: 12px;
    border-bottom: 1px solid #e2e8f0;
    vertical-align: middle;
}

.students-table tr:hover {
    background: #f8fafc;
}

.students-table tr:last-child td {
    border-bottom: none;
}

/* Student Photo in Table */
.student-photo {
    width: 50px;
    height: 50px;
    border-radius: 8px;
    border: 2px solid #e2e8f0;
}

.photo-placeholder {
    width: 50px;
    height: 50px;
    border-radius: 8px;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    border: 2px dashed #cbd5e0;
}

/* Table Footer */
.table-footer {
    margin-top: 20px;
    padding: 15px;
    background: #f8fafc;
    border-radius: 8px;
    text-align: center;
}

.total-count {
    font-weight: 600;
    color: var(--dark);
    font-size: 1rem;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .filter-row {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .table-header {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
    
    .table-actions {
        width: 100%;
        justify-content: flex-start;
    }
}

@media (max-width: 768px) {
    .view-students-container {
        padding: 20px;
    }
    
    .filters-container {
        padding: 20px;
    }
    
    .table-responsive {
        font-size: 0.9rem;
    }
    
    .students-table th,
    .students-table td {
        padding: 8px 6px;
    }
    
    .btn {
        padding: 10px 15px;
        font-size: 0.9rem;
    }
}

@media (max-width: 480px) {
    .students-table {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    }
}
</style>

<script>
$(document).ready(function() {
    let currentStudents = [];

    // Load students when button clicked
    $('#loadStudents').on('click', function() {
        const classFilter = $('#class_filter').val();
        const genderFilter = $('#gender_filter').val();

        if (!classFilter) {
            showMessage('error', 'Please select a class first!');
            return;
        }

        loadStudents(classFilter, genderFilter);
    });

    // Load students function
    function loadStudents(className, gender = '') {
        $('#loadingStudents').show();
        $('#noStudents').hide();
        $('#studentsTableContainer').hide();

        $.ajax({
            url: './php/get-students-by-class-gender.php',
            type: 'POST',
            data: { 
                class: className,
                gender: gender
            },
            dataType: 'json',
            success: function(response) {
                $('#loadingStudents').hide();
                
                if (response.success) {
                    currentStudents = response.data;
                    displayStudents(currentStudents);
                    
                    if (currentStudents.length > 0) {
                        $('#studentsTableContainer').show();
                        $('#noStudents').hide();
                    } else {
                        $('#studentsTableContainer').hide();
                        $('#noStudents').show();
                    }
                } else {
                    showMessage('error', response.message || 'Failed to load students');
                    $('#studentsTableContainer').hide();
                    $('#noStudents').show();
                }
            },
            error: function(xhr, status, error) {
                $('#loadingStudents').hide();
                showMessage('error', 'Error loading students: ' + error);
                $('#studentsTableContainer').hide();
                $('#noStudents').show();
            }
        });
    }

    // Display students in table
    function displayStudents(students) {
        const tableBody = $('#studentsTableBody');
        tableBody.empty();

        students.forEach((student, index) => {
            // Better photo handling
            let photoHtml = '';
            if (student.photo_path && student.photo_path.trim() !== '') {
                // Clean path for display
                let cleanPath = student.photo_path;
                // Remove ../ if present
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

            const row = `
                <tr>
                    <td style="text-align: center;">${photoHtml}</td>
                    <td><strong>${student.student_id}</strong></td>
                    <td>${student.student_name}</td>
                    <td>${student.father_name}</td>
                    <td>
                        <span class="gender-badge ${student.gender.toLowerCase()}">
                            ${student.gender}
                        </span>
                    </td>
                    <td>${student.password}</td>
                    <td>${student.group_name}</td>
                    <td>
                        <span class="subjects" title="${student.subject_combination}">
                            ${truncateText(student.subject_combination, 30)}
                        </span>
                    </td>
                    <td>${student.email}</td>
                </tr>
            `;
            tableBody.append(row);
        });

        // Update total count
        $('#totalStudents').text(students.length);
        
        // Update table title
        const classFilter = $('#class_filter').val();
        const genderFilter = $('#gender_filter').val();
        let title = `Students - Class ${classFilter}th`;
        if (genderFilter) {
            title += ` (${genderFilter})`;
        }
        $('#tableTitle').text(title);
    }

    // Open print view in new tab - UPDATED WITH CARD STYLE
    $('#openPrintView').on('click', function() {
        if (currentStudents.length === 0) {
            showMessage('error', 'No students to print!');
            return;
        }

        const classFilter = $('#class_filter').val();
        const genderFilter = $('#gender_filter').val();
        
        const printWindow = window.open('', '_blank');
        const printContent = generatePrintContent(currentStudents, classFilter, genderFilter);
        
        printWindow.document.write(printContent);
       
        printWindow.focus();
    });

    // Generate print content - UPDATED WITH CARD STYLE
    function generatePrintContent(students, className, gender) {
        const date = new Date().toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        const time = new Date().toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit'
        });

        let title = `Students List - Class ${className}th`;
        if (gender) {
            title += ` (${gender})`;
        }

        // Generate cards HTML for print
        let cardsHtml = '';
        students.forEach((student, index) => {
            // Handle photo for print
            let photoHtml = '';
            if (student.photo_path && student.photo_path.trim() !== '') {
                let cleanPath = student.photo_path;
                if (cleanPath.startsWith('../')) {
                    cleanPath = cleanPath.substring(3);
                }
                photoHtml = `
                    <div class="print-photo">
                        <img src="${cleanPath}" alt="${student.student_name}" 
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="print-photo-placeholder" style="display: none;">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                `;
            } else {
                photoHtml = `
                    <div class="print-photo-placeholder">
                        <i class="fas fa-user"></i>
                    </div>
                `;
            }

            cardsHtml += `
                <div class="print-student-card">
                    <div class="print-student-header">
                        ${photoHtml}
                        <div class="print-student-info">
                            <div class="print-student-name">${student.student_name}</div>
                            <div class="print-student-id">ID: ${student.student_id}</div>
                        </div>
                    </div>
                    
                    <div class="print-student-details">
                        <div class="print-detail-row">
                            <span class="print-detail-label">Father Name:</span>
                            <span class="print-detail-value">${student.father_name}</span>
                        </div>
                        <div class="print-detail-row">
                            <span class="print-detail-label">Gender:</span>
                            <span class="print-detail-value">${student.gender}</span>
                        </div>
                        <div class="print-detail-row">
                            <span class="print-detail-label">Class:</span>
                            <span class="print-detail-value">${student.class}th Grade</span>
                        </div>
                        <div class="print-detail-row">
                            <span class="print-detail-label">Group:</span>
                            <span class="print-detail-value">${student.group_name}</span>
                        </div>
                        <div class="print-detail-row">
                            <span class="print-detail-label">Password:</span>
                            <span class="print-detail-value">${student.password}</span>
                        </div>
                        <div class="print-detail-row">
                            <span class="print-detail-label">Subjects:</span>
                            <span class="print-detail-value">${student.subject_combination}</span>
                        </div>
                        <div class="print-detail-row">
                            <span class="print-detail-label">Email:</span>
                            <span class="print-detail-value">${student.email}</span>
                        </div>
                    </div>
                </div>
            `;
        });

        return `
            <!DOCTYPE html>
            <html>
            <head>
                <title>${title}</title>
                <style>
                    body { 
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                        margin: 15px; 
                        color: #333;
                        background: white;
                        font-size: 12px;
                    }
                    .print-header { 
                        text-align: center; 
                        margin-bottom: 20px;
                        border-bottom: 2px solid #000;
                        padding-bottom: 10px;
                    }
                    .print-header h1 { 
                        margin: 0 0 8px 0; 
                        color: #000;
                        font-size: 22px;
                        font-weight: bold;
                    }
                    .academy-name {
                        font-size: 14px;
                        color: #000;
                        font-weight: 600;
                        margin-bottom: 5px;
                    }
                    .print-info {
                        display: flex;
                        justify-content: space-between;
                        margin-top: 8px;
                        font-size: 11px;
                        color: #666;
                        flex-wrap: wrap;
                    }
                    .print-info div {
                        margin: 2px 0;
                    }
                    
                    /* Print Cards Styles */
                    .print-cards-container {
                        display: grid;
                        grid-template-columns: repeat(2, 1fr);
                        gap: 15px;
                        margin-top: 20px;
                    }
                    
                    .print-student-card {
                        background: White;
                        border: 1px solid #ddd;
                        border-radius: 8px;
                        color:white;
                        padding: 15px;
                        page-break-inside: avoid;
                        break-inside: avoid;
                        box-shadow:0px 0px 20px black;
                    }
                    
                    .print-student-header {
                        display: flex;
                        align-items: center;
                        gap: 12px;
                        margin-bottom: 12px;
                        padding-bottom: 10px;
                        border-bottom: 1px solid #eee;
                    }
                    
                    .print-photo {
                        width: 60px;
                        height: 60px;
                        border-radius: 6px;
                        overflow: hidden;
                    }
                    
                    .print-photo img {
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                    }
                    
                    .print-photo-placeholder {
                        width: 60px;
                        height: 60px;
                        border-radius: 6px;
                        background: #f5f5f5;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: #999;
                        border: 1px dashed #ccc;
                    }
                    
                    .print-student-info {
                        flex: 1;
                    }
                    
                    .print-student-name {
                        font-size: 14px;
                        font-weight: bold;
                        color: #000;
                        margin-bottom: 3px;
                    }
                    
                    .print-student-id {
                        font-size: 11px;
                        color: #666;
                        font-weight: 500;
                    }
                    
                    .print-student-details {
                        font-size: 11px;
                    }
                    
                    .print-detail-row {
                        display: flex;
                        justify-content: space-between;
                        margin-bottom: 5px;
                        padding: 3px 0;
                    }
                    
                    .print-detail-label {
                        font-weight: 600;
                        color: #333;
                    }
                    
                    .print-detail-value {
                        color: #666;
                        text-align: right;
                        max-width: 60%;
                        word-break: break-word;
                    }
                    
                    .total-count {
                        margin-top: 20px;
                        text-align: center;
                        font-weight: bold;
                        font-size: 13px;
                        padding: 10px;
                        background: #f5f5f5;
                        border-radius: 5px;
                    }
                    
                    .footer-note {
                        margin-top: 15px;
                        text-align: center;
                        font-size: 10px;
                        color: #666;
                        font-style: italic;
                    }
                    
                    @media print {
                        body { 
                            margin: 10px; 
                            font-size: 11px;
                        }
                        .print-header { 
                            margin-bottom: 15px;
                        }
                        .print-cards-container {
                            grid-template-columns: repeat(2, 1fr);
                            gap: 10px;
                        }
                        .print-student-card {
                            border: 1px solid #ccc;
                        }
                    }
                    
                    @page {
                        size: A4;
                        margin: 15mm;
                    }
                </style>
            </head>
            <body>
                <div class="print-header">
                    <div class="academy-name">Unique Academy of Science and Arts</div>
                    <h1>${title}</h1>
                    <div class="print-info">
                        <div><strong>Generated on:</strong> ${date}</div>
                        <div><strong>Time:</strong> ${time}</div>
                        <div><strong>Total Students:</strong> ${students.length}</div>
                    </div>
                </div>
                
                <div class="print-cards-container">
                    ${cardsHtml}
                </div>
                
                <div class="total-count">
                    Total Students: ${students.length}
                </div>
                
                <div class="footer-note">
                    This is a computer generated report from Unique Academy Management System
                </div>
                
                <script>
                    window.onload = function() {
                        setTimeout(function() {
                            window.print();
                        }, 500);
                    }
                    
                    window.onafterprint = function() {
                        setTimeout(function() {
                            window.close();
                        }, 500);
                    };
                <\/script>
            </body>
            </html>
        `;
    }

    // Export to Excel
    $('#exportExcel').on('click', function() {
        if (currentStudents.length === 0) {
            showMessage('error', 'No students to export!');
            return;
        }

        // Convert data to CSV
        const headers = ['S.No', 'Student ID', 'Student Name', 'Father Name', 'Gender', 'Password', 'Group', 'Subjects', 'Email', 'Has Photo'];
        const csvData = currentStudents.map((student, index) => [
            index + 1,
            student.student_id,
            student.student_name,
            student.father_name,
            student.gender,
            student.password,
            student.group_name,
            student.subject_combination,
            student.email,
            student.photo_path ? 'Yes' : 'No'
        ]);

        const csvContent = [headers, ...csvData]
            .map(row => row.map(field => `"${field}"`).join(','))
            .join('\n');

        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `students_class_${$('#class_filter').val()}_${new Date().toISOString().split('T')[0]}.csv`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
        
        showMessage('success', 'Excel file downloaded successfully!');
    });

    // Utility functions
    function truncateText(text, maxLength) {
        if (!text) return 'N/A';
        if (text.length <= maxLength) return text;
        return text.substr(0, maxLength) + '...';
    }

    function showMessage(type, message) {
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
        const messageClass = type === 'success' ? 'success-message' : 'error-message';
        
        // Remove existing messages
        $('.success-message, .error-message').remove();
        
        // Add new message
        $('.view-students-container').prepend(`
            <div class="${messageClass}" style="margin-bottom: 20px; padding: 15px; border-radius: 8px; display: flex; align-items: center; gap: 10px;">
                <i class="fas ${icon}"></i> 
                <span>${message}</span>
            </div>
        `);
        
        // Remove message after 5 seconds
        setTimeout(() => {
            $('.success-message, .error-message').fadeOut(300, function() {
                $(this).remove();
            });
        }, 5000);
    }

    // Add some additional CSS for badges and messages
    const style = document.createElement('style');
    style.textContent = `
        .gender-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .gender-badge.male {
            background: #dbeafe;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }
        .gender-badge.female {
            background: #fce7f3;
            color: #be185d;
            border: 1px solid #fbcfe8;
        }
        .gender-badge.other {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #e5e7eb;
        }
        .subjects {
            font-size: 0.85rem;
            line-height: 1.3;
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
        .student-photo {
            width: 45px;
            height: 45px;
            border-radius: 6px;
            object-fit: cover;
            border: 2px solid #e2e8f0;
            display: block;
            margin: 0 auto;
        }
        .photo-placeholder {
            width: 45px;
            height: 45px;
            border-radius: 6px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            border: 2px dashed #cbd5e0;
            margin: 0 auto;
        }
    `;
    document.head.appendChild(style);
});
</script>