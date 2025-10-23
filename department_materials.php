<?php
session_start();
include 'config.php';

$dept_id = $_GET['dept'];
$dept_result = $conn->query("SELECT * FROM departments WHERE id = $dept_id");
$department = $dept_result->fetch_assoc();

// Get study materials for this department
$materials_result = $conn->query("
    SELECT sm.*, f.faculty_name, d.dept_name 
    FROM study_materials sm 
    JOIN faculty_users f ON sm.faculty_id = f.id 
    JOIN departments d ON sm.department_id = d.id 
    WHERE sm.department_id = $dept_id AND sm.is_active = 1 
    ORDER BY sm.semester, sm.upload_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $department['dept_name']; ?> - Study Materials</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="student_portal.php">
                <i class="fas fa-university me-2"></i>UCE Panruti
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="student_portal.php">Back to Portal</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="text-primary"><?php echo $department['dept_name']; ?> - Study Materials</h2>
        <p class="text-muted"><?php echo $department['description']; ?></p>

        <?php if ($materials_result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Subject</th>
                        <th>Semester</th>
                        <th>Faculty</th>
                        <th>Upload Date</th>
                        <th>Downloads</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($material = $materials_result->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo $material['title']; ?></strong></td>
                        <td><?php echo $material['subject_name']; ?> (<?php echo $material['subject_code']; ?>)</td>
                        <td><span class="badge bg-primary">Sem <?php echo $material['semester']; ?></span></td>
                        <td><?php echo $material['faculty_name']; ?></td>
                        <td><?php echo date('M j, Y', strtotime($material['upload_date'])); ?></td>
                        <td><span class="badge bg-success"><?php echo $material['download_count']; ?></span></td>
                        <td>
                            <?php if (isset($_SESSION['student_logged_in']) || isset($_SESSION['faculty_logged_in'])): ?>
                            <a href="download_material.php?id=<?php echo $material['id']; ?>"
                                class="btn btn-sm btn-primary">
                                <i class="fas fa-download me-1"></i>Download
                            </a>
                            <?php else: ?>
                            <button class="btn btn-sm btn-secondary" disabled>Login to Download</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle fa-2x mb-3"></i>
            <h5>No study materials available for this department.</h5>
            <p class="mb-0">Please check back later or contact your faculty.</p>
        </div>
        <?php endif; ?>
    </div>
</body>

</html>