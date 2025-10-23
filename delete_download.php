<?php
// delete_download.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: loginpage.html');
    exit;
}
include 'config.php';

if (isset($_GET['id'])) {
    $delete_id = $_GET['id'];
    
    // Get file path before deleting
    $file_result = $conn->query("SELECT file_path FROM downloads WHERE id = $delete_id");
    if ($file_result->num_rows > 0) {
        $file_row = $file_result->fetch_assoc();
        $file_path = 'uploads/downloads/' . $file_row['file_path'];
        
        // Delete file from server
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    
    $stmt = $conn->prepare("DELETE FROM downloads WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Download deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Error deleting download: " . $conn->error;
    }
    
    $stmt->close();
    header('Location: admin_dashboard.php#downloads');
    exit;
}
?>