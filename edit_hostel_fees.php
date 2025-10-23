<?php
// edit_hostel_fees.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: loginpage.html');
    exit;
}
include 'config.php';

// Get existing data
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM hostel_fees WHERE id = $id");
$row = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $academic_year = $_POST['academic_year'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    // Handle file upload if new file is provided
    $file_path = $row['file_path'];
    $file_size = $row['file_size'];
    
    if (isset($_FILES['file_path']) && $_FILES['file_path']['error'] == 0) {
        $target_dir = "uploads/hostel_fees/";
        
        // Delete old file
        $old_file_path = $target_dir . $file_path;
        if (file_exists($old_file_path)) {
            unlink($old_file_path);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["file_path"]["name"], PATHINFO_EXTENSION));
        
        if ($file_extension === 'pdf') {
            $new_filename = 'hostel_fees_' . time() . '_' . uniqid() . '.pdf';
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES["file_path"]["tmp_name"], $target_file)) {
                $file_path = $new_filename;
                $file_size = formatFileSize($_FILES["file_path"]["size"]);
            }
        }
    }

    $stmt = $conn->prepare("UPDATE hostel_fees SET title = ?, description = ?, file_path = ?, file_size = ?, academic_year = ?, is_active = ? WHERE id = ?");
    $stmt->bind_param("sssssii", $title, $description, $file_path, $file_size, $academic_year, $is_active, $id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Hostel fees document updated successfully!";
    } else {
        $_SESSION['error_message'] = "Error updating hostel fees document: " . $conn->error;
    }
    
    $stmt->close();
    header('Location: admin_dashboard.php#hostel-fees');
    exit;
}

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
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Hostel Fees Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Edit Hostel Fees Document</h2>

        <div class="card">
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title *</label>
                                <input type="text" class="form-control" id="title" name="title" required
                                    value="<?php echo htmlspecialchars($row['title']); ?>">
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description"
                                    rows="3"><?php echo htmlspecialchars($row['description']); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="academic_year" class="form-label">Academic Year *</label>
                                <input type="text" class="form-control" id="academic_year" name="academic_year" required
                                    value="<?php echo htmlspecialchars($row['academic_year']); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="file_path" class="form-label">Upload New PDF File (Optional)</label>
                                <input type="file" class="form-control" id="file_path" name="file_path" accept=".pdf">
                                <div class="form-text">
                                    Current file: <?php echo $row['file_path']; ?>
                                    (<?php echo $row['file_size']; ?>)<br>
                                    Leave empty to keep current file.
                                </div>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                    value="1" <?php echo $row['is_active'] ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_active">Active (Show on website)</label>
                            </div>
                            <div class="mb-3">
                                <div class="alert alert-info">
                                    <small>
                                        <strong>Downloads:</strong> <?php echo $row['download_count']; ?> times<br>
                                        <strong>Created:</strong> <?php echo $row['created_at']; ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Document</button>
                    <a href="admin_dashboard.php#hostel-fees" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>