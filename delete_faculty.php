<?php
// delete_faculty.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
include 'config.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    // Get faculty data to delete image
    $result = $conn->query("SELECT image_path FROM faculty WHERE id = $id");
    if ($result->num_rows > 0) {
        $faculty = $result->fetch_assoc();
        // Delete image file if exists
        if ($faculty['image_path']) {
            $image_path = "uploads/faculty/" . $faculty['image_path'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
    }
    
    $stmt = $conn->prepare("DELETE FROM faculty WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header('Location: admin_dashboard.php?success=faculty_deleted');
    } else {
        header('Location: admin_dashboard.php?error=delete_failed');
    }
    
    $stmt->close();
} else {
    header('Location: admin_dashboard.php?error=invalid_id');
}
?>