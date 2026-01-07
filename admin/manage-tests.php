<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location: ./index.php");
}

// Database connection
include('./includes/db.php');

// Initialize variables
$tests = [];
$message = "";
$success = false;

// Fetch all tests from database
$query = "SELECT * FROM tests ORDER BY created_at DESC";
$result = mysqli_query($db, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $tests[] = $row;
    }
} else {
    $message = "Error fetching tests: " . mysqli_error($db);
    $success = false;
}

// Handle test deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_test'])) {
    $test_id = mysqli_real_escape_string($db, $_POST['test_id']);
    
    $delete_query = "DELETE FROM tests WHERE id = '$test_id'";
    $delete_result = mysqli_query($db, $delete_query);
    
    if ($delete_result) {
        $message = "Test deleted successfully!";
        $success = true;
        // Refresh the tests list
        header("Location: manage-tests.php");
        exit();
    } else {
        $message = "Error deleting test: " . mysqli_error($db);
        $success = false;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tests - Unique Academy</title>
    <style>
        .manage-tests-container {
            max-width: 1000px;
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

        .tests-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .tests-table th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        .tests-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        .tests-table tr:hover {
            background-color: #f8fafc;
        }

        .tests-table tr:last-child td {
            border-bottom: none;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-primary {
            background-color: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background-color: #5a6fd8;
            transform: translateY(-1px);
        }

        .btn-danger {
            background-color: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background-color: #dc2626;
            transform: translateY(-1px);
        }

        .btn-warning {
            background-color: #f59e0b;
            color: white;
        }

        .btn-warning:hover {
            background-color: #d97706;
            transform: translateY(-1px);
        }

        .btn:disabled {
            background-color: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #6b7280;
            font-style: italic;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
            border-left: 4px solid #667eea;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #6b7280;
            font-weight: 500;
        }

        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .search-box {
            display: flex;
            gap: 10px;
        }

        .search-input {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            width: 300px;
        }

        .search-btn {
            background-color: #10b981;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .filter-section {
            background: #f8fafc;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .filter-group {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .filter-select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: white;
        }

        @media (max-width: 768px) {
            .manage-tests-container {
                padding: 20px;
            }
            
            .header-actions {
                flex-direction: column;
                gap: 15px;
            }
            
            .search-box {
                width: 100%;
            }
            
            .search-input {
                width: 100%;
            }
            
            .tests-table {
                display: block;
                overflow-x: auto;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="manage-tests-container">
        <h2 class="form-title">Manage Tests</h2>
        
        <?php if (!empty($message)): ?>
            <div class="message <?php echo $success ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($tests); ?></div>
                <div class="stat-label">Total Tests</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?php 
                    $class_9_count = array_filter($tests, function($test) {
                        return $test['class'] == '9';
                    });
                    echo count($class_9_count);
                    ?>
                </div>
                <div class="stat-label">Class 9 Tests</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?php 
                    $class_10_count = array_filter($tests, function($test) {
                        return $test['class'] == '10';
                    });
                    echo count($class_10_count);
                    ?>
                </div>
                <div class="stat-label">Class 10 Tests</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?php 
                    $recent_count = array_filter($tests, function($test) {
                        return strtotime($test['created_at']) >= strtotime('-7 days');
                    });
                    echo count($recent_count);
                    ?>
                </div>
                <div class="stat-label">Last 7 Days</div>
            </div>
        </div>

        <!-- Header Actions -->
        <div class="header-actions">
            <div class="search-box">
                <input type="text" class="search-input" id="searchInput" placeholder="Search tests...">
                <button class="search-btn" id="searchBtn">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
          
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-group">
                <label>Filter by Class:</label>
                <select class="filter-select" id="classFilter">
                    <option value="">All Classes</option>
                    <option value="9">Class 9</option>
                    <option value="10">Class 10</option>
                    <option value="11">Class 11</option>
                    <option value="12">Class 12</option>
                </select>
                
                <label>Sort by:</label>
                <select class="filter-select" id="sortFilter">
                    <option value="newest">Newest First</option>
                    <option value="oldest">Oldest First</option>
                    <option value="name">Test Name</option>
                    <option value="class">Class</option>
                </select>
            </div>
        </div>

        <!-- Tests Table -->
        <?php if (!empty($tests)): ?>
            <div style="overflow-x: auto;">
                <table class="tests-table" id="testsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Test Name</th>
                            <th>Class</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tests as $test): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($test['id']); ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($test['test_name']); ?></strong>
                                </td>
                                <td>
                                    <span class="class-badge">Class <?php echo htmlspecialchars($test['class']); ?></span>
                                </td>
                                <td><?php echo date('M j, Y g:i A', strtotime($test['created_at'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                       
                                        <button type="button" class="btn btn-danger" 
                                                onclick="deleteTest(<?php echo $test['id']; ?>, '<?php echo htmlspecialchars($test['test_name']); ?>')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="no-data">
                <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 15px; color: #9ca3af;"></i>
                <h3>No Tests Found</h3>
                <p>There are no tests created yet. Create your first test to get started.</p>
                
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        // Search functionality
        document.getElementById('searchBtn').addEventListener('click', function() {
            filterTests();
        });

        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                filterTests();
            }
        });

        // Filter functionality
        document.getElementById('classFilter').addEventListener('change', filterTests);
        document.getElementById('sortFilter').addEventListener('change', filterTests);

        function filterTests() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const classFilter = document.getElementById('classFilter').value;
            const sortBy = document.getElementById('sortFilter').value;
            
            const rows = document.querySelectorAll('#testsTable tbody tr');
            
            rows.forEach(row => {
                const testName = row.cells[1].textContent.toLowerCase();
                const testClass = row.cells[2].textContent.toLowerCase();
                
                let shouldShow = true;
                
                // Apply search filter
                if (searchTerm && !testName.includes(searchTerm)) {
                    shouldShow = false;
                }
                
                // Apply class filter
                if (classFilter && !testClass.includes('class ' + classFilter)) {
                    shouldShow = false;
                }
                
                row.style.display = shouldShow ? '' : 'none';
            });
        }

        function editTest(testId) {
            if (confirm('Are you sure you want to edit this test?')) {
                // Here you can implement edit functionality
                // For now, we'll just show an alert
                alert('Edit functionality for test ID: ' + testId + ' will be implemented here.');
                // You can load an edit form or redirect to edit page
                // loadContent('edit-test.php?id=' + testId, 'Edit Test');
            }
        }

        function deleteTest(testId, testName) {
            if (confirm('Are you sure you want to delete the test "' + testName + '"? This action cannot be undone.')) {
                // Create a form and submit it to delete the test
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'manage-tests.php';
                
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'test_id';
                input.value = testId;
                
                const deleteInput = document.createElement('input');
                deleteInput.type = 'hidden';
                deleteInput.name = 'delete_test';
                deleteInput.value = '1';
                
                form.appendChild(input);
                form.appendChild(deleteInput);
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Auto-refresh every 30 seconds to show latest data
        setInterval(() => {
            if (typeof loadContent === 'function') {
                // Optional: Refresh the page content
                 loadContent('manage-tests.php', 'Manage Tests');
            }
        }, 30000);

        // Initialize table sorting
        function sortTable(columnIndex, sortDirection) {
            const table = document.getElementById('testsTable');
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));
            
            rows.sort((a, b) => {
                const aValue = a.cells[columnIndex].textContent.trim();
                const bValue = b.cells[columnIndex].textContent.trim();
                
                if (sortDirection === 'asc') {
                    return aValue.localeCompare(bValue);
                } else {
                    return bValue.localeCompare(aValue);
                }
            });
            
            // Remove existing rows
            rows.forEach(row => tbody.removeChild(row));
            
            // Add sorted rows
            rows.forEach(row => tbody.appendChild(row));
        }

        // Add click handlers for table sorting
        document.querySelectorAll('#testsTable th').forEach((th, index) => {
            th.style.cursor = 'pointer';
            th.addEventListener('click', () => {
                const currentSort = th.getAttribute('data-sort') || 'asc';
                const newSort = currentSort === 'asc' ? 'desc' : 'asc';
                th.setAttribute('data-sort', newSort);
                sortTable(index, newSort);
            });
        });
    </script>
</body>
</html>