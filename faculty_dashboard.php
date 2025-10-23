<?php
session_start();
include 'config.php';

if (!isset($_SESSION['faculty_logged_in'])) {
    header('Location: student_portal.php');
    exit;
}

// Get faculty info
$faculty_id = $_SESSION['faculty_id'];
$faculty_result = $conn->query("SELECT f.*, d.dept_name FROM faculty_users f JOIN departments d ON f.department_id = d.id WHERE f.id = $faculty_id");
$faculty = $faculty_result->fetch_assoc();

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload_material'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $subject_code = $conn->real_escape_string($_POST['subject_code']);
    $subject_name = $conn->real_escape_string($_POST['subject_name']);
    $semester = intval($_POST['semester']);
    
    // File upload handling
    $upload_dir = "uploads/study_materials/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $file_name = basename($_FILES["study_file"]["name"]);
    $file_type = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $new_file_name = "material_" . time() . "_" . rand(1000,9999) . "." . $file_type;
    $target_file = $upload_dir . $new_file_name;
    
    // Check file size (max 20MB)
    if ($_FILES["study_file"]["size"] > 20000000) {
        $_SESSION['error'] = "File is too large. Maximum size is 20MB.";
    } elseif (move_uploaded_file($_FILES["study_file"]["tmp_name"], $target_file)) {
        $file_size = formatFileSize($_FILES["study_file"]["size"]);
        
        $sql = "INSERT INTO study_materials (title, description, subject_code, subject_name, semester, department_id, faculty_id, file_path, file_size, file_type) 
                VALUES ('$title', '$description', '$subject_code', '$subject_name', $semester, {$_SESSION['department_id']}, $faculty_id, '$new_file_name', '$file_size', '$file_type')";
        
        if ($conn->query($sql)) {
            $_SESSION['success'] = "Study material uploaded successfully!";
        } else {
            $_SESSION['error'] = "Error uploading material: " . $conn->error;
        }
    } else {
        $_SESSION['error'] = "Error uploading file.";
    }
    
    header("Location: faculty_dashboard.php");
    exit();
}

// Get faculty's uploaded materials
$materials_result = $conn->query("
    SELECT * FROM study_materials 
    WHERE faculty_id = $faculty_id 
    ORDER BY upload_date DESC
");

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
    <title>Faculty Dashboard - UCE Panruti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="faculty_dashboard.php">
                <i class="fas fa-university me-2"></i>Faculty Portal
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown">
                            <i class="fas fa-user-tie me-1"></i><?php echo $_SESSION['faculty_name']; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="logout_portal.php"><i
                                        class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Faculty Info</h5>
                        <p class="mb-1"><strong>Name:</strong> <?php echo $faculty['faculty_name']; ?></p>
                        <p class="mb-1"><strong>Department:</strong> <?php echo $faculty['dept_name']; ?></p>
                        <p class="mb-1"><strong>Username:</strong> <?php echo $faculty['username']; ?></p>
                        <p class="mb-0"><strong>Email:</strong> <?php echo $faculty['email']; ?></p>
                    </div>
                </div>

                <!-- Upload Form -->
                <div class="card mt-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Upload Study Material</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title *</label>
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="subject_code" class="form-label">Subject Code</label>
                                        <input type="text" class="form-control" id="subject_code" name="subject_code">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="subject_name" class="form-label">Subject Name</label>
                                        <input type="text" class="form-control" id="subject_name" name="subject_name">
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="semester" class="form-label">Semester</label>
                                <select class="form-control" id="semester" name="semester" required>
                                    <option value="">Select Semester</option>
                                    <?php for ($i = 1; $i <= 8; $i++): ?>
                                    <option value="<?php echo $i; ?>">Semester <?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="study_file" class="form-label">Upload File *</label>
                                <input type="file" class="form-control" id="study_file" name="study_file" required>
                                <div class="form-text">PDF, DOC, PPT files allowed (Max 20MB)</div>
                            </div>
                            <button type="submit" name="upload_material" class="btn btn-primary w-100">Upload
                                Material</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <h3>My Uploaded Materials</h3>

                <?php if ($materials_result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Subject</th>
                                <th>Semester</th>
                                <th>Upload Date</th>
                                <th>Downloads</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($material = $materials_result->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo $material['title']; ?></strong></td>
                                <td><?php echo $material['subject_name']; ?> (<?php echo $material['subject_code']; ?>)
                                </td>
                                <td><span class="badge bg-primary">Sem <?php echo $material['semester']; ?></span></td>
                                <td><?php echo date('M j, Y', strtotime($material['upload_date'])); ?></td>
                                <td><span class="badge bg-success"><?php echo $material['download_count']; ?></span>
                                </td>
                                <td>
                                    <?php if ($material['is_active']): ?>
                                    <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="download_material.php?id=<?php echo $material['id']; ?>"
                                        class="btn btn-sm btn-primary">
                                        <i class="fas fa-download me-1"></i>Download
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <h5>No materials uploaded yet.</h5>
                    <p class="mb-0">Use the form to upload your first study material.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>