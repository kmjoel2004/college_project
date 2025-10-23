<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];

// Get file path before deleting
$result = $conn->query("SELECT image_path FROM about_page WHERE id = $id");
$section = $result->fetch_assoc();

// Delete file from server if exists
if ($section['image_path']) {
    $file_path = "uploads/about/" . $section['image_path'];
    if (file_exists($file_path)) {
        unlink($file_path);
    }
}

// Delete from database
if ($conn->query("DELETE FROM about_page WHERE id = $id")) {
    $_SESSION['success_message'] = "About section deleted successfully!";
} else {
    $_SESSION['error_message'] = "Error deleting about section: " . $conn->error;
}

header("Location: admin_dashboard.php#about-page");
exit();
?>