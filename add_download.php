<?php
// add_download.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: loginpage.html');
    exit;
}
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $academic_year = $_POST['academic_year'];
    $category = $_POST['category'];
    $display_order = $_POST['display_order'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    // Handle file upload
    $file_path = '';
    $file_size = '';
    $file_type = '';
    
    if (isset($_FILES['file_path']) && $_FILES['file_path']['error'] == 0) {
        $target_dir = "uploads/downloads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["file_path"]["name"], PATHINFO_EXTENSION));
        $allowed_extensions = array("pdf", "doc", "docx", "xls", "xlsx", "zip", "rar");
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = 'download_' . time() . '_' . uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES["file_path"]["tmp_name"], $target_file)) {
                $file_path = $new_filename;
                $file_size = formatFileSize($_FILES["file_path"]["size"]);
                $file_type = $file_extension;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO downloads (title, description, file_path, file_size, file_type, academic_year, category, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssii", $title, $description, $file_path, $file_size, $file_type, $academic_year, $category, $display_order, $is_active);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Download added successfully!";
    } else {
        $_SESSION['error_message'] = "Error adding download: " . $conn->error;
    }
    
    $stmt->close();
    header('Location: admin_dashboard.php#downloads');
    exit;
}

function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}
?>