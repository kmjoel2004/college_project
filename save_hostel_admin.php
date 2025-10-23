<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hostel_type = $conn->real_escape_string($_POST['hostel_type']);
    $warden_name = $conn->real_escape_string($_POST['warden_name']);
    $warden_qualification = $conn->real_escape_string($_POST['warden_qualification']);
    $capacity = intval($_POST['capacity']);
    $contact_number = $conn->real_escape_string($_POST['contact_number']);
    $email = $conn->real_escape_string($_POST['email']);
    $location = $conn->real_escape_string($_POST['location']);
    $academic_year = $conn->real_escape_string($_POST['academic_year']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // If setting as active, deactivate other records for the same hostel type and academic year
    if ($is_active) {
        $conn->query("UPDATE hostel_administration SET is_active = 0 WHERE hostel_type = '$hostel_type' AND academic_year = '$academic_year'");
    }
    
    $sql = "INSERT INTO hostel_administration (hostel_type, warden_name, warden_qualification, capacity, contact_number, email, location, academic_year, is_active) 
            VALUES ('$hostel_type', '$warden_name', '$warden_qualification', $capacity, '$contact_number', '$email', '$location', '$academic_year', '$is_active')";
    
    if ($conn->query($sql)) {
        $_SESSION['success_message'] = ucfirst($hostel_type) . " Hostel administration added successfully!";
    } else {
        $_SESSION['error_message'] = "Error adding hostel administration: " . $conn->error;
    }
    
    header("Location: admin_dashboard.php#hostel");
    exit();
}
?>