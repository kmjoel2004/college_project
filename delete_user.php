<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$user_type = $_GET['type'];
$id = $_GET['id'];

if ($user_type == 'student') {
    $table = 'student_users';
    $redirect = 'manage_students.php';
} elseif ($user_type == 'faculty') {
    $table = 'faculty_users';
    $redirect = 'manage_faculty.php';
} else {
    $_SESSION['error_message'] = "Invalid user type!";
    header("Location: admin_dashboard.php#portal-users");
    exit();
}

// Delete user
if ($conn->query("DELETE FROM $table WHERE id = $id")) {
    $_SESSION['success_message'] = ucfirst($user_type) . " deleted successfully!";
} else {
    $_SESSION['error_message'] = "Error deleting " . $user_type . ": " . $conn->error;
}

header("Location: $redirect");
exit();
?>