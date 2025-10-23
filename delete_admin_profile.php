<?php
// delete_admin_profile.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Get the image path to delete the file
    $result = $conn->query("SELECT image_path FROM administrative_profiles WHERE id = $id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (!empty($row['image_path'])) {
            $image_path = "uploads/faculty/" . $row['image_path'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
    }
    
    // Delete the profile from database
    $delete_sql = "DELETE FROM administrative_profiles WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Profile deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Error deleting profile: " . $conn->error;
    }
}

header('Location: admin_dashboard.php#admin-profiles');
exit;
?>