<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location: ./index.php");
}

// Database connection
include('./includes/db.php');

// Initialize variables
$datesheets = [];
$message = "";
$success = false;

// Fetch all datesheets from database
$query = "SELECT * FROM datesheets ORDER BY class ASC";
$result = mysqli_query($db, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $datesheets[] = $row;
    }
} else {
    $message = "Error fetching datesheets: " . mysqli_error($db);
    $success = false;
}

// Handle datesheet deletion via AJAX
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_datesheet'])) {
    header('Content-Type: application/json');
    
    $datesheet_id = mysqli_real_escape_string($db, $_POST['datesheet_id']);
    
    // Get file info before deletion
    $file_query = "SELECT * FROM datesheets WHERE id = '$datesheet_id'";
    $file_result = mysqli_query($db, $file_query);
    
    if ($file_result && mysqli_num_rows($file_result) > 0) {
        $file_data = mysqli_fetch_assoc($file_result);
        
        $delete_query = "DELETE FROM datesheets WHERE id = '$datesheet_id'";
        $delete_result = mysqli_query($db, $delete_query);
        
        if ($delete_result) {
            // Delete physical file
            $file_path = "../uploads/datesheets/" . $file_data['pdf_file'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            
            echo json_encode(['success' => true, 'message' => 'Datesheet deleted successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error deleting datesheet: ' . mysqli_error($db)]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Datesheet not found!']);
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Datesheets - Unique Academy</title>
    <style>
        .manage-datesheets-container {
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

        .datesheets-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .datesheets-table th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        .datesheets-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        .datesheets-table tr:hover {
            background-color: #f8fafc;
        }

        .datesheets-table tr:last-child td {
            border-bottom: none;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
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

        .btn-success {
            background-color: #10b981;
            color: white;
        }

        .btn-success:hover {
            background-color: #059669;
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

        .file-size {
            font-size: 0.8rem;
            color: #6b7280;
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 3px;
        }

        .class-badge {
            background: #667eea;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .upload-time {
            font-size: 0.85rem;
            color: #6b7280;
        }

        @media (max-width: 768px) {
            .manage-datesheets-container {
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
            
            .datesheets-table {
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
    <div class="manage-datesheets-container">
        <h2 class="form-title">Manage Datesheets</h2>
        
        <div id="messageContainer">
            <?php if (!empty($message)): ?>
                <div class="message <?php echo $success ? 'success' : 'error'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Statistics -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($datesheets); ?></div>
                <div class="stat-label">Total Datesheets</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?php 
                    $class_9_count = array_filter($datesheets, function($datesheet) {
                        return $datesheet['class'] == '9';
                    });
                    echo count($class_9_count);
                    ?>
                </div>
                <div class="stat-label">Class 9 Datesheets</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?php 
                    $class_10_count = array_filter($datesheets, function($datesheet) {
                        return $datesheet['class'] == '10';
                    });
                    echo count($class_10_count);
                    ?>
                </div>
                <div class="stat-label">Class 10 Datesheets</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?php 
                    $recent_count = array_filter($datesheets, function($datesheet) {
                        return strtotime($datesheet['uploaded_at']) >= strtotime('-7 days');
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
                <input type="text" class="search-input" id="searchInput" placeholder="Search datesheets...">
                <button class="search-btn" id="searchBtn">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
           
        </div>

        <!-- Datesheets Table -->
        <?php if (!empty($datesheets)): ?>
            <div style="overflow-x: auto;">
                <table class="datesheets-table" id="datesheetsTable">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>File Name</th>
                            <th>File Size</th>
                            <th>Uploaded At</th>
                            <th>Uploaded By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datesheets as $datesheet): ?>
                            <tr id="datesheet-<?php echo $datesheet['id']; ?>">
                                <td>
                                    <span class="class-badge">Class <?php echo htmlspecialchars($datesheet['class']); ?></span>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($datesheet['pdf_file']); ?></strong>
                                </td>
                                <td>
                                    <span class="file-size">
                                        <?php echo round($datesheet['file_size'] / (1024 * 1024), 2); ?> MB
                                    </span>
                                </td>
                                <td>
                                    <div class="upload-time">
                                        <?php echo date('M j, Y g:i A', strtotime($datesheet['uploaded_at'])); ?>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($datesheet['uploaded_by']); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="./uploads/datesheets/<?php echo $datesheet['pdf_file']; ?>" 
                                           class="btn btn-primary" target="_blank" download>
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                        <a href="./uploads/datesheets/<?php echo $datesheet['pdf_file']; ?>" 
                                           class="btn btn-success" target="_blank">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <button type="button" class="btn btn-danger delete-btn" 
                                                data-id="<?php echo $datesheet['id']; ?>"
                                                data-name="<?php echo htmlspecialchars($datesheet['pdf_file']); ?>">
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
                <i class="fas fa-file-pdf" style="font-size: 3rem; margin-bottom: 15px; color: #9ca3af;"></i>
                <h3>No Datesheets Found</h3>
                <p>No datesheets have been uploaded yet. Upload your first datesheet to get started.</p>
               
            </div>
        <?php endif; ?>
    </div>

    <!-- jQuery CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    
    <script>
        $(document).ready(function() {
            console.log('=== Manage Datesheets Page Loaded ===');

            // Search functionality
            $('#searchBtn').click(function() {
                filterDatesheets();
            });

            $('#searchInput').on('keyup', function() {
                filterDatesheets();
            });

            function filterDatesheets() {
                const searchTerm = $('#searchInput').val().toLowerCase();
                
                $('#datesheetsTable tbody tr').each(function() {
                    const fileName = $(this).find('td:eq(1)').text().toLowerCase();
                    const className = $(this).find('td:eq(0)').text().toLowerCase();
                    
                    if (fileName.includes(searchTerm) || className.includes(searchTerm)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            }

            // Delete datesheet functionality
            $('.delete-btn').click(function() {
                const datesheetId = $(this).data('id');
                const fileName = $(this).data('name');
                
                if (confirm('Are you sure you want to delete the datesheet "' + fileName + '"? This action cannot be undone.')) {
                    deleteDatesheet(datesheetId);
                }
            });

            function deleteDatesheet(datesheetId) {
                console.log('Deleting datesheet ID:', datesheetId);
                
                // Show loading on delete button
                const deleteBtn = $('.delete-btn[data-id="' + datesheetId + '"]');
                deleteBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Deleting...');
                
                $.ajax({
                    url: 'manage-datesheets.php',
                    type: 'POST',
                    data: {
                        delete_datesheet: true,
                        datesheet_id: datesheetId
                    },
                    success: function(response) {
                        console.log('Delete response:', response);
                        
                        try {
                            const data = typeof response === 'string' ? JSON.parse(response) : response;
                            
                            if (data.success) {
                                showMessage(data.message, 'success');
                                
                                // Remove the row from table
                                $('#datesheet-' + datesheetId).fadeOut(300, function() {
                                    $(this).remove();
                                    
                                    // Update statistics
                                    updateStatistics();
                                    
                                    // If no datesheets left, show no data message
                                    if ($('#datesheetsTable tbody tr').length === 0) {
                                        location.reload();
                                    }
                                });
                            } else {
                                showMessage(data.message, 'error');
                                deleteBtn.prop('disabled', false).html('<i class="fas fa-trash"></i> Delete');
                            }
                        } catch (e) {
                            console.error('Error parsing response:', e);
                            showMessage('Error parsing server response', 'error');
                            deleteBtn.prop('disabled', false).html('<i class="fas fa-trash"></i> Delete');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Delete error:', error);
                        showMessage('Network error: ' + error, 'error');
                        deleteBtn.prop('disabled', false).html('<i class="fas fa-trash"></i> Delete');
                    }
                });
            }

            function updateStatistics() {
                // This function can be enhanced to update statistics without page reload
                console.log('Statistics updated');
            }

            function showMessage(message, type) {
                $('#messageContainer').html(
                    '<div class="message ' + type + '">' + message + '</div>'
                );
                
                // Auto-hide success messages after 5 seconds
                if (type === 'success') {
                    setTimeout(function() {
                        $('#messageContainer').empty();
                    }, 5000);
                }
            }

            // Auto-refresh every 30 seconds to show latest data
            setInterval(function() {
                // You can implement auto-refresh here if needed
                // For now, we'll just log it
                console.log('Auto-refresh check - ' + new Date().toLocaleTimeString());
            }, 30000);

            // Initialize table sorting
            function sortTable(columnIndex, sortDirection) {
                const table = $('#datesheetsTable');
                const tbody = table.find('tbody');
                const rows = tbody.find('tr').get();
                
                rows.sort(function(a, b) {
                    const aValue = $(a).find('td').eq(columnIndex).text().trim();
                    const bValue = $(b).find('td').eq(columnIndex).text().trim();
                    
                    if (sortDirection === 'asc') {
                        return aValue.localeCompare(bValue);
                    } else {
                        return bValue.localeCompare(aValue);
                    }
                });
                
                // Remove existing rows
                tbody.empty();
                
                // Add sorted rows
                $.each(rows, function(index, row) {
                    tbody.append(row);
                });
                
                // Re-attach delete event handlers
                $('.delete-btn').off('click').click(function() {
                    const datesheetId = $(this).data('id');
                    const fileName = $(this).data('name');
                    
                    if (confirm('Are you sure you want to delete the datesheet "' + fileName + '"? This action cannot be undone.')) {
                        deleteDatesheet(datesheetId);
                    }
                });
            }

            // Add click handlers for table sorting
            $('#datesheetsTable th').each(function(index) {
                $(this).css('cursor', 'pointer');
                $(this).click(function() {
                    const currentSort = $(this).data('sort') || 'asc';
                    const newSort = currentSort === 'asc' ? 'desc' : 'asc';
                    $(this).data('sort', newSort);
                    sortTable(index, newSort);
                });
            });
        });
    </script>
</body>
</html>