<?php
// update_admin_profile.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $position = $_POST['position'];
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $qualification = $_POST['qualification'];
    $contact_number = $_POST['contact_number'];
    $intercom = $_POST['intercom'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Handle file upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/faculty/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $allowed_extensions = array("jpg", "jpeg", "png", "gif");
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = $position . '_' . time() . '.' . $file_extension;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_path = $new_filename;
                
                // Delete old image if exists
                $old_result = $conn->query("SELECT image_path FROM administrative_profiles WHERE id = $id");
                $old_profile = $old_result->fetch_assoc();
                if (!empty($old_profile['image_path'])) {
                    $old_image_path = $target_dir . $old_profile['image_path'];
                    if (file_exists($old_image_path)) {
                        unlink($old_image_path);
                    }
                }
            }
        }
    }

    // Update profile
    if (!empty($image_path)) {
        $sql = "UPDATE administrative_profiles SET name = ?, designation = ?, qualification = ?, contact_number = ?, intercom = ?, email = ?, image_path = ?, message = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssi", $name, $designation, $qualification, $contact_number, $intercom, $email, $image_path, $message, $id);
    } else {
        $sql = "UPDATE administrative_profiles SET name = ?, designation = ?, qualification = ?, contact_number = ?, intercom = ?, email = ?, message = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $name, $designation, $qualification, $contact_number, $intercom, $email, $message, $id);
    }

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Profile updated successfully!";
    } else {
        $_SESSION['error_message'] = "Error updating profile: " . $conn->error;
    }

    header('Location: admin_dashboard.php#admin-profiles');
    exit;
}
?>