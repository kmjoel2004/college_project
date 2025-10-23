<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $user_type = $_POST['user_type'];

    if ($user_type == 'student') {
        // Student login
        $result = $conn->query("SELECT * FROM student_users WHERE username = '$username' AND is_active = 1");
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['student_logged_in'] = true;
                $_SESSION['student_id'] = $user['id'];
                $_SESSION['student_name'] = $user['student_name'];
                $_SESSION['department_id'] = $user['department_id'];
                $_SESSION['roll_number'] = $user['roll_number'];
                $_SESSION['user_type'] = 'student';
                header("Location: student_dashboard.php");
                exit();
            }
        }
    } elseif ($user_type == 'faculty') {
        // Faculty login
        $result = $conn->query("SELECT * FROM faculty_users WHERE username = '$username' AND is_active = 1");
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['faculty_logged_in'] = true;
                $_SESSION['faculty_id'] = $user['id'];
                $_SESSION['faculty_name'] = $user['faculty_name'];
                $_SESSION['department_id'] = $user['department_id'];
                $_SESSION['user_type'] = 'faculty';
                header("Location: faculty_dashboard.php");
                exit();
            }
        }
    }

    $_SESSION['error'] = "Invalid username or password!";
    header("Location: student_portal.php");
    exit();
}
?>