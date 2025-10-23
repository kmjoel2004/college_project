<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];

// Get file path before deleting
$result = $conn->query("SELECT file_path FROM student_grievance_cell WHERE id = $id");
$grievance = $result->fetch_assoc();

// Delete file from server
$file_path = "uploads/student_grievance/" . $grievance['file_path'];
if (file_exists($file_path)) {
    unlink($file_path);
}

// Delete from database
if ($conn->query("DELETE FROM student_grievance_cell WHERE id = $id")) {
    $_SESSION['success_message'] = "Student Grievance Cell document deleted successfully!";
} else {
    $_SESSION['error_message'] = "Error deleting Student Grievance Cell document: " . $conn->error;
}

header("Location: admin_dashboard.php#student-grievance");
exit();
?>