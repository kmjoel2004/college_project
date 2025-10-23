<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $section_title = $conn->real_escape_string($_POST['section_title']);
    $content = $conn->real_escape_string($_POST['content']);
    $display_order = intval($_POST['display_order']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $image_path = null;
    
    // File upload handling
    if (!empty($_FILES["image_path"]["name"])) {
        $upload_dir = "uploads/about/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = basename($_FILES["image_path"]["name"]);
        $file_type = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $new_file_name = "about_" . time() . "_" . rand(1000,9999) . "." . $file_type;
        $target_file = $upload_dir . $new_file_name;
        
        // Check if image file is actual image
        $check = getimagesize($_FILES["image_path"]["tmp_name"]);
        if ($check === false) {
            $_SESSION['error_message'] = "File is not an image.";
            header("Location: admin_dashboard.php#about-page");
            exit();
        }
        
        // Check file size (max 5MB)
        if ($_FILES["image_path"]["size"] > 5000000) {
            $_SESSION['error_message'] = "File is too large. Maximum size is 5MB.";
            header("Location: admin_dashboard.php#about-page");
            exit();
        }
        
        // Allow certain file formats
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($file_type, $allowed_types)) {
            $_SESSION['error_message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
            header("Location: admin_dashboard.php#about-page");
            exit();
        }
        
        if (move_uploaded_file($_FILES["image_path"]["tmp_name"], $target_file)) {
            $image_path = $new_file_name;
        } else {
            $_SESSION['error_message'] = "Error uploading file.";
            header("Location: admin_dashboard.php#about-page");
            exit();
        }
    }
    
    $sql = "INSERT INTO about_page (section_title, content, image_path, display_order, is_active) 
            VALUES ('$section_title', '$content', " . ($image_path ? "'$image_path'" : "NULL") . ", $display_order, $is_active)";
    
    if ($conn->query($sql)) {
        $_SESSION['success_message'] = "About section added successfully!";
    } else {
        $_SESSION['error_message'] = "Error adding about section: " . $conn->error;
    }
    
    header("Location: admin_dashboard.php#about-page");
    exit();
}
?>