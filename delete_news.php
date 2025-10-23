<?php
// delete_news.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
include 'config.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    $stmt = $conn->prepare("DELETE FROM news_events WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header('Location: admin_dashboard.php?success=news_deleted');
    } else {
        header('Location: admin_dashboard.php?error=delete_failed');
    }
    
    $stmt->close();
} else {
    header('Location: admin_dashboard.php?error=invalid_id');
}
?>