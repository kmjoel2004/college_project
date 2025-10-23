<?php
// manage_admission.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
include 'config.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $academic_year = $_POST['academic_year'];
    $content_type = $_POST['content_type'];
    $redirect_url = $_POST['redirect_url'];
    $display_order = $_POST['display_order'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    // Handle file upload
    $file_path = '';
    if (isset($_FILES['file_path']) && $_FILES['file_path']['error'] == 0) {
        $target_dir = "uploads/admission/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["file_path"]["name"], PATHINFO_EXTENSION));
        $allowed_extensions = array("pdf", "doc", "docx");
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = 'admission_' . time() . '_' . uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES["file_path"]["tmp_name"], $target_file)) {
                $file_path = $new_filename;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO admission_content (title, academic_year, file_path, content_type, redirect_url, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssii", $title, $academic_year, $file_path, $content_type, $redirect_url, $display_order, $is_active);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Admission content added successfully!";
    } else {
        $_SESSION['error_message'] = "Error adding admission content: " . $conn->error;
    }
    
    $stmt->close();
    header('Location: manage_admission.php');
    exit;
}

// Handle delete
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM admission_content WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Admission content deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Error deleting admission content: " . $conn->error;
    }
    
    $stmt->close();
    header('Location: manage_admission.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Admission Content</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container mt-4">
        <h2>Manage Admission Content</h2>

        <!-- Success/Error Messages -->
        <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Add New Admission Content Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Add New Admission Content</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title *</label>
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="academic_year" class="form-label">Academic Year *</label>
                                <input type="text" class="form-control" id="academic_year" name="academic_year"
                                    placeholder="e.g., 2025-2026" required>
                            </div>
                            <div class="mb-3">
                                <label for="content_type" class="form-label">Content Type *</label>
                                <select class="form-control" id="content_type" name="content_type" required>
                                    <option value="pdf">PDF Document</option>
                                    <option value="link">External Link</option>
                                    <option value="text">Text Content</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3" id="fileUploadSection">
                                <label for="file_path" class="form-label">Upload File (PDF/DOC)</label>
                                <input type="file" class="form-control" id="file_path" name="file_path"
                                    accept=".pdf,.doc,.docx">
                            </div>
                            <div class="mb-3" id="urlSection" style="display: none;">
                                <label for="redirect_url" class="form-label">Redirect URL</label>
                                <input type="url" class="form-control" id="redirect_url" name="redirect_url"
                                    placeholder="https://example.com">
                            </div>
                            <div class="mb-3">
                                <label for="display_order" class="form-label">Display Order</label>
                                <input type="number" class="form-control" id="display_order" name="display_order"
                                    value="0">
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                    value="1" checked>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Content</button>
                </form>
            </div>
        </div>

        <!-- Existing Admission Content -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Existing Admission Content</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Academic Year</th>
                                <th>Type</th>
                                <th>File/Link</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query("SELECT * FROM admission_content ORDER BY academic_year DESC, display_order ASC");
                            while ($row = $result->fetch_assoc()) {
                                $status_badge = $row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                                $file_link = '';
                                
                                if ($row['content_type'] === 'pdf' && !empty($row['file_path'])) {
                                    $file_link = '<a href="uploads/admission/' . $row['file_path'] . '" target="_blank" class="btn btn-sm btn-outline-primary">View PDF</a>';
                                } elseif ($row['content_type'] === 'link' && !empty($row['redirect_url'])) {
                                    $file_link = '<a href="' . $row['redirect_url'] . '" target="_blank" class="btn btn-sm btn-outline-info">Visit Link</a>';
                                } else {
                                    $file_link = '<span class="text-muted">No file/link</span>';
                                }
                                
                                echo "<tr>
                                    <td>{$row['title']}</td>
                                    <td><strong>{$row['academic_year']}</strong></td>
                                    <td><span class='badge bg-primary'>" . strtoupper($row['content_type']) . "</span></td>
                                    <td>{$file_link}</td>
                                    <td>{$row['display_order']}</td>
                                    <td>{$status_badge}</td>
                                    <td>
                                        <a href='edit_admission.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                        <a href='manage_admission.php?delete_id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                    </td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const contentTypeSelect = document.getElementById('content_type');
        const fileUploadSection = document.getElementById('fileUploadSection');
        const urlSection = document.getElementById('urlSection');

        function toggleSections() {
            if (contentTypeSelect.value === 'pdf') {
                fileUploadSection.style.display = 'block';
                urlSection.style.display = 'none';
                document.getElementById('file_path').required = true;
                document.getElementById('redirect_url').required = false;
            } else if (contentTypeSelect.value === 'link') {
                fileUploadSection.style.display = 'none';
                urlSection.style.display = 'block';
                document.getElementById('file_path').required = false;
                document.getElementById('redirect_url').required = true;
            } else {
                fileUploadSection.style.display = 'none';
                urlSection.style.display = 'none';
                document.getElementById('file_path').required = false;
                document.getElementById('redirect_url').required = false;
            }
        }

        // Initial toggle
        toggleSections();

        // Add event listener
        contentTypeSelect.addEventListener('change', toggleSections);
    });
    </script>
</body>

</html>