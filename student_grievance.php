<?php
include 'config.php';

// Get active Student Grievance Cell documents
$result = $conn->query("SELECT * FROM student_grievance_cell WHERE is_active = 1 ORDER BY academic_year DESC, title ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grievance Cell - University College of Engineering, Panruti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    .navbar-brand {
        font-weight: bold;
    }

    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 60px 0;
        margin-bottom: 40px;
    }

    .document-card {
        transition: transform 0.3s ease;
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .document-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    }

    .footer {
        background-color: #343a40;
        color: white;
        padding: 40px 0;
        margin-top: 60px;
    }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-university me-2"></i>UCE Panruti</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="student_grievance.php">Student Grievance</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">Student Grievance Redressal Cell</h1>
            <p class="lead">Ensuring Fair and Transparent Resolution of Student Concerns</p>
        </div>
    </div>

    <div class="container">
        <!-- About Section -->
        <div class="row mb-5">
            <div class="col-md-12">
                <div class="card document-card">
                    <div class="card-body p-4">
                        <h3 class="card-title text-primary mb-3"><i class="fas fa-info-circle me-2"></i>About</h3>
                        <p class="card-text fs-5">The Student Grievance Redressal Cell addresses student concerns in a
                            fair, transparent, and timely manner.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents Section -->
        <div class="row">
            <div class="col-md-12">
                <h3 class="mb-4 text-primary"><i class="fas fa-file-pdf me-2"></i>Student Grievance Cell Documents</h3>
                <?php if ($result->num_rows > 0): ?>
                <div class="row">
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card document-card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge bg-primary"><?php echo $row['academic_year']; ?></span>
                                    <i class="fas fa-file-pdf text-danger fa-2x"></i>
                                </div>
                                <h5 class="card-title"><?php echo $row['title']; ?></h5>
                                <p class="card-text text-muted small">
                                    <i class="fas fa-file me-1"></i><?php echo $row['file_path']; ?>
                                </p>
                            </div>
                            <div class="card-footer bg-transparent">
                                <a href="uploads/student_grievance/<?php echo $row['file_path']; ?>" target="_blank"
                                    class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-download me-1"></i>Download PDF
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <h5>No Student Grievance Cell documents available.</h5>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>University College of Engineering, Panruti</h5>
                    <p>A Constituent College of Anna University Chennai</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; 2025 University College of Engineering, Panruti. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>