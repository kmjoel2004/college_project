<?php
// delete_image.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
include 'config.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    // Get image data to delete file
    $result = $conn->query("SELECT image_path FROM gallery WHERE id = $id");
    if ($result->num_rows > 0) {
        $image = $result->fetch_assoc();
        // Delete image file
        $image_path = "uploads/gallery/" . $image['image_path'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header('Location: admin_dashboard.php?success=image_deleted');
    } else {
        header('Location: admin_dashboard.php?error=delete_failed');
    }
    
    $stmt->close();
} else {
    header('Location: admin_dashboard.php?error=invalid_id');
}
?>