<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];

// Get file path before deleting
$result = $conn->query("SELECT file_path FROM anti_ragging_committee WHERE id = $id");
$ragging = $result->fetch_assoc();

// Delete file from server
$file_path = "uploads/anti_ragging/" . $ragging['file_path'];
if (file_exists($file_path)) {
    unlink($file_path);
}

// Delete from database
if ($conn->query("DELETE FROM anti_ragging_committee WHERE id = $id")) {
    $_SESSION['success_message'] = "Anti Ragging Committee document deleted successfully!";
} else {
    $_SESSION['error_message'] = "Error deleting Anti Ragging Committee document: " . $conn->error;
}

header("Location: admin_dashboard.php#anti-ragging");
exit();
?>