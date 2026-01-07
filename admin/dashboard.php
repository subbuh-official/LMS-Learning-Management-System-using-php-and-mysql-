<?php
session_start();
include("./includes/db.php");
if(!isset($_SESSION['admin'])){
    header("location:./index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Unique Academy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #1f2937;
            --light: #f8fafc;
            --sidebar-width: 280px;
            --header-height: 70px;
        }

        body {
            background: #f1f5f9;
            color: var(--dark);
            overflow-x: hidden;
        }

        /* Layout */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary), var(--secondary));
            color: white;
            position: fixed;
            height: 100vh;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
            transform: translateX(-100%);
            overflow-y: auto;
        }

        .sidebar.active {
            transform: translateX(0);
        }

        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-header .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .sidebar-header .logo-icon {
            font-size: 2rem;
            color: #ffd700;
        }

        .sidebar-header h2 {
            font-size: 1.3rem;
            font-weight: 700;
        }

        .close-sidebar {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.3rem;
            cursor: pointer;
            padding: 5px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .close-sidebar:hover {
            background: rgba(255,255,255,0.1);
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        /* Menu Items */
        .menu-section {
            margin-bottom: 5px;
        }

        .menu-header {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .menu-header:hover {
            background: rgba(255,255,255,0.1);
            border-left-color: #ffd700;
        }

        .menu-header.active {
            background: rgba(255,255,255,0.15);
            border-left-color: #ffd700;
        }

        .menu-header-content {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .menu-header i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        .menu-header span {
            font-weight: 500;
        }

        .menu-arrow {
            transition: transform 0.3s ease;
        }

        .menu-header.active .menu-arrow {
            transform: rotate(180deg);
        }

        /* Submenu */
        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: rgba(0,0,0,0.1);
        }

        .submenu.active {
            max-height: 500px;
        }

        .submenu-item {
            padding: 12px 25px 12px 60px;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            font-size: 0.9rem;
        }

        .submenu-item:hover {
            background: rgba(255,255,255,0.1);
            border-left-color: #ffd700;
        }

        .submenu-item.active {
            background: rgba(255,255,255,0.15);
            border-left-color: #ffd700;
        }

        .submenu-item i {
            width: 16px;
            text-align: center;
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* Single Menu Items */
        .menu-item {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .menu-item:hover {
            background: rgba(255,255,255,0.1);
            border-left-color: #ffd700;
        }

        .menu-item.active {
            background: rgba(255,255,255,0.15);
            border-left-color: #ffd700;
        }

        .menu-item i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        .menu-item span {
            font-weight: 500;
        }

        /* Overlay for mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            backdrop-filter: blur(3px);
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            transition: all 0.3s ease;
            width: 100%;
        }

        /* Header */
        .header {
            height: var(--header-height);
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--dark);
            cursor: pointer;
            padding: 8px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .menu-toggle:hover {
            background: var(--light);
        }

        .header-left h1 {
            font-size: 1.5rem;
            color: var(--dark);
            font-weight: 600;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 8px 15px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .user-profile:hover {
            background: var(--light);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .user-info h4 {
            font-size: 0.9rem;
            font-weight: 600;
        }

        .user-info p {
            font-size: 0.8rem;
            color: #6b7280;
        }

        /* Content Area */
        .content {
            padding: 30px;
            min-height: calc(100vh - var(--header-height));
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 30px;
            color: var(--dark);
        }

        /* Content Loading */
        .content-loader {
            text-align: center;
            padding: 50px;
            color: #6b7280;
        }

        .content-loader i {
            font-size: 3rem;
            margin-bottom: 20px;
            color: var(--primary);
        }

        /* Responsive Design */
        @media (min-width: 769px) {
            .sidebar {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: var(--sidebar-width);
            }
            
            .close-sidebar {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .close-sidebar {
                display: block;
            }

            .header {
                padding: 0 20px;
            }

            .content {
                padding: 20px;
            }

            .user-info {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .header-left h1 {
                font-size: 1.2rem;
            }

            .content {
                padding: 15px;
            }

            .page-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo-container">
                    <div class="logo-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h2>Unique Academy</h2>
                </div>
                <button class="close-sidebar" id="closeSidebar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="sidebar-menu">
                <!-- Dashboard -->
                <div class="menu-item active" data-file="dasboard.php">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </div>

                <!-- Students Section -->
                <div class="menu-section">
                    <div class="menu-header" data-target="students-menu">
                        <div class="menu-header-content">
                            <i class="fas fa-users"></i>
                            <span>Students</span>
                        </div>
                        <i class="fas fa-chevron-down menu-arrow"></i>
                    </div>
                    <div class="submenu" id="students-menu">
                        <div class="submenu-item" data-file="add-student.php">
                            <i class="fas fa-user-plus"></i>
                            <span>Add Student</span>
                        </div>
                        <div class="submenu-item" data-file="view-students.php">
                            <i class="fas fa-list"></i>
                            <span>View Students</span>
                        </div>
                        <div class="submenu-item" data-file="edit-student.php">
                            <i class="fas fa-edit"></i>
                            <span>Edit Student</span>
                        </div>
                        <div class="submenu-item" data-file="delete-student.php">
                            <i class="fas fa-trash"></i>
                            <span>Delete Student</span>
                        </div>
                    </div>
                </div>

                <!-- Subjects Section -->
                <div class="menu-section">
                    <div class="menu-header" data-target="subjects-menu">
                        <div class="menu-header-content">
                            <i class="fas fa-file-alt"></i>
                            <span>Subjects</span>
                        </div>
                        <i class="fas fa-chevron-down menu-arrow"></i>
                    </div>
                    <div class="submenu" id="subjects-menu">
                        <div class="submenu-item" data-file="create-subject.php">
                            <i class="fas fa-plus-circle"></i>
                            <span>Create Subject</span>
                        </div>
                        <div class="submenu-item" data-file="delete-subject.php">
                            <i class="fas fa-list"></i>
                            <span>Delete Subject</span>
                        </div>
                    </div>
                </div>

                <!-- Tests Section -->
                <div class="menu-section">
                    <div class="menu-header" data-target="tests-datesheets-menu">
                        <div class="menu-header-content">
                            <i class="fas fa-file-alt"></i>
                            <span>Tests & Datesheets</span>
                        </div>
                        <i class="fas fa-chevron-down menu-arrow"></i>
                    </div>
                    <div class="submenu" id="tests-datesheets-menu">
                        <div class="submenu-item" data-file="create-test.php">
                            <i class="fas fa-plus-circle"></i>
                            <span>Create Test</span>
                        </div>
                        <div class="submenu-item" data-file="manage-tests.php">
                            <i class="fas fa-list"></i>
                            <span>Manage Tests</span>
                        </div>
                        <div class="submenu-item" data-file="upload-datesheet.php">
                            <i class="fas fa-list"></i>
                            <span>Upload Datesheets</span>
                        </div>
                        <div class="submenu-item" data-file="manage-datesheets.php">
                            <i class="fas fa-list"></i>
                            <span>Manage Datesheets</span>
                        </div>
                    </div>
                </div>
  
<!-- Tests Section -->
               <div class="menu-section">
                    <div class="menu-header" data-target="attendance-menu">
                        <div class="menu-header-content">
                            <i class="fas fa-calendar-check"></i>
                            <span>Attendance</span>
                        </div>
                        <i class="fas fa-chevron-down menu-arrow"></i>
                    </div>
                    <div class="submenu" id="attendance-menu">
                        <div class="submenu-item" data-file="add-attendence.php">
                            <i class="fas fa-plus-circle"></i>
                            <span>Add Attendance</span>
                        </div>
                        
                    </div>
                </div>



 <div class="menu-section">
                    <div class="menu-header" data-target="study_materials-menu">
                        <div class="menu-header-content">
                            <i class="fas fa-calendar-check"></i>
                            <span>Study Meterials</span>
                        </div>
                        <i class="fas fa-chevron-down menu-arrow"></i>
                    </div>
                    <div class="submenu" id="study_materials-menu">
                        <div class="submenu-item" data-file="upload-study-material.php">
                            <i class="fas fa-plus-circle"></i>
                            <span>Upload study material</span>
                        </div>
                        <div class="submenu-item" data-file="manage-study-material.php">
                            <i class="fas fa-plus-circle"></i>
                            <span>Manage study material</span>
                        </div>
                    </div>
                </div>



                <!-- Results Section -->
                <div class="menu-section">
                    <div class="menu-header" data-target="results-menu">
                        <div class="menu-header-content">
                            <i class="fas fa-chart-bar"></i>
                            <span>Results</span>
                        </div>
                        <i class="fas fa-chevron-down menu-arrow"></i>
                    </div>
                    <div class="submenu" id="results-menu">
                        <div class="submenu-item" data-file="add-result.php">
                            <i class="fas fa-eye"></i>
                            <span>Add Results</span>
                        </div>
                         <div class="submenu-item" data-file="edit-result.php">
                            <i class="fas fa-eye"></i>
                            <span>Edit Results</span>
                        </div>
                         <div class="submenu-item" >
                            <i class="fas fa-plus-circle"></i>
                             <a href="get_result_card.php" style="color:white;text-decoration:none;"><span>Get Result Cards</span></a>
                        </div>
                    </div>
                </div>

                <!-- Settings -->
                <div class="menu-item" data-file="settings.php">
                   
                </div>

                
                <div class="menu-item" data-file="logout.php">
                    
                    <span></span>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="header-left">
                    <button class="menu-toggle" id="menuToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 id="mainTitle">Admin Dashboard</h1>
                </div>
                
    </div>
            <!-- Content Area -->
            <div class="content" id="contentArea">
                <div class="content-loader">
                    <i class="fas fa-spinner fa-spin"></i>
                    <h3>Loading Content...</h3>
                    <p>Please wait while we load the requested page</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Mobile Menu Toggle
            $('#menuToggle').click(function() {
                $('#sidebar').addClass('active');
                $('#sidebarOverlay').addClass('active');
            });

            // Close Sidebar
            $('#closeSidebar').click(function() {
                $('#sidebar').removeClass('active');
                $('#sidebarOverlay').removeClass('active');
            });

            // Close sidebar when overlay is clicked
            $('#sidebarOverlay').click(function() {
                $('#sidebar').removeClass('active');
                $(this).removeClass('active');
            });

            // Expandable Menu Functionality
            $('.menu-header').click(function() {
                const target = $(this).data('target');
                const submenu = $('#' + target);
                const isActive = $(this).hasClass('active');
                
                // Close all other menus
                $('.menu-header').not(this).removeClass('active');
                $('.submenu').not(submenu).removeClass('active');
                
                // Toggle current menu
                if (!isActive) {
                    $(this).addClass('active');
                    submenu.addClass('active');
                } else {
                    $(this).removeClass('active');
                    submenu.removeClass('active');
                }
            });

            // Menu Item Click Handler
            $('.menu-item, .submenu-item').click(function() {
                // Remove active class from all items
                $('.menu-item, .submenu-item').removeClass('active');
                
                // Add active class to clicked item
                $(this).addClass('active');
                
                // Get the file name from data-file attribute
                const fileName = $(this).data('file');
                const menuText = $(this).find('span').text();
                
                // Update page title
                $('#mainTitle').text(menuText);
                
                // Load content from PHP file
                loadContent(fileName, menuText);
                
                // Close sidebar on mobile after selection
                if ($(window).width() <= 768) {
                    $('#sidebar').removeClass('active');
                    $('#sidebarOverlay').removeClass('active');
                }
            });

            // Function to load content from PHP file
            function loadContent(fileName, title) {
                // Show loading state
                $('#contentArea').html(`
                    <div class="content-loader">
                        <i class="fas fa-spinner fa-spin"></i>
                        <h3>Loading ${title}...</h3>
                        <p>Please wait while we load the content</p>
                    </div>
                `);

                // AJAX request to load PHP file
                $.ajax({
                    url: fileName,
                    type: 'GET',
                    dataType: 'html',
                    success: function(response) {
                        $('#contentArea').html(response);
                    },
                    error: function(xhr, status, error) {
                        $('#contentArea').html(`
                            <div class="content-loader">
                                <i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i>
                                <h3>Error Loading Content</h3>
                                <p>Unable to load ${title}. Please try again later.</p>
                                <p><small>Error: ${error}</small></p>
                            </div>
                        `);
                    }
                });
            }

            // Load dashboard content by default
            loadContent('dasboard.php', 'Admin Dashboard');

            // Close sidebar when window is resized to desktop
            $(window).resize(function() {
                if ($(window).width() > 768) {
                    $('#sidebar').removeClass('active');
                    $('#sidebarOverlay').removeClass('active');
                }
            });
        });
    </script>
</body>
</html>