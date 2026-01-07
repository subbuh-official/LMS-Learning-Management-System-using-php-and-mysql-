<?php
session_start();
include("./includes/db.php");

if (empty($_SESSION['user'])) {
    header("Location: ./index.php");
    exit();
} else {
    $email = $_SESSION['user'];

    // Fetch student record
    $std = "SELECT * FROM students WHERE email='$email'";
    $stdres = $db->query($std);
    $stdarr = $stdres->fetch_assoc();

    // Student data from database
    $student_id = $stdarr['student_id'];
    $name = $stdarr['student_name'];
    $class = $stdarr['class'];
    $pic = $stdarr['photo_path'];

    // Fetch study materials for student's class
    $materials_query = "SELECT * FROM study_materials WHERE class = '$class' AND status = 'active' ORDER BY uploaded_at DESC";
    $materials_result = $db->query($materials_query);
    $materials = [];
    
    while ($row = $materials_result->fetch_assoc()) {
        $materials[] = $row;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Materials - Student Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3a0ca3;
            --success: #4cc9f0;
            --warning: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --hover-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fb;
            color: var(--dark);
            line-height: 1.6;
        }
        
        .dashboard {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Header Styles */
        .header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
            font-weight: 700;
        }
        
        .logo i {
            font-size: 18px;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }
        
        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            background-size: cover;
            background-position: center;
        }
        
        .user-details h3 {
            font-size: 16px;
            margin-bottom: 2px;
        }
        
        .user-details p {
            font-size: 13px;
            opacity: 0.8;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 30px;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--primary);
        }
        
        .page-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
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
        }

        /* Materials Grid */
        .materials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .material-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: var(--card-shadow);
            border-left: 4px solid var(--primary);
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        
        .material-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }
        
        .material-header {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .file-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            color: white;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        
        .file-icon.pdf {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }
        
        .file-icon.doc, .file-icon.docx {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
        }
        
        .file-icon.ppt, .file-icon.pptx {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }
        
        .file-icon.txt {
            background: linear-gradient(135deg, #6b7280, #4b5563);
        }
        
        .material-info {
            flex: 1;
        }
        
        .material-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
            line-height: 1.3;
        }
        
        .material-description {
            color: var(--gray);
            font-size: 0.95rem;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        
        .material-meta {
            display: flex;
            gap: 15px;
            font-size: 0.85rem;
            color: var(--gray);
            margin-bottom: 15px;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .material-actions {
            display: flex;
            gap: 10px;
            margin-top: auto;
        }
        
        .btn-full {
            flex: 1;
            text-align: center;
            padding: 10px;
        }
        
        .no-materials {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
            grid-column: 1 / -1;
        }
        
        .no-materials i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #9ca3af;
            opacity: 0.5;
        }
        
        .no-materials h3 {
            margin: 0 0 10px 0;
            font-size: 1.5rem;
            color: #374151;
        }
        
        .no-materials p {
            margin: 0 0 20px 0;
            font-size: 1rem;
        }
        
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: var(--card-shadow);
            border-left: 4px solid var(--primary);
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #6b7280;
        }
        
        .file-size {
            font-size: 0.8rem;
            color: #6b7280;
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 4px;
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

        .message.info {
            background-color: #dbeafe;
            color: #1e40af;
            border: 1px solid #93c5fd;
        }
        
        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }
            
            .main-content {
                padding: 20px;
            }
            
            .page-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .materials-grid {
                grid-template-columns: 1fr;
            }
            
            .material-header {
                flex-direction: column;
                text-align: center;
            }
            
            .material-actions {
                flex-direction: column;
            }
            
            .stats-cards {
                grid-template-columns: 1fr;
            }
        }
        
        /* Animation for cards */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .material-card {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <!-- Header -->
        <div class="header">
            <div class="header-top">
                <div class="logo">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Student Portal</span>
                </div>
                <div class="user-menu">
                    <div class="user-info" onclick="goToDashboard()">
                        <div class="user-avatar" style="background-image:url(<?php echo "../admin/".$pic; ?>);">
                            <?php if(empty($pic)): ?>
                                <i class="fas fa-user"></i>
                            <?php endif; ?>
                        </div>
                        <div class="user-details">
                            <h3><?php echo $name; ?></h3>
                            <p>Class <?php echo $class; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="page-header">
                <h1 class="page-title">
                    <i class="fas fa-book"></i> Study Materials
                </h1>
                <button class="btn btn-primary" onclick="goToDashboard()">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </button>
            </div>

            <!-- Success Message -->
            

            <!-- Stats Cards -->
            <div class="stats-cards">
                <div class="stat-card">
                    <div class="stat-value"><?php echo count($materials); ?></div>
                    <div class="stat-label">Total Materials</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">
                        <?php
                        $total_size = 0;
                        foreach ($materials as $material) {
                            $total_size += $material['file_size'];
                        }
                        echo formatFileSize($total_size);
                        ?>
                    </div>
                    <div class="stat-label">Total Storage</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">Class <?php echo $class; ?></div>
                    <div class="stat-label">Your Class</div>
                </div>
            </div>

            <!-- Materials Grid -->
            <div class="materials-grid">
                <?php if (empty($materials)): ?>
                    <div class="no-materials">
                        <i class="fas fa-folder-open"></i>
                        <h3>No Study Materials Available</h3>
                        <p>There are no study materials uploaded for your class yet.</p>
                        <p>Please check back later or contact your teacher.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($materials as $material): 
                        $file_ext = strtolower(pathinfo($material['file_name'], PATHINFO_EXTENSION));
                        $file_icon_class = in_array($file_ext, ['doc', 'docx']) ? 'doc' : $file_ext;
                        $icon_map = [
                            'pdf' => 'file-pdf',
                            'doc' => 'file-word',
                            'docx' => 'file-word',
                            'ppt' => 'file-powerpoint',
                            'pptx' => 'file-powerpoint',
                            'txt' => 'file-alt'
                        ];
                        $icon = $icon_map[$file_ext] ?? 'file';
                        
                        // FIXED: Correct file path - from user folder to admin/php/uploads/study_materials/
                        $accessible_path = "../admin/admin/php/.uploads/study_materials/class_{$class}/" . basename($material['file_path']);
                        
                        // Alternative: If the above doesn't work, try this:
                        // $accessible_path = str_replace('../admin/', '../admin/php/', $material['file_path']);
                    ?>
                    <div class="material-card">
                        <div class="material-header">
                            <div class="file-icon <?php echo $file_icon_class; ?>">
                                <i class="fas fa-<?php echo $icon; ?>"></i>
                            </div>
                            <div class="material-info">
                                <h3 class="material-title"><?php echo htmlspecialchars($material['title']); ?></h3>
                                <?php if (!empty($material['description'])): ?>
                                    <p class="material-description"><?php echo htmlspecialchars($material['description']); ?></p>
                                <?php endif; ?>
                                <div class="material-meta">
                                    <span class="meta-item">
                                        <i class="fas fa-book"></i>
                                        <?php echo htmlspecialchars($material['subject'] ?: 'General'); ?>
                                    </span>
                                    <span class="meta-item">
                                        <i class="fas fa-calendar"></i>
                                        <?php echo date('M j, Y', strtotime($material['uploaded_at'])); ?>
                                    </span>
                                    <span class="file-size">
                                        <?php echo formatFileSize($material['file_size']); ?>
                                    </span>
                                </div>
                                <!-- File path info -->
                               
                            </div>
                        </div>
                        <div class="material-actions">
                            <a href="<?php echo $accessible_path; ?>" target="_blank" class="btn btn-primary btn-full">
                                <i class="fas fa-eye"></i> View File
                            </a>
                            <a href="<?php echo $accessible_path; ?>" download class="btn btn-success btn-full">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function goToDashboard() {
            // If using SPA
            if (typeof loadContent === 'function') {
                loadContent('student-dashboard.php', 'Student Dashboard');
            } else {
                // If separate pages
                window.location.href = 'student-dashboard.php';
            }
        }

        // Add hover effects to cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.material-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>
<?php
}

// Helper function to format file size
function formatFileSize($bytes) {
    if ($bytes == 0) return '0 Bytes';
    $k = 1024;
    $sizes = ['Bytes', 'KB', 'MB', 'GB'];
    $i = floor(log($bytes) / log($k));
    return number_format($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}