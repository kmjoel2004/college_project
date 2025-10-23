<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM about_page WHERE id = $id");
$section = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $section_title = $conn->real_escape_string($_POST['section_title']);
    $content = $conn->real_escape_string($_POST['content']);
    $display_order = intval($_POST['display_order']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $update_sql = "UPDATE about_page SET section_title = '$section_title', content = '$content', display_order = $display_order, is_active = '$is_active'";
    
    // If new file is uploaded
    if (!empty($_FILES["image_path"]["name"])) {
        $upload_dir = "uploads/about/";
        $file_name = basename($_FILES["image_path"]["name"]);
        $file_type = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $new_file_name = "about_" . time() . "_" . rand(1000,9999) . "." . $file_type;
        $target_file = $upload_dir . $new_file_name;
        
        // Check if image file is actual image
        $check = getimagesize($_FILES["image_path"]["tmp_name"]);
        if ($check === false) {
            $_SESSION['error_message'] = "File is not an image.";
            header("Location: edit_about_section.php?id=$id");
            exit();
        }
        
        // Check file size (max 5MB)
        if ($_FILES["image_path"]["size"] > 5000000) {
            $_SESSION['error_message'] = "File is too large. Maximum size is 5MB.";
            header("Location: edit_about_section.php?id=$id");
            exit();
        }
        
        // Allow certain file formats
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($file_type, $allowed_types)) {
            $_SESSION['error_message'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
            header("Location: edit_about_section.php?id=$id");
            exit();
        }
        
        if (move_uploaded_file($_FILES["image_path"]["tmp_name"], $target_file)) {
            // Delete old file if exists
            if ($section['image_path']) {
                $old_file = $upload_dir . $section['image_path'];
                if (file_exists($old_file)) {
                    unlink($old_file);
                }
            }
            $update_sql .= ", image_path = '$new_file_name'";
        }
    }
    
    $update_sql .= " WHERE id = $id";
    
    if ($conn->query($update_sql)) {
        $_SESSION['success_message'] = "About section updated successfully!";
    } else {
        $_SESSION['error_message'] = "Error updating about section: " . $conn->error;
    }
    
    header("Location: admin_dashboard.php#about-page");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit About Section</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Edit About Section</h2>

        <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="section_title" class="form-label">Section Title</label>
                        <input type="text" class="form-control" id="section_title" name="section_title"
                            value="<?php echo $section['section_title']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea class="form-control" id="content" name="content" rows="6"
                            required><?php echo $section['content']; ?></textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="image_path" class="form-label">
                            Current Image:
                            <?php if ($section['image_path']): ?>
                            <span class="text-success"><?php echo $section['image_path']; ?></span>
                            <?php else: ?>
                            <span class="text-muted">No image</span>
                            <?php endif; ?>
                        </label>
                        <input type="file" class="form-control" id="image_path" name="image_path" accept="image/*">
                        <div class="form-text">Leave empty to keep current image</div>
                    </div>
                    <div class="mb-3">
                        <label for="display_order" class="form-label">Display Order</label>
                        <input type="number" class="form-control" id="display_order" name="display_order"
                            value="<?php echo $section['display_order']; ?>">
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                            <?php echo $section['is_active'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Active (Show on website)</label>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Section</button>
            <a href="admin_dashboard.php#about-page" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>

</html>