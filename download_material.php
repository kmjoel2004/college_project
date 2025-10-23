<?php
session_start();
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['student_logged_in']) && !isset($_SESSION['faculty_logged_in'])) {
    header('Location: student_portal.php');
    exit;
}

$material_id = $_GET['id'];

// Get material details
$result = $conn->query("SELECT * FROM study_materials WHERE id = $material_id");
if ($result->num_rows > 0) {
    $material = $result->fetch_assoc();
    
    // Increment download count
    $conn->query("UPDATE study_materials SET download_count = download_count + 1 WHERE id = $material_id");
    
    // Set file path
    $file_path = "uploads/study_materials/" . $material['file_path'];
    
    if (file_exists($file_path)) {
        // Set headers for download
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($material['title'] . '.' . pathinfo($file_path, PATHINFO_EXTENSION)) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($file_path));
        readfile($file_path);
        exit;
    } else {
        $_SESSION['error'] = "File not found!";
        header("Location: " . ($_SESSION['student_logged_in'] ? 'student_dashboard.php' : 'faculty_dashboard.php'));
        exit();
    }
} else {
    $_SESSION['error'] = "Material not found!";
    header("Location: " . ($_SESSION['student_logged_in'] ? 'student_dashboard.php' : 'faculty_dashboard.php'));
    exit();
}
?>