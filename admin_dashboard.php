<?php
// admin_dashboard.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .dashboard-container {
        padding: 20px;
    }

    .nav-tabs {
        margin-bottom: 20px;
    }

    /* Add active tab styling */
    .nav-tabs .nav-link.active {
        font-weight: bold;
        background-color: #f8f9fa;
        border-bottom-color: #f8f9fa;
    }

    .badge-url {
        background-color: #6f42c1;
    }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <h1>Admin Dashboard</h1>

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

        <ul class="nav nav-tabs" id="adminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="announcements-tab" data-bs-toggle="tab"
                    data-bs-target="#announcements" type="button" role="tab" aria-controls="announcements"
                    aria-selected="true">Announcements</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="news-tab" data-bs-toggle="tab" data-bs-target="#news" type="button"
                    role="tab" aria-controls="news" aria-selected="false">News & Events</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="faculty-tab" data-bs-toggle="tab" data-bs-target="#faculty" type="button"
                    role="tab" aria-controls="faculty" aria-selected="false">Faculty Management</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="gallery-tab" data-bs-toggle="tab" data-bs-target="#gallery" type="button"
                    role="tab" aria-controls="gallery" aria-selected="false">Gallery</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="admin-profiles-tab" data-bs-toggle="tab" data-bs-target="#admin-profiles"
                    type="button" role="tab" aria-controls="admin-profiles" aria-selected="false">Administrative
                    Profiles</button>
            </li>
            <!-- NEW TABS -->
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="admission-tab" data-bs-toggle="tab" data-bs-target="#admission"
                    type="button" role="tab" aria-controls="admission" aria-selected="false">Admission Content</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="aicet-tab" data-bs-toggle="tab" data-bs-target="#aicet" type="button"
                    role="tab" aria-controls="aicet" aria-selected="false">AICET Content</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="downloads-tab" data-bs-toggle="tab" data-bs-target="#downloads"
                    type="button" role="tab" aria-controls="downloads" aria-selected="false">Downloads
                    Management</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="hostel-fees-tab" data-bs-toggle="tab" data-bs-target="#hostel-fees"
                    type="button" role="tab" aria-controls="hostel-fees" aria-selected="false">Hostel Fees
                    Management</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="internal-committee-tab" data-bs-toggle="tab"
                    data-bs-target="#internal-committee" type="button" role="tab" aria-controls="internal-committee"
                    aria-selected="false">Internal Committee</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="mandatory-disclosure-tab" data-bs-toggle="tab"
                    data-bs-target="#mandatory-disclosure" type="button" role="tab" aria-controls="mandatory-disclosure"
                    aria-selected="false">Mandatory Disclosure</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="grievance-committee-tab" data-bs-toggle="tab"
                    data-bs-target="#grievance-committee" type="button" role="tab" aria-controls="grievance-committee"
                    aria-selected="false">Grievance Committee</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="iqac-tab" data-bs-toggle="tab" data-bs-target="#iqac" type="button"
                    role="tab" aria-controls="iqac" aria-selected="false">Internal Quality Assurance (IQAC)</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="scst-tab" data-bs-toggle="tab" data-bs-target="#scst" type="button"
                    role="tab" aria-controls="scst" aria-selected="false">SC/ST Committee</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="innovation-cell-tab" data-bs-toggle="tab" data-bs-target="#innovation-cell"
                    type="button" role="tab" aria-controls="innovation-cell" aria-selected="false">Innovation
                    Cell</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="student-grievance-tab" data-bs-toggle="tab"
                    data-bs-target="#student-grievance" type="button" role="tab" aria-controls="student-grievance"
                    aria-selected="false">Student Grievance Cell</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="anti-ragging-tab" data-bs-toggle="tab" data-bs-target="#anti-ragging"
                    type="button" role="tab" aria-controls="anti-ragging" aria-selected="false">Anti Ragging
                    Committee</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="hostel-tab" data-bs-toggle="tab" data-bs-target="#hostel" type="button"
                    role="tab" aria-controls="hostel" aria-selected="false">Hostel</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="portal-users-tab" data-bs-toggle="tab" data-bs-target="#portal-users"
                    type="button" role="tab" aria-controls="portal-users" aria-selected="false">Portal Users</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="about-page-tab" data-bs-toggle="tab" data-bs-target="#about-page"
                    type="button" role="tab" aria-controls="about-page" aria-selected="false">About Page</button>
            </li>

        </ul>

        <div class="tab-content" id="adminTabsContent">
            <!-- Announcements Tab -->
            <div class="tab-pane fade show active" id="announcements" role="tabpanel"
                aria-labelledby="announcements-tab">
                <h3>Manage Announcements</h3>
                <form method="POST" action="update_announcement.php">
                    <div class="mb-3">
                        <label for="announcement" class="form-label">Announcement Text</label>
                        <textarea class="form-control" id="announcement" name="announcement" rows="3" required><?php
                            $result = $conn->query("SELECT content FROM announcements WHERE id = 1");
                            if ($result->num_rows > 0) {
                                $row = $result->fetch_assoc();
                                echo htmlspecialchars(trim($row['content']));
                            } else {
                                echo "2025 Admissions Open | Last date for application submission: October 30, 2025 | Entrance exam scheduled for November 15, 2025";
                            }
                            ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Announcement</button>
                </form>
            </div>

            <!-- News & Events Tab -->
            <div class="tab-pane fade" id="news" role="tabpanel" aria-labelledby="news-tab">
                <h3>Manage News & Events</h3>
                <a href="add_news.php" class="btn btn-success mb-3">Add New News/Event</a>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Redirect</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM news_events ORDER BY date DESC");
                        while ($row = $result->fetch_assoc()) {
                            $redirect_badge = '';
                            if (!empty($row['redirect_url'])) {
                                $redirect_badge = '<span class="badge badge-url">URL</span>';
                                if ($row['target_blank']) {
                                    $redirect_badge .= ' <span class="badge bg-info">New Tab</span>';
                                }
                            }
                            
                            echo "<tr>
                                <td>{$row['title']}</td>
                                <td><span class='badge bg-" . ($row['type'] == 'news' ? 'primary' : 'success') . "'>{$row['type']}</span></td>
                                <td>{$row['date']}</td>
                                <td>{$redirect_badge}</td>
                                <td>
                                    <a href='edit_news.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                    <a href='delete_news.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Faculty Management Tab -->
            <div class="tab-pane fade" id="faculty" role="tabpanel" aria-labelledby="faculty-tab">
                <h3>Manage Faculty</h3>
                <a href="add_faculty.php" class="btn btn-success mb-3">Add New Faculty</a>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM faculty ORDER BY department, name");
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td>{$row['name']}</td>
                                <td>{$row['department']}</td>
                                <td>{$row['designation']}</td>
                                <td>
                                    <a href='edit_faculty.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                    <a href='delete_faculty.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Gallery Tab -->
            <div class="tab-pane fade" id="gallery" role="tabpanel" aria-labelledby="gallery-tab">
                <h3>Manage Gallery</h3>
                <form method="POST" action="upload_image.php" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="image" class="form-label">Upload Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label for="caption" class="form-label">Caption</label>
                        <input type="text" class="form-control" id="caption" name="caption">
                    </div>
                    <button type="submit" class="btn btn-primary">Upload Image</button>
                </form>

                <div class="row mt-4">
                    <?php
                    $result = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
                    while ($row = $result->fetch_assoc()) {
                        echo "<div class='col-md-4 mb-3'>
                            <div class='card'>
                                <img src='uploads/{$row['image_path']}' class='card-img-top' alt='{$row['caption']}'>
                                <div class='card-body'>
                                    <p class='card-text'>{$row['caption']}</p>
                                    <a href='delete_image.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                </div>
                            </div>
                        </div>";
                    }
                    ?>
                </div>
            </div>

            <!-- Administrative Profiles Tab -->
            <div class="tab-pane fade" id="admin-profiles" role="tabpanel" aria-labelledby="admin-profiles-tab">
                <h3>Manage Administrative Profiles</h3>
                <a href="add_admin_profile.php" class="btn btn-success mb-3">Add New Administrative Profile</a>

                <?php
                // Check if table exists, if not create it
                $table_check = $conn->query("SHOW TABLES LIKE 'administrative_profiles'");
                if ($table_check->num_rows == 0) {
                    echo "<div class='alert alert-warning'>
                        <strong>Note:</strong> The administrative profiles table doesn't exist yet. It will be created when you add your first profile.
                    </div>";
                }
                ?>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Position</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Contact</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Check if table exists before querying
                        $table_check = $conn->query("SHOW TABLES LIKE 'administrative_profiles'");
                        if ($table_check->num_rows > 0) {
                            $result = $conn->query("SELECT * FROM administrative_profiles ORDER BY 
                                CASE position 
                                    WHEN 'vice_chancellor' THEN 1
                                    WHEN 'registrar' THEN 2
                                    WHEN 'director_ccc' THEN 3
                                    WHEN 'dean' THEN 4
                                    ELSE 5
                                END");
                            
                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $position_display = ucwords(str_replace('_', ' ', $row['position']));
                                    if ($row['position'] === 'director_ccc') {
                                        $position_display = 'Director (CCC)';
                                    } elseif ($row['position'] === 'dean') {
                                        $position_display = 'Dean';
                                    }
                                    
                                    echo "<tr>
                                        <td><strong>{$position_display}</strong></td>
                                        <td>{$row['name']}</td>
                                        <td>{$row['designation']}</td>
                                        <td>{$row['contact_number']}</td>
                                        <td>
                                            <a href='edit_admin_profile.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                            <a href='delete_admin_profile.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center'>No administrative profiles found. <a href='add_admin_profile.php'>Add the first profile</a></td></tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center'>Table not created yet. <a href='add_admin_profile.php'>Add the first profile</a> to create the table.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- NEW: Admission Content Tab -->
            <div class="tab-pane fade" id="admission" role="tabpanel" aria-labelledby="admission-tab">
                <h3>Manage Admission Content</h3>
                <a href="manage_admission.php" class="btn btn-success mb-3">Manage Admission Content</a>

                <div class="alert alert-info">
                    <strong>Note:</strong> Use the button above to add, edit, or delete admission content for
                    different
                    academic years.
                </div>

                <h4>Current Admission Content</h4>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Academic Year</th>
                            <th>Type</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM admission_content WHERE is_active = 1 ORDER BY academic_year DESC, display_order ASC LIMIT 10");
                        while ($row = $result->fetch_assoc()) {
                            $status_badge = $row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                            
                            echo "<tr>
                                <td>{$row['title']}</td>
                                <td><strong>{$row['academic_year']}</strong></td>
                                <td><span class='badge bg-primary'>" . strtoupper($row['content_type']) . "</span></td>
                                <td>{$status_badge}</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- NEW: AICET Content Tab -->
            <div class="tab-pane fade" id="aicet" role="tabpanel" aria-labelledby="aicet-tab">
                <h3>Manage AICET Content</h3>
                <a href="manage_aicet.php" class="btn btn-success mb-3">Manage AICET Content</a>

                <div class="alert alert-info">
                    <strong>Note:</strong> Use the button above to add, edit, or delete AICET content for
                    different
                    academic years.
                </div>

                <h4>Current AICET Content</h4>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Academic Year</th>
                            <th>Type</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM aicet_content WHERE is_active = 1 ORDER BY academic_year DESC, display_order ASC LIMIT 10");
                        while ($row = $result->fetch_assoc()) {
                            $status_badge = $row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                            
                            echo "<tr>
                                <td>{$row['title']}</td>
                                <td><strong>{$row['academic_year']}</strong></td>
                                <td><span class='badge bg-primary'>" . strtoupper($row['content_type']) . "</span></td>
                                <td>{$status_badge}</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <!-- Downloads Management Tab -->
            <div class="tab-pane fade" id="downloads" role="tabpanel" aria-labelledby="downloads-tab">
                <h3>Manage Downloads</h3>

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

                <!-- Add New Download Form -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Add New Download</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="add_download.php" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title *</label>
                                        <input type="text" class="form-control" id="title" name="title" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description"
                                            rows="3"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="category" class="form-label">Category</label>
                                        <input type="text" class="form-control" id="category" name="category"
                                            placeholder="e.g., Staff Forms, Student Forms">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="academic_year" class="form-label">Academic Year</label>
                                        <input type="text" class="form-control" id="academic_year" name="academic_year"
                                            placeholder="e.g., 2024-2025">
                                    </div>
                                    <div class="mb-3">
                                        <label for="file_path" class="form-label">Upload File *</label>
                                        <input type="file" class="form-control" id="file_path" name="file_path"
                                            accept=".pdf,.doc,.docx,.xls,.xlsx,.zip,.rar" required>
                                        <div class="form-text">Allowed formats: PDF, DOC, DOCX, XLS, XLSX, ZIP,
                                            RAR
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="display_order" class="form-label">Display Order</label>
                                        <input type="number" class="form-control" id="display_order"
                                            name="display_order" value="0">
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                            value="1" checked>
                                        <label class="form-check-label" for="is_active">Active</label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Download</button>
                        </form>
                    </div>
                </div>

                <!-- Existing Downloads -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Existing Downloads</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>File</th>
                                        <th>Downloads</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                        $result = $conn->query("SELECT * FROM downloads ORDER BY display_order, title");
                        while ($row = $result->fetch_assoc()) {
                            $status_badge = $row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                            $file_icon = getFileIcon($row['file_type']);
                            
                            echo "<tr>
                                <td><strong>{$row['title']}</strong></td>
                                <td>{$row['description']}</td>
                                <td>
                                    <i class='{$file_icon} me-1'></i>
                                    {$row['file_path']} <br>
                                    <small class='text-muted'>{$row['file_size']}</small>
                                </td>
                                <td><span class='badge bg-success'>{$row['download_count']}</span></td>
                                <td>{$status_badge}</td>
                                <td>
                                    <a href='edit_download.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                    <a href='delete_download.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                </td>
                            </tr>";
                        }
                        
                        function getFileIcon($file_type) {
                            switch(strtolower($file_type)) {
                                case 'pdf': return 'fas fa-file-pdf text-danger';
                                case 'doc':
                                case 'docx': return 'fas fa-file-word text-primary';
                                case 'xls':
                                case 'xlsx': return 'fas fa-file-excel text-success';
                                case 'zip':
                                case 'rar': return 'fas fa-file-archive text-warning';
                                default: return 'fas fa-file text-secondary';
                            }
                        }
                        ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Hostel Fees Management Tab -->
            <div class="tab-pane fade" id="hostel-fees" role="tabpanel" aria-labelledby="hostel-fees-tab">
                <h3>Manage Hostel Fees Documents</h3>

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

                <!-- Add New Hostel Fees Document -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Add New Hostel Fees Document</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="add_hostel_fees.php" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title *</label>
                                        <input type="text" class="form-control" id="title" name="title" required
                                            placeholder="e.g., Hostel Fees Structure 2024-2025">
                                    </div>
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="3"
                                            placeholder="Brief description of the document"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="academic_year" class="form-label">Academic Year *</label>
                                        <input type="text" class="form-control" id="academic_year" name="academic_year"
                                            required placeholder="e.g., 2024-2025">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="file_path" class="form-label">Upload PDF File *</label>
                                        <input type="file" class="form-control" id="file_path" name="file_path"
                                            accept=".pdf" required>
                                        <div class="form-text">Only PDF files are allowed for hostel fees
                                            documents
                                        </div>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                            value="1" checked>
                                        <label class="form-check-label" for="is_active">Active (Show on
                                            website)</label>
                                    </div>
                                    <div class="alert alert-info">
                                        <small>
                                            <strong>Note:</strong> Only one document should be active per
                                            academic year.
                                            When adding a new document for current year, deactivate previous
                                            year's
                                            document.
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Hostel Fees Document</button>
                        </form>
                    </div>
                </div>

                <!-- Existing Hostel Fees Documents -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Existing Hostel Fees Documents</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Academic Year</th>
                                        <th>Description</th>
                                        <th>File</th>
                                        <th>Downloads</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                        $result = $conn->query("SELECT * FROM hostel_fees ORDER BY academic_year DESC, id DESC");
                        while ($row = $result->fetch_assoc()) {
                            $status_badge = $row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                            
                            echo "<tr>
                                <td><strong>{$row['title']}</strong></td>
                                <td><span class='badge bg-primary'>{$row['academic_year']}</span></td>
                                <td>{$row['description']}</td>
                                <td>
                                    <i class='fas fa-file-pdf text-danger me-1'></i>
                                    {$row['file_path']} <br>
                                    <small class='text-muted'>{$row['file_size']}</small>
                                </td>
                                <td><span class='badge bg-success'>{$row['download_count']}</span></td>
                                <td>{$status_badge}</td>
                                <td>
                                    <a href='edit_hostel_fees.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                    <a href='delete_hostel_fees.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                </td>
                            </tr>";
                        }
                        ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Internal Committee Management Tab -->
            <div class="tab-pane fade" id="internal-committee" role="tabpanel" aria-labelledby="internal-committee-tab">
                <h3>Manage Internal Committee</h3>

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

                <!-- Active Committee -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Active Committee</h5>
                    </div>
                    <div class="card-body">
                        <?php
            $active_committee = $conn->query("SELECT * FROM internal_committees WHERE is_active = 1 LIMIT 1");
            if ($active_committee->num_rows > 0):
                $committee = $active_committee->fetch_assoc();
            ?>
                        <h6><?php echo $committee['committee_name']; ?></h6>
                        <?php if ($committee['academic_year']): ?>
                        <p><strong>Academic Year:</strong> <?php echo $committee['academic_year']; ?></p>
                        <?php endif; ?>
                        <?php if ($committee['description']): ?>
                        <p><?php echo $committee['description']; ?></p>
                        <?php endif; ?>
                        <a href="manage_committee_members.php?committee_id=<?php echo $committee['id']; ?>"
                            class="btn btn-success">Manage Members</a>
                        <a href="edit_committee.php?id=<?php echo $committee['id']; ?>" class="btn btn-warning">Edit
                            Committee</a>
                        <?php else: ?>
                        <p>No active committee defined.</p>
                        <a href="add_committee.php" class="btn btn-primary">Create New Committee</a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- All Committees -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">All Committees</h5>
                    </div>
                    <div class="card-body">
                        <?php
            $all_committees = $conn->query("SELECT * FROM internal_committees ORDER BY is_active DESC, academic_year DESC");
            
            if ($all_committees->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Committee Name</th>
                                        <th>Academic Year</th>
                                        <th>Status</th>
                                        <th>Members</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($committee_row = $all_committees->fetch_assoc()): 
                                $members_count = $conn->query("SELECT COUNT(*) as count FROM committee_members WHERE committee_id = {$committee_row['id']}")->fetch_assoc()['count'];
                                $status_badge = $committee_row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                            ?>
                                    <tr>
                                        <td><strong><?php echo $committee_row['committee_name']; ?></strong>
                                        </td>
                                        <td><?php echo $committee_row['academic_year']; ?></td>
                                        <td><?php echo $status_badge; ?></td>
                                        <td><span class="badge bg-primary"><?php echo $members_count; ?>
                                                members</span>
                                        </td>
                                        <td>
                                            <a href="manage_committee_members.php?committee_id=<?php echo $committee_row['id']; ?>"
                                                class="btn btn-sm btn-success">Members</a>
                                            <a href="edit_committee.php?id=<?php echo $committee_row['id']; ?>"
                                                class="btn btn-sm btn-warning">Edit</a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <p class="text-muted">No committees found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- Mandatory Disclosure Tab -->
            <div class="tab-pane fade" id="mandatory-disclosure" role="tabpanel"
                aria-labelledby="mandatory-disclosure-tab">
                <h3>Manage Mandatory Disclosure</h3>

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

                <!-- Add New Mandatory Disclosure -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Add New Mandatory Disclosure</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="add_mandatory_disclosure.php" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title *</label>
                                        <input type="text" class="form-control" id="title" name="title" required
                                            placeholder="e.g., Mandatory Disclosure 2024-2025">
                                    </div>
                                    <div class="mb-3">
                                        <label for="academic_year" class="form-label">Academic Year *</label>
                                        <input type="text" class="form-control" id="academic_year" name="academic_year"
                                            required placeholder="e.g., 2024-2025">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="file_path" class="form-label">Upload PDF File *</label>
                                        <input type="file" class="form-control" id="file_path" name="file_path"
                                            accept=".pdf" required>
                                        <div class="form-text">Only PDF files are allowed for mandatory
                                            disclosure</div>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                            value="1" checked>
                                        <label class="form-check-label" for="is_active">Active (Show on
                                            website)</label>
                                    </div>
                                    <div class="alert alert-info">
                                        <small>
                                            <strong>Note:</strong> Only one document should be active per
                                            academic year.
                                            When adding a new document for current year, deactivate previous
                                            year's
                                            document.
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Mandatory Disclosure</button>
                        </form>
                    </div>
                </div>

                <!-- Existing Mandatory Disclosures -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Existing Mandatory Disclosures</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Academic Year</th>
                                        <th>File</th>
                                        <th>Downloads</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                        $result = $conn->query("SELECT * FROM mandatory_disclosures ORDER BY academic_year DESC, id DESC");
                        while ($row = $result->fetch_assoc()) {
                            $status_badge = $row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                            
                            echo "<tr>
                                <td><strong>{$row['title']}</strong></td>
                                <td><span class='badge bg-primary'>{$row['academic_year']}</span></td>
                                <td>
                                    <i class='fas fa-file-pdf text-danger me-1'></i>
                                    {$row['file_path']} <br>
                                    <small class='text-muted'>{$row['file_size']}</small>
                                </td>
                                <td><span class='badge bg-success'>{$row['download_count']}</span></td>
                                <td>{$status_badge}</td>
                                <td>
                                    <a href='edit_mandatory_disclosure.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                    <a href='delete_mandatory_disclosure.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                </td>
                            </tr>";
                        }
                        ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Grievance Committee Management Tab -->
            <div class="tab-pane fade" id="grievance-committee" role="tabpanel"
                aria-labelledby="grievance-committee-tab">
                <h3>Manage Grievance Redressal Committee</h3>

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

                <!-- Active Committee -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Active Grievance Committee</h5>
                    </div>
                    <div class="card-body">
                        <?php
            $active_committee = $conn->query("SELECT * FROM grievance_committees WHERE is_active = 1 LIMIT 1");
            if ($active_committee->num_rows > 0):
                $committee = $active_committee->fetch_assoc();
            ?>
                        <h6><?php echo $committee['committee_name']; ?></h6>
                        <?php if ($committee['academic_year']): ?>
                        <p><strong>Academic Year:</strong> <?php echo $committee['academic_year']; ?></p>
                        <?php endif; ?>
                        <?php if ($committee['description']): ?>
                        <p><?php echo $committee['description']; ?></p>
                        <?php endif; ?>
                        <a href="manage_grievance_members.php?committee_id=<?php echo $committee['id']; ?>"
                            class="btn btn-success">Manage Members</a>
                        <a href="edit_grievance_committee.php?id=<?php echo $committee['id']; ?>"
                            class="btn btn-warning">Edit Committee</a>
                        <?php else: ?>
                        <p>No active grievance committee defined.</p>
                        <a href="add_grievance_committee.php" class="btn btn-primary">Create New Committee</a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- All Committees -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">All Grievance Committees</h5>
                    </div>
                    <div class="card-body">
                        <?php
            $all_committees = $conn->query("SELECT * FROM grievance_committees ORDER BY is_active DESC, academic_year DESC");
            
            if ($all_committees->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Committee Name</th>
                                        <th>Academic Year</th>
                                        <th>Status</th>
                                        <th>Members</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($committee_row = $all_committees->fetch_assoc()): 
                                $members_count = $conn->query("SELECT COUNT(*) as count FROM grievance_members WHERE committee_id = {$committee_row['id']}")->fetch_assoc()['count'];
                                $status_badge = $committee_row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                            ?>
                                    <tr>
                                        <td><strong><?php echo $committee_row['committee_name']; ?></strong>
                                        </td>
                                        <td><?php echo $committee_row['academic_year']; ?></td>
                                        <td><?php echo $status_badge; ?></td>
                                        <td><span class="badge bg-primary"><?php echo $members_count; ?>
                                                members</span>
                                        </td>
                                        <td>
                                            <a href="manage_grievance_members.php?committee_id=<?php echo $committee_row['id']; ?>"
                                                class="btn btn-sm btn-success">Members</a>
                                            <a href="edit_grievance_committee.php?id=<?php echo $committee_row['id']; ?>"
                                                class="btn btn-sm btn-warning">Edit</a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <p class="text-muted">No grievance committees found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- Internal Quality Assurance (IQAC) Tab -->
            <div class="tab-pane fade" id="iqac" role="tabpanel" aria-labelledby="iqac-tab">
                <h3>Manage Internal Quality Assurance (IQAC) Documents</h3>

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

                <!-- Add New IQAC Document -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Add New IQAC Document</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="add_iqac.php" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title *</label>
                                        <input type="text" class="form-control" id="title" name="title" required
                                            placeholder="e.g., IQAC Report 2024-2025">
                                    </div>
                                    <div class="mb-3">
                                        <label for="academic_year" class="form-label">Academic Year *</label>
                                        <input type="text" class="form-control" id="academic_year" name="academic_year"
                                            required placeholder="e.g., 2024-2025">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="file_path" class="form-label">Upload PDF File *</label>
                                        <input type="file" class="form-control" id="file_path" name="file_path"
                                            accept=".pdf" required>
                                        <div class="form-text">Only PDF files are allowed for IQAC documents
                                        </div>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                            value="1" checked>
                                        <label class="form-check-label" for="is_active">Active (Show on
                                            website)</label>
                                    </div>
                                    <div class="alert alert-info">
                                        <small>
                                            <strong>Note:</strong> Multiple documents can be active. Use titles
                                            to
                                            distinguish between different types of IQAC documents.
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Add IQAC Document</button>
                        </form>
                    </div>
                </div>

                <!-- Existing IQAC Documents -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Existing IQAC Documents</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Academic Year</th>
                                        <th>File</th>
                                        <th>Downloads</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                        $result = $conn->query("SELECT * FROM iqac_documents ORDER BY academic_year DESC, title ASC");
                        while ($row = $result->fetch_assoc()) {
                            $status_badge = $row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                            
                            echo "<tr>
                                <td><strong>{$row['title']}</strong></td>
                                <td><span class='badge bg-primary'>{$row['academic_year']}</span></td>
                                <td>
                                    <i class='fas fa-file-pdf text-danger me-1'></i>
                                    {$row['file_path']} <br>
                                    <small class='text-muted'>{$row['file_size']}</small>
                                </td>
                                <td><span class='badge bg-success'>{$row['download_count']}</span></td>
                                <td>{$status_badge}</td>
                                <td>
                                    <a href='edit_iqac.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                    <a href='delete_iqac.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                </td>
                            </tr>";
                        }
                        ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- SC/ST Committee Tab -->
            <div class="tab-pane fade" id="scst" role="tabpanel" aria-labelledby="scst-tab">
                <h3>Manage SC/ST Internal Complaints Committee</h3>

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

                <!-- Active Committee -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Active SC/ST Committee</h5>
                    </div>
                    <div class="card-body">
                        <?php
            $active_committee = $conn->query("SELECT * FROM scst_committee WHERE is_active = 1 LIMIT 1");
            if ($active_committee->num_rows > 0):
                $committee = $active_committee->fetch_assoc();
            ?>
                        <h6>Academic Year: <?php echo $committee['academic_year']; ?></h6>
                        <p><strong>Nodal Officer:</strong> <?php echo $committee['nodal_officer_name']; ?></p>
                        <p><strong>Designation:</strong> <?php echo $committee['nodal_officer_designation']; ?>
                        </p>
                        <p><strong>Department:</strong> <?php echo $committee['nodal_officer_department']; ?>
                        </p>

                        <a href="manage_scst_members.php?committee_id=<?php echo $committee['id']; ?>"
                            class="btn btn-success">Manage Committee Members</a>
                        <a href="edit_scst_committee.php?id=<?php echo $committee['id']; ?>"
                            class="btn btn-warning">Edit Committee</a>
                        <?php else: ?>
                        <p>No active SC/ST committee defined.</p>
                        <a href="add_scst_committee.php" class="btn btn-primary">Create New Committee</a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- All Committees -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">All SC/ST Committees</h5>
                    </div>
                    <div class="card-body">
                        <?php
            $all_committees = $conn->query("SELECT * FROM scst_committee ORDER BY is_active DESC, academic_year DESC");
            
            if ($all_committees->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Academic Year</th>
                                        <th>Nodal Officer</th>
                                        <th>Department</th>
                                        <th>Status</th>
                                        <th>Members</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($committee_row = $all_committees->fetch_assoc()): 
                                $members_count = $conn->query("SELECT COUNT(*) as count FROM scst_committee_members WHERE committee_id = {$committee_row['id']}")->fetch_assoc()['count'];
                                $status_badge = $committee_row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                            ?>
                                    <tr>
                                        <td><strong><?php echo $committee_row['academic_year']; ?></strong></td>
                                        <td><?php echo $committee_row['nodal_officer_name']; ?></td>
                                        <td><?php echo $committee_row['nodal_officer_department']; ?></td>
                                        <td><?php echo $status_badge; ?></td>
                                        <td><span class="badge bg-primary"><?php echo $members_count; ?>
                                                members</span>
                                        </td>
                                        <td>
                                            <a href="manage_scst_members.php?committee_id=<?php echo $committee_row['id']; ?>"
                                                class="btn btn-sm btn-success">Members</a>
                                            <a href="edit_scst_committee.php?id=<?php echo $committee_row['id']; ?>"
                                                class="btn btn-sm btn-warning">Edit</a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <p class="text-muted">No SC/ST committees found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- Innovation Cell Tab -->
            <div class="tab-pane fade" id="innovation-cell" role="tabpanel" aria-labelledby="innovation-cell-tab">
                <h3>Manage Innovation Cell Documents</h3>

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

                <!-- Add New Innovation Cell Document -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Add New Innovation Cell Document</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="add_innovation_cell.php" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title *</label>
                                        <input type="text" class="form-control" id="title" name="title" required
                                            placeholder="e.g., Innovation Cell Report 2024-2025">
                                    </div>
                                    <div class="mb-3">
                                        <label for="academic_year" class="form-label">Academic Year *</label>
                                        <input type="text" class="form-control" id="academic_year" name="academic_year"
                                            required placeholder="e.g., 2024-2025">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="file_path" class="form-label">Upload PDF File *</label>
                                        <input type="file" class="form-control" id="file_path" name="file_path"
                                            accept=".pdf" required>
                                        <div class="form-text">Only PDF files are allowed for Innovation Cell
                                            documents
                                        </div>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                            value="1" checked>
                                        <label class="form-check-label" for="is_active">Active (Show on
                                            website)</label>
                                    </div>
                                    <div class="alert alert-info">
                                        <small>
                                            <strong>Note:</strong> Multiple documents can be active. Use titles
                                            to
                                            distinguish between different types of Innovation Cell documents.
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Innovation Cell Document</button>
                        </form>
                    </div>
                </div>

                <!-- Existing Innovation Cell Documents -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Existing Innovation Cell Documents</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Academic Year</th>
                                        <th>File</th>
                                        <th>Downloads</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                        $result = $conn->query("SELECT * FROM innovation_cell ORDER BY academic_year DESC, title ASC");
                        while ($row = $result->fetch_assoc()) {
                            $status_badge = $row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                            
                            echo "<tr>
                                <td><strong>{$row['title']}</strong></td>
                                <td><span class='badge bg-primary'>{$row['academic_year']}</span></td>
                                <td>
                                    <i class='fas fa-file-pdf text-danger me-1'></i>
                                    {$row['file_path']} <br>
                                    <small class='text-muted'>{$row['file_size']}</small>
                                </td>
                                <td><span class='badge bg-success'>{$row['download_count']}</span></td>
                                <td>{$status_badge}</td>
                                <td>
                                    <a href='edit_innovation_cell.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                    <a href='delete_innovation_cell.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                </td>
                            </tr>";
                        }
                        ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Student Grievance Cell Tab -->
            <div class="tab-pane fade" id="student-grievance" role="tabpanel" aria-labelledby="student-grievance-tab">
                <h3>Manage Student Grievance Cell Documents</h3>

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

                <!-- Add New Student Grievance Cell Document -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Add New Student Grievance Cell Document</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="add_student_grievance.php" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title *</label>
                                        <input type="text" class="form-control" id="title" name="title" required
                                            placeholder="e.g., Student Grievance Cell Report 2024-2025">
                                    </div>
                                    <div class="mb-3">
                                        <label for="academic_year" class="form-label">Academic Year *</label>
                                        <input type="text" class="form-control" id="academic_year" name="academic_year"
                                            required placeholder="e.g., 2024-2025">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="file_path" class="form-label">Upload PDF File *</label>
                                        <input type="file" class="form-control" id="file_path" name="file_path"
                                            accept=".pdf" required>
                                        <div class="form-text">Only PDF files are allowed for Student Grievance
                                            Cell
                                            documents</div>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                            value="1" checked>
                                        <label class="form-check-label" for="is_active">Active (Show on
                                            website)</label>
                                    </div>
                                    <div class="alert alert-info">
                                        <small>
                                            <strong>Note:</strong> Only one document should be active per
                                            academic year.
                                            When adding a new document for current year, previous documents for
                                            the same
                                            year will be deactivated.
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Student Grievance Cell
                                Document</button>
                        </form>
                    </div>
                </div>

                <!-- Current Student Grievance Cell Documents -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Current Active Student Grievance Cell Documents</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Academic Year</th>
                                        <th>File</th>
                                        <th>Downloads</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                        $result = $conn->query("SELECT * FROM student_grievance_cell WHERE is_active = 1 ORDER BY academic_year DESC, title ASC");
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $status_badge = $row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                                
                                echo "<tr>
                                    <td><strong>{$row['title']}</strong></td>
                                    <td><span class='badge bg-primary'>{$row['academic_year']}</span></td>
                                    <td>
                                        <i class='fas fa-file-pdf text-danger me-1'></i>
                                        {$row['file_path']} <br>
                                        <small class='text-muted'>{$row['file_size']}</small>
                                    </td>
                                    <td><span class='badge bg-success'>{$row['download_count']}</span></td>
                                    <td>{$status_badge}</td>
                                    <td>
                                        <a href='edit_student_grievance.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                        <a href='delete_student_grievance.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr>
                                <td colspan='6' class='text-center text-muted'>No active Student Grievance Cell documents found.</td>
                            </tr>";
                        }
                        ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Anti Ragging Committee Tab -->
            <div class="tab-pane fade" id="anti-ragging" role="tabpanel" aria-labelledby="anti-ragging-tab">
                <h3>Manage Anti Ragging Committee Documents</h3>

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

                <!-- Add New Anti Ragging Committee Document -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Add New Anti Ragging Committee Document</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="add_anti_ragging.php" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title *</label>
                                        <input type="text" class="form-control" id="title" name="title" required
                                            placeholder="e.g., Anti Ragging Committee Report 2024-2025">
                                    </div>
                                    <div class="mb-3">
                                        <label for="academic_year" class="form-label">Academic Year *</label>
                                        <input type="text" class="form-control" id="academic_year" name="academic_year"
                                            required placeholder="e.g., 2024-2025">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="file_path" class="form-label">Upload PDF File *</label>
                                        <input type="file" class="form-control" id="file_path" name="file_path"
                                            accept=".pdf" required>
                                        <div class="form-text">Only PDF files are allowed for Anti Ragging
                                            Committee
                                            documents</div>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                            value="1" checked>
                                        <label class="form-check-label" for="is_active">Active (Show on
                                            website)</label>
                                    </div>
                                    <div class="alert alert-info">
                                        <small>
                                            <strong>Note:</strong> Only one document should be active per
                                            academic year.
                                            When adding a new document for current year, previous documents for
                                            the same
                                            year will be deactivated.
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Anti Ragging Committee
                                Document</button>
                        </form>
                    </div>
                </div>

                <!-- Current Anti Ragging Committee Documents -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Current Active Anti Ragging Committee Documents</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Academic Year</th>
                                        <th>File</th>
                                        <th>Downloads</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                        $result = $conn->query("SELECT * FROM anti_ragging_committee WHERE is_active = 1 ORDER BY academic_year DESC, title ASC");
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $status_badge = $row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                                
                                echo "<tr>
                                    <td><strong>{$row['title']}</strong></td>
                                    <td><span class='badge bg-primary'>{$row['academic_year']}</span></td>
                                    <td>
                                        <i class='fas fa-file-pdf text-danger me-1'></i>
                                        {$row['file_path']} <br>
                                        <small class='text-muted'>{$row['file_size']}</small>
                                    </td>
                                    <td><span class='badge bg-success'>{$row['download_count']}</span></td>
                                    <td>{$status_badge}</td>
                                    <td>
                                        <a href='edit_anti_ragging.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                        <a href='delete_anti_ragging.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr>
                                <td colspan='6' class='text-center text-muted'>No active Anti Ragging Committee documents found.</td>
                            </tr>";
                        }
                        ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Hostel Tab -->
            <div class="tab-pane fade" id="hostel" role="tabpanel" aria-labelledby="hostel-tab">
                <h3>Manage Hostel</h3>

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

                <!-- Hostel Administration Section -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Hostel Administration Management</h5>
                    </div>
                    <div class="card-body">
                        <!-- Current Active Hostel Administration -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0">Boys Hostel</h6>
                                    </div>
                                    <div class="card-body">
                                        <?php
                            $boys_hostel = $conn->query("SELECT * FROM hostel_administration WHERE hostel_type = 'boys' AND is_active = 1 LIMIT 1");
                            if ($boys_hostel->num_rows > 0):
                                $boys = $boys_hostel->fetch_assoc();
                            ?>
                                        <p><strong>Warden:</strong> <?php echo $boys['warden_name']; ?></p>
                                        <?php if ($boys['warden_qualification']): ?>
                                        <p><strong>Qualification:</strong>
                                            <?php echo $boys['warden_qualification']; ?>
                                        </p>
                                        <?php endif; ?>
                                        <p><strong>Capacity:</strong> <?php echo $boys['capacity']; ?> Students
                                        </p>
                                        <p><strong>Contact:</strong> <?php echo $boys['contact_number']; ?></p>
                                        <?php if ($boys['email']): ?>
                                        <p><strong>Email:</strong> <?php echo $boys['email']; ?></p>
                                        <?php endif; ?>
                                        <p><strong>Academic Year:</strong> <?php echo $boys['academic_year']; ?>
                                        </p>
                                        <a href="edit_hostel_admin.php?id=<?php echo $boys['id']; ?>"
                                            class="btn btn-sm btn-warning">Edit</a>
                                        <?php else: ?>
                                        <p class="text-muted">No active Boys Hostel administration found.</p>
                                        <a href="add_hostel_admin.php?type=boys" class="btn btn-sm btn-primary">Add Boys
                                            Hostel</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-warning text-dark">
                                        <h6 class="mb-0">Girls Hostel</h6>
                                    </div>
                                    <div class="card-body">
                                        <?php
                            $girls_hostel = $conn->query("SELECT * FROM hostel_administration WHERE hostel_type = 'girls' AND is_active = 1 LIMIT 1");
                            if ($girls_hostel->num_rows > 0):
                                $girls = $girls_hostel->fetch_assoc();
                            ?>
                                        <p><strong>Warden:</strong> <?php echo $girls['warden_name']; ?></p>
                                        <?php if ($girls['warden_qualification']): ?>
                                        <p><strong>Qualification:</strong>
                                            <?php echo $girls['warden_qualification']; ?>
                                        </p>
                                        <?php endif; ?>
                                        <p><strong>Capacity:</strong> <?php echo $girls['capacity']; ?> Students
                                        </p>
                                        <p><strong>Contact:</strong> <?php echo $girls['contact_number']; ?></p>
                                        <?php if ($girls['email']): ?>
                                        <p><strong>Email:</strong> <?php echo $girls['email']; ?></p>
                                        <?php endif; ?>
                                        <p><strong>Academic Year:</strong>
                                            <?php echo $girls['academic_year']; ?></p>
                                        <a href="edit_hostel_admin.php?id=<?php echo $girls['id']; ?>"
                                            class="btn btn-sm btn-warning">Edit</a>
                                        <?php else: ?>
                                        <p class="text-muted">No active Girls Hostel administration found.</p>
                                        <a href="add_hostel_admin.php?type=girls" class="btn btn-sm btn-primary">Add
                                            Girls Hostel</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <small>
                                <strong>Note:</strong> Only one administration record can be active per hostel
                                type per
                                academic year.
                                When adding a new record for current year, previous records for the same hostel
                                type
                                will be deactivated.
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Add New Hostel Document -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Add New Hostel Document</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="add_hostel.php" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title *</label>
                                        <input type="text" class="form-control" id="title" name="title" required
                                            placeholder="e.g., Hostel Rules & Regulations 2024-2025">
                                    </div>
                                    <div class="mb-3">
                                        <label for="academic_year" class="form-label">Academic Year *</label>
                                        <input type="text" class="form-control" id="academic_year" name="academic_year"
                                            required placeholder="e.g., 2024-2025">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="file_path" class="form-label">Upload PDF File *</label>
                                        <input type="file" class="form-control" id="file_path" name="file_path"
                                            accept=".pdf" required>
                                        <div class="form-text">Only PDF files are allowed for Hostel documents
                                        </div>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                            value="1" checked>
                                        <label class="form-check-label" for="is_active">Active (Show on
                                            website)</label>
                                    </div>
                                    <div class="alert alert-info">
                                        <small>
                                            <strong>Note:</strong> Only one document should be active per
                                            academic year.
                                            When adding a new document for current year, previous documents for
                                            the same
                                            year will be deactivated.
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Hostel Document</button>
                        </form>
                    </div>
                </div>

                <!-- Current Hostel Documents -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Current Active Hostel Documents</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Academic Year</th>
                                        <th>File</th>
                                        <th>Downloads</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                        $result = $conn->query("SELECT * FROM hostel_documents WHERE is_active = 1 ORDER BY academic_year DESC, title ASC");
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $status_badge = $row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                                
                                echo "<tr>
                                    <td><strong>{$row['title']}</strong></td>
                                    <td><span class='badge bg-primary'>{$row['academic_year']}</span></td>
                                    <td>
                                        <i class='fas fa-file-pdf text-danger me-1'></i>
                                        {$row['file_path']} <br>
                                        <small class='text-muted'>{$row['file_size']}</small>
                                    </td>
                                    <td><span class='badge bg-success'>{$row['download_count']}</span></td>
                                    <td>{$status_badge}</td>
                                    <td>
                                        <a href='edit_hostel.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                        <a href='delete_hostel.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr>
                                <td colspan='6' class='text-center text-muted'>No active Hostel documents found.</td>
                            </tr>";
                        }
                        ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Portal Users Tab -->
            <!-- Portal Users Tab -->
            <div class="tab-pane fade" id="portal-users" role="tabpanel" aria-labelledby="portal-users-tab">
                <h3>Student Portal User Management</h3>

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

                <!-- Quick Stats -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <?php
                    $total_students = $conn->query("SELECT COUNT(*) as count FROM student_users WHERE is_active = 1")->fetch_assoc()['count'];
                    ?>
                                <h3><?php echo $total_students; ?></h3>
                                <p class="mb-0">Active Students</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <?php
                    $total_faculty = $conn->query("SELECT COUNT(*) as count FROM faculty_users WHERE is_active = 1")->fetch_assoc()['count'];
                    ?>
                                <h3><?php echo $total_faculty; ?></h3>
                                <p class="mb-0">Active Faculty</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-dark">
                            <div class="card-body text-center">
                                <?php
                    $inactive_students = $conn->query("SELECT COUNT(*) as count FROM student_users WHERE is_active = 0")->fetch_assoc()['count'];
                    ?>
                                <h3><?php echo $inactive_students; ?></h3>
                                <p class="mb-0">Inactive Students</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <?php
                    $total_materials = $conn->query("SELECT COUNT(*) as count FROM study_materials WHERE is_active = 1")->fetch_assoc()['count'];
                    ?>
                                <h3><?php echo $total_materials; ?></h3>
                                <p class="mb-0">Study Materials</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Student Management -->
                    <div class="col-md-6">
                        <div class="card">
                            <div
                                class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Student Management</h5>
                                <a href="admin_user_management.php" class="btn btn-light btn-sm">Add New</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>Username</th>
                                                <th>Name</th>
                                                <th>Roll No</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                $students = $conn->query("
                                    SELECT s.*, d.dept_name 
                                    FROM student_users s 
                                    LEFT JOIN departments d ON s.department_id = d.id 
                                    ORDER BY s.created_at DESC 
                                    LIMIT 10
                                ");
                                if ($students->num_rows > 0) {
                                    while ($student = $students->fetch_assoc()) {
                                        $status_badge = $student['is_active'] ? 
                                            '<span class="badge bg-success">Active</span>' : 
                                            '<span class="badge bg-secondary">Inactive</span>';
                                        
                                        echo "<tr>
                                            <td>{$student['username']}</td>
                                            <td>{$student['student_name']}</td>
                                            <td>{$student['roll_number']}</td>
                                            <td>{$status_badge}</td>
                                            <td>
                                                <a href='edit_student.php?id={$student['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                                <a href='delete_user.php?type=student&id={$student['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center text-muted'>No students found.</td></tr>";
                                }
                                ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-center mt-2">
                                    <a href="manage_students.php" class="btn btn-outline-primary btn-sm">View All
                                        Students</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Faculty Management -->
                    <div class="col-md-6">
                        <div class="card">
                            <div
                                class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Faculty Management</h5>
                                <a href="admin_user_management.php" class="btn btn-light btn-sm">Add New</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>Username</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                $faculty = $conn->query("
                                    SELECT f.*, d.dept_name 
                                    FROM faculty_users f 
                                    LEFT JOIN departments d ON f.department_id = d.id 
                                    ORDER BY f.created_at DESC 
                                    LIMIT 10
                                ");
                                if ($faculty->num_rows > 0) {
                                    while ($faculty_member = $faculty->fetch_assoc()) {
                                        $status_badge = $faculty_member['is_active'] ? 
                                            '<span class="badge bg-success">Active</span>' : 
                                            '<span class="badge bg-secondary">Inactive</span>';
                                        
                                        echo "<tr>
                                            <td>{$faculty_member['username']}</td>
                                            <td>{$faculty_member['faculty_name']}</td>
                                            <td>{$faculty_member['dept_name']}</td>
                                            <td>{$status_badge}</td>
                                            <td>
                                                <a href='edit_faculty.php?id={$faculty_member['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                                <a href='delete_user.php?type=faculty&id={$faculty_member['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center text-muted'>No faculty found.</td></tr>";
                                }
                                ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-center mt-2">
                                    <a href="manage_faculty.php" class="btn btn-outline-success btn-sm">View All
                                        Faculty</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- About Page Tab -->
            <div class="tab-pane fade" id="about-page" role="tabpanel" aria-labelledby="about-page-tab">
                <h3>Manage About Page Content</h3>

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

                <!-- Add New Section -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Add New About Section</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="add_about_section.php" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="section_title" class="form-label">Section Title *</label>
                                        <input type="text" class="form-control" id="section_title" name="section_title"
                                            required placeholder="e.g., About Our College">
                                    </div>
                                    <div class="mb-3">
                                        <label for="content" class="form-label">Content *</label>
                                        <textarea class="form-control" id="content" name="content" rows="6" required
                                            placeholder="Enter detailed content for this section"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="image_path" class="form-label">Section Image</label>
                                        <input type="file" class="form-control" id="image_path" name="image_path"
                                            accept="image/*">
                                        <div class="form-text">Optional: Upload an image for this section</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="display_order" class="form-label">Display Order</label>
                                        <input type="number" class="form-control" id="display_order"
                                            name="display_order" value="0">
                                        <div class="form-text">Lower numbers appear first</div>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                            value="1" checked>
                                        <label class="form-check-label" for="is_active">Active (Show on website)</label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Section</button>
                        </form>
                    </div>
                </div>

                <!-- Current About Sections -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Current About Sections</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Image</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                        $result = $conn->query("SELECT * FROM about_page ORDER BY display_order, id");
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $status_badge = $row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                                $image_badge = $row['image_path'] ? '<span class="badge bg-info">Has Image</span>' : '<span class="badge bg-secondary">No Image</span>';
                                
                                echo "<tr>
                                    <td><strong>{$row['section_title']}</strong></td>
                                    <td>{$image_badge}</td>
                                    <td>{$row['display_order']}</td>
                                    <td>{$status_badge}</td>
                                    <td>
                                        <a href='edit_about_section.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                        <a href='delete_about_section.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr>
                                <td colspan='5' class='text-center text-muted'>No about sections found.</td>
                            </tr>";
                        }
                        ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Initialize tabs
    document.addEventListener('DOMContentLoaded', function() {
        var triggerTabList = [].slice.call(document.querySelectorAll('#adminTabs button'));
        triggerTabList.forEach(function(triggerEl) {
            var tabTrigger = new bootstrap.Tab(triggerEl);
            triggerEl.addEventListener('click', function(event) {
                event.preventDefault();
                tabTrigger.show();
            });
        });

        // Handle URL hash for direct tab access
        if (window.location.hash) {
            var triggerEl = document.querySelector('#adminTabs button[data-bs-target="' + window.location.hash +
                '"]');
            if (triggerEl) {
                bootstrap.Tab.getInstance(triggerEl).show();
            }
        }

        // Update URL hash when tab changes
        document.getElementById('adminTabs').addEventListener('shown.bs.tab', function(e) {
            window.location.hash = e.target.getAttribute('data-bs-target');
        });
    });
    </script>
</body>

</html>