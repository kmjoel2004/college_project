<?php
// add_hostel_fees.php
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
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    // Handle file upload
    $file_path = '';
    $file_size = '';
    
    if (isset($_FILES['file_path']) && $_FILES['file_path']['error'] == 0) {
        $target_dir = "uploads/hostel_fees/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["file_path"]["name"], PATHINFO_EXTENSION));
        
        if ($file_extension === 'pdf') {
            $new_filename = 'hostel_fees_' . time() . '_' . uniqid() . '.pdf';
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES["file_path"]["tmp_name"], $target_file)) {
                $file_path = $new_filename;
                $file_size = formatFileSize($_FILES["file_path"]["size"]);
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO hostel_fees (title, description, file_path, file_size, academic_year, is_active) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $title, $description, $file_path, $file_size, $academic_year, $is_active);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Hostel fees document added successfully!";
    } else {
        $_SESSION['error_message'] = "Error adding hostel fees document: " . $conn->error;
    }
    
    $stmt->close();
    header('Location: admin_dashboard.php#hostel-fees');
    exit;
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