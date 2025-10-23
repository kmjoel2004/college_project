<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM anti_ragging_committee WHERE id = $id");
$ragging = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $academic_year = $conn->real_escape_string($_POST['academic_year']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $update_sql = "UPDATE anti_ragging_committee SET title = '$title', academic_year = '$academic_year', is_active = '$is_active'";
    
    // If new file is uploaded
    if (!empty($_FILES["file_path"]["name"])) {
        $upload_dir = "uploads/anti_ragging/";
        $file_name = basename($_FILES["file_path"]["name"]);
        $file_type = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $new_file_name = "anti_ragging_" . preg_replace('/[^a-zA-Z0-9]/', '_', $title) . "_" . time() . "." . $file_type;
        $target_file = $upload_dir . $new_file_name;
        
        if ($file_type != "pdf") {
            $_SESSION['error_message'] = "Only PDF files are allowed.";
            header("Location: edit_anti_ragging.php?id=$id");
            exit();
        }
        
        if (move_uploaded_file($_FILES["file_path"]["tmp_name"], $target_file)) {
            // Delete old file
            $old_file = $upload_dir . $ragging['file_path'];
            if (file_exists($old_file)) {
                unlink($old_file);
            }
            
            $file_size = formatFileSize($_FILES["file_path"]["size"]);
            $update_sql .= ", file_path = '$new_file_name', file_size = '$file_size', file_type = '$file_type'";
        }
    }
    
    $update_sql .= " WHERE id = $id";
    
    // If setting as active, deactivate other documents for the same academic year
    if ($is_active) {
        $conn->query("UPDATE anti_ragging_committee SET is_active = 0 WHERE academic_year = '$academic_year' AND id != $id");
    }
    
    if ($conn->query($update_sql)) {
        $_SESSION['success_message'] = "Anti Ragging Committee document updated successfully!";
    } else {
        $_SESSION['error_message'] = "Error updating Anti Ragging Committee document: " . $conn->error;
    }
    
    header("Location: admin_dashboard.php#anti-ragging");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anti Ragging Committee Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Edit Anti Ragging Committee Document</h2>

        <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title"
                            value="<?php echo $ragging['title']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="academic_year" class="form-label">Academic Year</label>
                        <input type="text" class="form-control" id="academic_year" name="academic_year"
                            value="<?php echo $ragging['academic_year']; ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="file_path" class="form-label">Current File:
                            <?php echo $ragging['file_path']; ?></label>
                        <input type="file" class="form-control" id="file_path" name="file_path" accept=".pdf">
                        <div class="form-text">Leave empty to keep current file. Only PDF files allowed.</div>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                            <?php echo $ragging['is_active'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Active (Show on website)</label>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Anti Ragging Committee Document</button>
            <a href="admin_dashboard.php#anti-ragging" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>

</html>

<?php
function formatFileSize($bytes) {
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}
?>