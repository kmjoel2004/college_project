<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $academic_year = $conn->real_escape_string($_POST['academic_year']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // File upload handling
    $upload_dir = "uploads/student_grievance/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $file_name = basename($_FILES["file_path"]["name"]);
    $file_type = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $new_file_name = "student_grievance_" . preg_replace('/[^a-zA-Z0-9]/', '_', $title) . "_" . time() . "." . $file_type;
    $target_file = $upload_dir . $new_file_name;
    
    // Check if file is PDF
    if ($file_type != "pdf") {
        $_SESSION['error_message'] = "Only PDF files are allowed.";
        header("Location: admin_dashboard.php#student-grievance");
        exit();
    }
    
    // Check file size (max 10MB)
    if ($_FILES["file_path"]["size"] > 10000000) {
        $_SESSION['error_message'] = "File is too large. Maximum size is 10MB.";
        header("Location: admin_dashboard.php#student-grievance");
        exit();
    }
    
    if (move_uploaded_file($_FILES["file_path"]["tmp_name"], $target_file)) {
        $file_size = formatFileSize($_FILES["file_path"]["size"]);
        
        // If setting as active, deactivate other documents for the same academic year
        if ($is_active) {
            $conn->query("UPDATE student_grievance_cell SET is_active = 0 WHERE academic_year = '$academic_year'");
        }
        
        $sql = "INSERT INTO student_grievance_cell (title, academic_year, file_path, file_size, file_type, is_active) 
                VALUES ('$title', '$academic_year', '$new_file_name', '$file_size', '$file_type', '$is_active')";
        
        if ($conn->query($sql)) {
            $_SESSION['success_message'] = "Student Grievance Cell document added successfully!";
        } else {
            $_SESSION['error_message'] = "Error adding Student Grievance Cell document: " . $conn->error;
        }
    } else {
        $_SESSION['error_message'] = "Error uploading file.";
    }
    
    header("Location: admin_dashboard.php#student-grievance");
    exit();
}

function formatFileSize($bytes) {
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}
?>