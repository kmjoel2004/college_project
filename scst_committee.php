<?php
include 'config.php';

// Get active SC/ST committee
$committee_result = $conn->query("SELECT * FROM scst_committee WHERE is_active = 1 LIMIT 1");
$committee = $committee_result->num_rows > 0 ? $committee_result->fetch_assoc() : null;

// Get committee members
if ($committee) {
    $members_result = $conn->query("SELECT * FROM scst_committee_members WHERE committee_id = {$committee['id']} ORDER BY display_order, id");
} else {
    $members_result = null;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SC/ST Internal Complaints Committee - University College of Engineering, Panruti</title>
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

    .committee-card {
        transition: transform 0.3s ease;
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .committee-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    }

    .nodal-officer {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    .member-list {
        background: white;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .member-item {
        padding: 15px 0;
        border-bottom: 1px solid #e9ecef;
    }

    .member-item:last-child {
        border-bottom: none;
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
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-university me-2"></i>
                UCE Panruti
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="scst_committee.php">SC/ST Committee</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">SC/ST Internal Complaints Committee</h1>
            <p class="lead">Support and Welfare for SC/ST Students</p>
        </div>
    </div>

    <div class="container">
        <?php if ($committee): ?>
        <!-- Academic Year Badge -->
        <div class="text-center mb-4">
            <span class="badge bg-primary fs-6 p-3">Academic Year: <?php echo $committee['academic_year']; ?></span>
        </div>

        <!-- Nodal Officer -->
        <div class="row mb-5">
            <div class="col-md-12">
                <div class="card committee-card nodal-officer">
                    <div class="card-body text-center p-4">
                        <h3 class="card-title mb-3">
                            <i class="fas fa-user-tie me-2"></i>SC/ST Cell Nodal Officer
                        </h3>
                        <h4 class="mb-2"><?php echo $committee['nodal_officer_name']; ?></h4>
                        <p class="mb-1 fs-5"><?php echo $committee['nodal_officer_designation']; ?></p>
                        <p class="mb-0 fs-5"><?php echo $committee['nodal_officer_department']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Committee Members List -->
        <div class="row mb-5">
            <div class="col-md-12">
                <div class="member-list">
                    <h3 class="text-center mb-4 text-primary">
                        <i class="fas fa-users me-2"></i>COMMITTEE MEMBERS
                    </h3>

                    <?php if ($members_result && $members_result->num_rows > 0): ?>
                    <div class="list-group">
                        <?php while ($member = $members_result->fetch_assoc()): ?>
                        <div class="member-item">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-1"><?php echo $member['member_name']; ?></h5>
                                </div>
                                <div class="col-md-3">
                                    <p class="mb-1 text-muted"><?php echo $member['member_designation']; ?></p>
                                </div>
                                <div class="col-md-3">
                                    <span class="badge bg-secondary"><?php echo $member['member_department']; ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No committee members found.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php else: ?>
        <!-- No Committee Found -->
        <div class="alert alert-warning text-center">
            <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
            <h4>No Active SC/ST Committee Found</h4>
            <p class="mb-0">Please check back later for committee information.</p>
        </div>
        <?php endif; ?>

        <!-- Contact Information -->
        <div class="row mt-5">
            <div class="col-md-12">
                <div class="card bg-light">
                    <div class="card-body p-4">
                        <h4 class="text-primary mb-3">
                            <i class="fas fa-info-circle me-2"></i>About SC/ST Internal Complaints Committee
                        </h4>
                        <p class="mb-3">
                            The SC/ST Internal Complaints Committee works towards ensuring a discrimination-free
                            environment
                            and addressing grievances of SC/ST students and staff members. The committee is committed to
                            providing support and ensuring welfare measures for the SC/ST community.
                        </p>
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-success"><i class="fas fa-bullseye me-2"></i>Objectives</h6>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Address grievances of SC/ST
                                        students</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Ensure discrimination-free
                                        environment</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Implement welfare schemes
                                    </li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Provide academic and
                                        financial support</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Monitor implementation of
                                        reservation policy</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-success"><i class="fas fa-phone me-2"></i>Contact Information</h6>
                                <p class="mb-1"><strong>Email:</strong> scst-cell@ucepanruti.edu</p>
                                <p class="mb-1"><strong>Phone:</strong> +91 44 2235 7890</p>
                                <p class="mb-1"><strong>Location:</strong> Administrative Block, Ground Floor</p>
                                <p class="mb-0"><strong>Working Hours:</strong> 9:00 AM - 5:00 PM (Mon-Fri)</p>
                            </div>
                        </div>
                    </div>
                </div>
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
                    <p>Panruti, Cuddalore District, Tamil Nadu 607106</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; 2025 University College of Engineering, Panruti. All rights reserved.</p>
                    <div class="mt-2">
                        <a href="index.php" class="text-white me-3">Home</a>
                        <a href="scst_committee.php" class="text-white">SC/ST Committee</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>