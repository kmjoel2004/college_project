<?php
// save_admin_profile.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: loginpage.html');
    exit;
}

include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $position = $_POST['position'];
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $qualification = $_POST['qualification'];
    $contact_number = $_POST['contact_number'];
    $intercom = $_POST['intercom'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Handle profile image upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/faculty/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $allowed_extensions = array("jpg", "jpeg", "png", "gif");
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = $position . '_profile_' . time() . '.' . $file_extension;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_path = $new_filename;
            }
        }
    }

    // Handle resume PDF upload (for dean only)
    $resume_pdf_path = '';
    if ($position === 'dean' && isset($_FILES['resume_pdf']) && $_FILES['resume_pdf']['error'] == 0) {
        $target_dir = "uploads/resumes/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["resume_pdf"]["name"], PATHINFO_EXTENSION));
        
        if ($file_extension === 'pdf') {
            $new_filename = 'dean_resume_' . time() . '.pdf';
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES["resume_pdf"]["tmp_name"], $target_file)) {
                $resume_pdf_path = $new_filename;
            }
        }
    }

    // Insert new profile
    $sql = "INSERT INTO administrative_profiles (position, name, designation, qualification, contact_number, intercom, email, image_path, message, resume_pdf_path) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssss", $position, $name, $designation, $qualification, $contact_number, $intercom, $email, $image_path, $message, $resume_pdf_path);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Administrative profile added successfully!";
    } else {
        $_SESSION['error_message'] = "Error adding profile: " . $conn->error;
    }

    header('Location: admin_dashboard.php#admin-profiles');
    exit;
}
?>