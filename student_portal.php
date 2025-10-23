<?php
session_start();
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - University College of Engineering, Panruti</title>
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

    .dept-card {
        transition: transform 0.3s ease;
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .dept-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    }

    .footer {
        background-color: #343a40;
        color: white;
        padding: 40px 0;
        margin-top: 60px;
    }

    .login-section {
        background: #f8f9fa;
        padding: 40px 0;
    }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-university me-2"></i>UCE Panruti
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="student_portal.php">Student Portal</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">Student Portal</h1>
            <p class="lead">Access Study Materials and Academic Resources</p>
        </div>
    </div>

    <!-- Login Section -->
    <div class="login-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body p-5">
                            <h3 class="text-center mb-4 text-primary">Student & Faculty Login</h3>
                            <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                            </div>
                            <?php endif; ?>
                            <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success">
                                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                            <?php endif; ?>
                            <form method="POST" action="login_portal.php">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="username" class="form-label">Username</label>
                                            <input type="text" class="form-control" id="username" name="username"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <input type="password" class="form-control" id="password" name="password"
                                                required>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="user_type" class="form-label">Login As</label>
                                    <select class="form-control" id="user_type" name="user_type" required>
                                        <option value="">Select User Type</option>
                                        <option value="student">Student</option>
                                        <option value="faculty">Faculty</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Login</button>
                            </form>
                            <div class="text-center mt-3">
                                <p class="text-muted">Don't have credentials? Contact your department.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Departments Section -->
    <div class="container mt-5">
        <h2 class="text-center mb-4 text-primary">Departments</h2>
        <div class="row">
            <?php
            $dept_result = $conn->query("SELECT * FROM departments WHERE is_active = 1 ORDER BY dept_name");
            while ($dept = $dept_result->fetch_assoc()):
            ?>
            <div class="col-md-4 mb-4">
                <div class="card dept-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="dept-icon bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 70px; height: 70px; font-size: 1.5rem;">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h5 class="card-title"><?php echo $dept['dept_name']; ?></h5>
                        <p class="card-text text-muted"><?php echo $dept['description']; ?></p>
                        <a href="department_materials.php?dept=<?php echo $dept['id']; ?>"
                            class="btn btn-outline-primary">View Study Materials</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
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