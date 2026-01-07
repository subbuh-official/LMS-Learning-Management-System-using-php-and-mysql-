<?php
session_start();
include("./includes/db.php");

// Set content type to JSON
header('Content-Type: application/json');

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $material_id = intval($_POST['id']);
    
    try {
        // Get file path before deletion
        $stmt = $db->prepare("SELECT file_path, title FROM study_materials WHERE id = ?");
        $stmt->bind_param("i", $material_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $material = $result->fetch_assoc();
            $file_path = $material['file_path'];
            $title = $material['title'];
            
            // Delete from database
            $delete_stmt = $db->prepare("DELETE FROM study_materials WHERE id = ?");
            $delete_stmt->bind_param("i", $material_id);
            
            if ($delete_stmt->execute()) {
                // Delete the actual file
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
                
                // Also delete empty class directory if it exists
                $class_dir = dirname($file_path);
                if (is_dir($class_dir) {
                    // Check if directory is empty
                    $files = scandir($class_dir);
                    if (count($files) <= 2) { // Only . and .. exist
                        rmdir($class_dir);
                    }
                }
                
                echo json_encode([
                    'success' => true, 
                    'message' => 'Study material "' . $title . '" deleted successfully!'
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Database error: ' . $delete_stmt->error]);
            }
            
            $delete_stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Study material not found']);
        }
        
        $stmt->close();
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>