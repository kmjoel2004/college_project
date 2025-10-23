<?php
// upload_image.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $caption = $_POST['caption'];
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $target_dir = "uploads/gallery/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $image_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = uniqid() . '.' . $image_extension;
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $stmt = $conn->prepare("INSERT INTO gallery (image_path, caption) VALUES (?, ?)");
            $stmt->bind_param("ss", $image_name, $caption);
            
            if ($stmt->execute()) {
                header('Location: admin_dashboard.php?success=image_uploaded');
            } else {
                header('Location: admin_dashboard.php?error=upload_failed');
            }
            
            $stmt->close();
        } else {
            header('Location: admin_dashboard.php?error=upload_failed');
        }
    } else {
        header('Location: admin_dashboard.php?error=no_image');
    }
}
?>