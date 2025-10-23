<?php
session_start();
include 'config.php';

if (!isset($_SESSION['student_logged_in'])) {
    header('Location: student_portal.php');
    exit;
}

// Get student's department
$student_id = $_SESSION['student_id'];
$student_result = $conn->query("SELECT s.*, d.dept_name FROM student_users s JOIN departments d ON s.department_id = d.id WHERE s.id = $student_id");
$student = $student_result->fetch_assoc();

// Get materials for student's department
$materials_result = $conn->query("
    SELECT sm.*, f.faculty_name 
    FROM study_materials sm 
    JOIN faculty_users f ON sm.faculty_id = f.id 
    WHERE sm.department_id = {$_SESSION['department_id']} AND sm.is_active = 1 
    ORDER BY sm.semester, sm.upload_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - UCE Panruti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="student_dashboard.php">
                <i class="fas fa-university me-2"></i>Student Portal
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i><?php echo $_SESSION['student_name']; ?>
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
        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Student Info</h5>
                        <p class="mb-1"><strong>Name:</strong> <?php echo $student['student_name']; ?></p>
                        <p class="mb-1"><strong>Roll No:</strong> <?php echo $student['roll_number']; ?></p>
                        <p class="mb-1"><strong>Department:</strong> <?php echo $student['dept_name']; ?></p>
                        <p class="mb-0"><strong>Semester:</strong> <?php echo $student['semester']; ?></p>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-body">
                        <h5 class="card-title">Quick Links</h5>
                        <ul class="list-unstyled">
                            <li><a href="student_portal.php" class="text-decoration-none"><i
                                        class="fas fa-home me-1"></i>All Departments</a></li>
                            <li class="mt-2"><a
                                    href="department_materials.php?dept=<?php echo $_SESSION['department_id']; ?>"
                                    class="text-decoration-none"><i class="fas fa-book me-1"></i>My Department</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <h3>Study Materials - <?php echo $student['dept_name']; ?></h3>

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
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($material = $materials_result->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo $material['title']; ?></strong></td>
                                <td><?php echo $material['subject_name']; ?> (<?php echo $material['subject_code']; ?>)
                                </td>
                                <td><span class="badge bg-primary">Sem <?php echo $material['semester']; ?></span></td>
                                <td><?php echo $material['faculty_name']; ?></td>
                                <td><?php echo date('M j, Y', strtotime($material['upload_date'])); ?></td>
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
                    <h5>No study materials available for your department.</h5>
                    <p class="mb-0">Please check back later or contact your faculty.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>