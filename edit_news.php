<?php
// edit_news.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: loginpage.html');
    exit;
}
include 'config.php';

$id = $_GET['id'];
$news = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $date = $_POST['date'];
    $redirect_url = $_POST['redirect_url'];
    $target_blank = isset($_POST['target_blank']) ? 1 : 0;
    
    $stmt = $conn->prepare("UPDATE news_events SET title=?, description=?, type=?, date=?, redirect_url=?, target_blank=? WHERE id=?");
    $stmt->bind_param("sssssii", $title, $description, $type, $date, $redirect_url, $target_blank, $id);
    
    if ($stmt->execute()) {
        header('Location: admin_dashboard.php?success=news_updated');
    } else {
        header('Location: admin_dashboard.php?error=update_failed');
    }
    
    $stmt->close();
} else {
    $result = $conn->query("SELECT * FROM news_events WHERE id = $id");
    if ($result->num_rows > 0) {
        $news = $result->fetch_assoc();
    } else {
        header('Location: admin_dashboard.php?error=news_not_found');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit News/Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Edit News/Event</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="title" class="form-label">Title *</label>
                <input type="text" class="form-control" id="title" name="title"
                    value="<?php echo htmlspecialchars($news['title']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description *</label>
                <textarea class="form-control" id="description" name="description" rows="3"
                    required><?php echo htmlspecialchars($news['description']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Type *</label>
                <select class="form-control" id="type" name="type" required>
                    <option value="news" <?php echo $news['type'] == 'news' ? 'selected' : ''; ?>>News</option>
                    <option value="event" <?php echo $news['type'] == 'event' ? 'selected' : ''; ?>>Event</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Date *</label>
                <input type="date" class="form-control" id="date" name="date" value="<?php echo $news['date']; ?>"
                    required>
            </div>

            <!-- New Fields for Redirection -->
            <div class="mb-3">
                <label for="redirect_url" class="form-label">Redirect URL (Optional)</label>
                <input type="url" class="form-control" id="redirect_url" name="redirect_url"
                    value="<?php echo htmlspecialchars($news['redirect_url']); ?>"
                    placeholder="https://example.com/form or https://drive.google.com/file/d/...">
                <div class="form-text">
                    Enter URL if you want users to be redirected when they click this news/event.
                    Leave empty if no redirection needed.
                </div>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="target_blank" name="target_blank" value="1"
                    <?php echo $news['target_blank'] ? 'checked' : ''; ?>>
                <label class="form-check-label" for="target_blank">Open in new tab/window</label>
            </div>

            <button type="submit" class="btn btn-primary">Update News/Event</button>
            <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>

</html>