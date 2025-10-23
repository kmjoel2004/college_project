<?php
// update_announcement.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $announcement = $_POST['announcement'];
    
    // Check if announcement exists
    $result = $conn->query("SELECT id FROM announcements WHERE id = 1");
    
    if ($result->num_rows > 0) {
        // Update existing announcement
        $stmt = $conn->prepare("UPDATE announcements SET content = ? WHERE id = 1");
        $stmt->bind_param("s", $announcement);
    } else {
        // Insert new announcement
        $stmt = $conn->prepare("INSERT INTO announcements (id, content) VALUES (1, ?)");
        $stmt->bind_param("s", $announcement);
    }
    
    if ($stmt->execute()) {
        header('Location: admin_dashboard.php?success=announcement_updated');
    } else {
        header('Location: admin_dashboard.php?error=update_failed');
    }
    
    $stmt->close();
}
?>