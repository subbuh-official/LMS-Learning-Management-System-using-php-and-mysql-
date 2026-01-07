<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location: ./index.php");
}


// Database connection
include('./includes/db.php');

// Initialize variables
$class = "";
$subjects = [];
$message = "";
$search = "";

// Fetch unique classes from subjects table
$class_query = "SELECT DISTINCT class FROM subjects ORDER BY class";
$class_result = mysqli_query($db, $class_query);
$classes = [];
if ($class_result) {
    while ($row = mysqli_fetch_assoc($class_result)) {
        $classes[] = $row['class'];
    }
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajax'])) {
    header('Content-Type: application/json');
    
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'delete') {
            $delete_id = mysqli_real_escape_string($db, $_POST['delete_id']);
            
            $delete_query = "DELETE FROM subjects WHERE id = '$delete_id'";
            $delete_result = mysqli_query($db, $delete_query);
            
            if ($delete_result) {
                echo json_encode(['success' => true, 'message' => 'Subject deleted successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error deleting subject: ' . mysqli_error($db)]);
            }
        }
        elseif ($_POST['action'] == 'search') {
            $search = mysqli_real_escape_string($db, $_POST['search']);
            $class = mysqli_real_escape_string($db, $_POST['current_class']);
            
            // Fetch subjects based on class and search
            $subject_query = "SELECT * FROM subjects WHERE class = '$class'";
            
            if (!empty($search)) {
                $subject_query .= " AND (subject_combination LIKE '%$search%' OR 
                                       group_name LIKE '%$search%' OR 
                                       subject_name LIKE '%$search%' OR
                                       class LIKE '%$search%')";
            }
            
            $subject_query .= " ORDER BY subject_combination";
            
            $subject_result = mysqli_query($db, $subject_query);
            $subjects = [];
            if ($subject_result) {
                while ($row = mysqli_fetch_assoc($subject_result)) {
                    $subjects[] = $row;
                }
            }
            
            // Return HTML content
            ob_start();
            ?>
            <?php if (!empty($subjects)): ?>
                <div style="overflow-x: auto;">
                    <table class="subjects-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Subject Name</th>
                                <th>Subject Combination</th>
                                <th>Group</th>
                                <th>Class</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($subjects as $subject): ?>
                                <tr id="subject-<?php echo htmlspecialchars($subject['id']); ?>">
                                    <td><?php echo htmlspecialchars($subject['id']); ?></td>
                                    <td><?php echo !empty($subject['subject_name']) ? htmlspecialchars($subject['subject_name']) : 'N/A'; ?></td>
                                    <td><?php echo htmlspecialchars($subject['subject_combination']); ?></td>
                                    <td><?php echo !empty($subject['group_name']) ? htmlspecialchars($subject['group_name']) : 'N/A'; ?></td>
                                    <td><?php echo htmlspecialchars($subject['class']); ?></td>
                                    <td>
                                        <button type="button" class="delete-btn" onclick="deleteSubject(<?php echo htmlspecialchars($subject['id']); ?>)">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 15px; color: #9ca3af;"></i>
                    <h3>No Subjects Found</h3>
                    <p>No subjects found for class "<?php echo htmlspecialchars($class); ?>"<?php echo !empty($search) ? ' matching "' . htmlspecialchars($search) . '"' : ''; ?></p>
                </div>
            <?php endif; ?>
            <?php
            $html = ob_get_clean();
            echo json_encode(['success' => true, 'html' => $html, 'count' => count($subjects)]);
        }
        elseif ($_POST['action'] == 'load_class') {
            $class = mysqli_real_escape_string($db, $_POST['class']);
            
            // Fetch subjects for the selected class
            $subject_query = "SELECT * FROM subjects WHERE class = '$class' ORDER BY subject_combination";
            $subject_result = mysqli_query($db, $subject_query);
            $subjects = [];
            if ($subject_result) {
                while ($row = mysqli_fetch_assoc($subject_result)) {
                    $subjects[] = $row;
                }
            }
            
            // Return HTML content for class data
            ob_start();
            ?>
            <!-- Class Information -->
            <div class="class-info">
                <h3>📚 Class: <?php echo htmlspecialchars($class); ?></h3>
                <p><strong>Total Subjects:</strong> <span id="subjectCount"><?php echo count($subjects); ?></span> found</p>
                <p id="searchInfo" style="display:none;">
                    <strong>Search Results for:</strong> "<span id="searchTerm"></span>"
                </p>
            </div>

            <!-- Search Form -->
            <div class="search-container">
                <div class="search-input">
                    <input type="text" class="form-input" id="searchInput" placeholder="Search by subject name, combination, group, or class..." value="">
                </div>
                <button type="button" class="btn btn-success search-btn" id="searchBtn">
                    <i class="fas fa-search"></i> Search
                </button>
                <button type="button" class="btn btn-primary" id="clearSearch" style="display:none;">
                    <i class="fas fa-times"></i> Clear
                </button>
            </div>

            <!-- Subjects Table Container -->
            <div id="subjectsTableContainer">
                <?php if (!empty($subjects)): ?>
                    <div style="overflow-x: auto;">
                        <table class="subjects-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Subject Name</th>
                                    <th>Subject Combination</th>
                                    <th>Group</th>
                                    <th>Class</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($subjects as $subject): ?>
                                    <tr id="subject-<?php echo htmlspecialchars($subject['id']); ?>">
                                        <td><?php echo htmlspecialchars($subject['id']); ?></td>
                                        <td><?php echo !empty($subject['subject_name']) ? htmlspecialchars($subject['subject_name']) : 'N/A'; ?></td>
                                        <td><?php echo htmlspecialchars($subject['subject_combination']); ?></td>
                                        <td><?php echo !empty($subject['group_name']) ? htmlspecialchars($subject['group_name']) : 'N/A'; ?></td>
                                        <td><?php echo htmlspecialchars($subject['class']); ?></td>
                                        <td>
                                            <button type="button" class="delete-btn" onclick="deleteSubject(<?php echo htmlspecialchars($subject['id']); ?>)">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 15px; color: #9ca3af;"></i>
                        <h3>No Subjects Found</h3>
                        <p>No subjects found for class "<?php echo htmlspecialchars($class); ?>"</p>
                    </div>
                <?php endif; ?>
            </div>
            <?php
            $html = ob_get_clean();
            echo json_encode(['success' => true, 'html' => $html, 'count' => count($subjects)]);
        }
    }
    exit();
}

// Handle initial page load and search
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['search'])) {
    $search = mysqli_real_escape_string($db, $_POST['search']);
    $class = mysqli_real_escape_string($db, $_POST['current_class']);
}

// Handle class selection via GET
if (isset($_GET['class'])) {
    $class = mysqli_real_escape_string($db, $_GET['class']);
}

// Fetch subjects based on class and search
if (!empty($class)) {
    $subject_query = "SELECT * FROM subjects WHERE class = '$class'";
    
    if (!empty($search)) {
        $subject_query .= " AND (subject_combination LIKE '%$search%' OR 
                               group_name LIKE '%$search%' OR 
                               subject_name LIKE '%$search%' OR
                               class LIKE '%$search%')";
    }
    
    $subject_query .= " ORDER BY subject_combination";
    
    $subject_result = mysqli_query($db, $subject_query);
    if ($subject_result) {
        while ($row = mysqli_fetch_assoc($subject_result)) {
            $subjects[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Subject - Unique Academy</title>
    <style>
        .delete-subject-container {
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

        .form-select, .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            background-color: #fff;
            transition: all 0.3s ease;
        }

        .form-select:focus, .form-input:focus {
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

        .btn-danger {
            background-color: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background-color: #dc2626;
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

        .search-container {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .search-input {
            flex: 1;
        }

        .search-btn {
            white-space: nowrap;
        }

        .subjects-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .subjects-table th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        .subjects-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        .subjects-table tr:hover {
            background-color: #f8fafc;
        }

        .subjects-table tr:last-child td {
            border-bottom: none;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #6b7280;
            font-style: italic;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .delete-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .delete-btn:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .class-info {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .class-info h3 {
            margin: 0 0 10px 0;
            color: #0369a1;
        }

        .class-info p {
            margin: 5px 0;
            color: #475569;
        }

        .class-data-container {
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .delete-subject-container {
                padding: 20px;
            }
            
            .search-container {
                flex-direction: column;
            }
            
            .subjects-table {
                display: block;
                overflow-x: auto;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="delete-subject-container">
        <h2 class="form-title">Delete Subjects</h2>
        
        <div id="messageContainer"></div>
        
        <!-- Class Selection -->
        <div class="form-group">
            <label class="form-label" for="class">Select Class</label>
            <select class="form-select" id="class" name="class">
                <option value="">-- Select Class --</option>
                <?php foreach ($classes as $cls): ?>
                    <option value="<?php echo htmlspecialchars($cls); ?>" <?php echo $class == $cls ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cls); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Class Data Container -->
        <div id="classDataContainer">
            <?php if (!empty($class)): ?>
                <!-- Class Information -->
                <div class="class-info">
                    <h3>📚 Class: <?php echo htmlspecialchars($class); ?></h3>
                    <p><strong>Total Subjects:</strong> <span id="subjectCount"><?php echo count($subjects); ?></span> found</p>
                    <p id="searchInfo" style="<?php echo empty($search) ? 'display:none;' : ''; ?>">
                        <strong>Search Results for:</strong> "<?php echo htmlspecialchars($search); ?>"
                    </p>
                </div>

                <!-- Search Form -->
                <div class="search-container">
                    <div class="search-input">
                        <input type="text" class="form-input" id="searchInput" placeholder="Search by subject name, combination, group, or class..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <button type="button" class="btn btn-success search-btn" id="searchBtn">
                        <i class="fas fa-search"></i> Search
                    </button>
                    <?php if (!empty($search)): ?>
                        <button type="button" class="btn btn-primary" id="clearSearch">
                            <i class="fas fa-times"></i> Clear
                        </button>
                    <?php endif; ?>
                </div>

                <!-- Subjects Table Container -->
                <div id="subjectsTableContainer">
                    <?php if (!empty($subjects)): ?>
                        <div style="overflow-x: auto;">
                            <table class="subjects-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Subject Name</th>
                                        <th>Subject Combination</th>
                                        <th>Group</th>
                                        <th>Class</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($subjects as $subject): ?>
                                        <tr id="subject-<?php echo htmlspecialchars($subject['id']); ?>">
                                            <td><?php echo htmlspecialchars($subject['id']); ?></td>
                                            <td><?php echo !empty($subject['subject_name']) ? htmlspecialchars($subject['subject_name']) : 'N/A'; ?></td>
                                            <td><?php echo htmlspecialchars($subject['subject_combination']); ?></td>
                                            <td><?php echo !empty($subject['group_name']) ? htmlspecialchars($subject['group_name']) : 'N/A'; ?></td>
                                            <td><?php echo htmlspecialchars($subject['class']); ?></td>
                                            <td>
                                                <button type="button" class="delete-btn" onclick="deleteSubject(<?php echo htmlspecialchars($subject['id']); ?>)">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="no-data">
                            <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 15px; color: #9ca3af;"></i>
                            <h3>No Subjects Found</h3>
                            <p>No subjects found for class "<?php echo htmlspecialchars($class); ?>"<?php echo !empty($search) ? ' matching "' . htmlspecialchars($search) . '"' : ''; ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-graduation-cap" style="font-size: 3rem; margin-bottom: 15px; color: #667eea;"></i>
                    <h3>Select a Class</h3>
                    <p>Please select a class to view and manage subjects</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        // Initialize event listeners when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initializeEventListeners();
        });

        function initializeEventListeners() {
            // Class selection - AJAX based
            const classSelect = document.getElementById('class');
            if (classSelect) {
                classSelect.addEventListener('change', function() {
                    const selectedClass = this.value;
                    if (selectedClass) {
                        loadClassData(selectedClass);
                    } else {
                        // Clear class data if no class selected
                        document.getElementById('classDataContainer').innerHTML = `
                            <div class="no-data">
                                <i class="fas fa-graduation-cap" style="font-size: 3rem; margin-bottom: 15px; color: #667eea;"></i>
                                <h3>Select a Class</h3>
                                <p>Please select a class to view and manage subjects</p>
                            </div>
                        `;
                    }
                });
            }

            // Search functionality
            const searchBtn = document.getElementById('searchBtn');
            if (searchBtn) {
                searchBtn.addEventListener('click', performSearch);
            }

            // Clear search
            const clearSearch = document.getElementById('clearSearch');
            if (clearSearch) {
                clearSearch.addEventListener('click', function() {
                    const currentClass = document.getElementById('class').value;
                    loadClassData(currentClass);
                });
            }

            // Enter key for search
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        performSearch();
                    }
                });

                // Auto-search with delay
                let searchTimeout;
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        if (this.value.length >= 3 || this.value.length === 0) {
                            performSearch();
                        }
                    }, 800);
                });
            }
        }

        function loadClassData(className) {
            const formData = new FormData();
            formData.append('ajax', 'true');
            formData.append('action', 'load_class');
            formData.append('class', className);

            // Show loading
            document.getElementById('classDataContainer').innerHTML = `
                <div class="no-data">
                    <i class="fas fa-spinner fa-spin" style="font-size: 3rem; margin-bottom: 15px; color: #667eea;"></i>
                    <h3>Loading Class Data...</h3>
                    <p>Please wait while we load subjects for ${className}</p>
                </div>
            `;

            fetch('delete-subject.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('classDataContainer').innerHTML = data.html;
                    // Re-initialize event listeners for the new content
                    initializeEventListeners();
                } else {
                    showMessage('Error loading class data', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Error loading class data', 'error');
            });
        }

        function performSearch() {
            const searchTerm = document.getElementById('searchInput').value;
            const currentClass = document.getElementById('class').value;
            
            if (!currentClass) {
                showMessage('Please select a class first', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('ajax', 'true');
            formData.append('action', 'search');
            formData.append('search', searchTerm);
            formData.append('current_class', currentClass);

            fetch('delete-subject.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('subjectsTableContainer').innerHTML = data.html;
                    document.getElementById('subjectCount').textContent = data.count;
                    
                    // Update search info
                    const searchInfo = document.getElementById('searchInfo');
                    const clearSearchBtn = document.getElementById('clearSearch');
                    if (searchTerm) {
                        searchInfo.innerHTML = `<strong>Search Results for:</strong> "${searchTerm}"`;
                        searchInfo.style.display = 'block';
                        if (clearSearchBtn) clearSearchBtn.style.display = 'block';
                    } else {
                        searchInfo.style.display = 'none';
                        if (clearSearchBtn) clearSearchBtn.style.display = 'none';
                    }
                } else {
                    showMessage('Error performing search', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Error performing search', 'error');
            });
        }

        function deleteSubject(subjectId) {
            if (!confirm('Are you sure you want to delete this subject? This action cannot be undone.')) {
                return;
            }

            const formData = new FormData();
            formData.append('ajax', 'true');
            formData.append('action', 'delete');
            formData.append('delete_id', subjectId);

            fetch('delete-subject.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage(data.message, 'success');
                    // Remove the deleted row from table
                    const row = document.getElementById('subject-' + subjectId);
                    if (row) {
                        row.remove();
                    }
                    // Update subject count
                    updateSubjectCount();
                } else {
                    showMessage(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Error deleting subject', 'error');
            });
        }

        function showMessage(message, type) {
            const messageContainer = document.getElementById('messageContainer');
            messageContainer.innerHTML = `
                <div class="message ${type}">
                    ${message}
                </div>
            `;
            
            // Auto-hide message after 5 seconds
            setTimeout(() => {
                messageContainer.innerHTML = '';
            }, 5000);
        }

        function updateSubjectCount() {
            const subjectCount = document.querySelectorAll('.subjects-table tbody tr').length;
            document.getElementById('subjectCount').textContent = subjectCount;
        }

        // Initialize everything when page loads
        initializeEventListeners();
    </script>
</body>
</html>
