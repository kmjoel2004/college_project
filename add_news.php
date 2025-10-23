<?php
// add_news.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: loginpage.html');
    exit;
}
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $date = $_POST['date'];
    $redirect_url = $_POST['redirect_url'];
    $target_blank = isset($_POST['target_blank']) ? 1 : 0;
    
    $stmt = $conn->prepare("INSERT INTO news_events (title, description, type, date, redirect_url, target_blank) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $title, $description, $type, $date, $redirect_url, $target_blank);
    
    if ($stmt->execute()) {
        header('Location: admin_dashboard.php?success=news_added');
    } else {
        header('Location: admin_dashboard.php?error=add_failed');
    }
    
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add News/Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Add News/Event</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="title" class="form-label">Title *</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description *</label>
                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Type *</label>
                <select class="form-control" id="type" name="type" required>
                    <option value="news">News</option>
                    <option value="event">Event</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Date *</label>
                <input type="date" class="form-control" id="date" name="date" required>
            </div>

            <!-- New Fields for Redirection -->
            <div class="mb-3">
                <label for="redirect_url" class="form-label">Redirect URL (Optional)</label>
                <input type="url" class="form-control" id="redirect_url" name="redirect_url"
                    placeholder="https://example.com/form or https://drive.google.com/file/d/...">
                <div class="form-text">
                    Enter URL if you want users to be redirected when they click this news/event.
                    Leave empty if no redirection needed.
                </div>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="target_blank" name="target_blank" value="1">
                <label class="form-check-label" for="target_blank">Open in new tab/window</label>
            </div>

            <button type="submit" class="btn btn-primary">Add News/Event</button>
            <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>

</html>