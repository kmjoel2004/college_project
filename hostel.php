<?php
include 'config.php';

// Get active Hostel documents
$result = $conn->query("SELECT * FROM hostel_documents WHERE is_active = 1 ORDER BY academic_year DESC, title ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel - University College of Engineering, Panruti</title>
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

    .hostel-banner {
        background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
        color: white;
        padding: 30px;
        border-radius: 10px;
        margin-bottom: 30px;
    }

    .facility-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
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
                    <li class="nav-item"><a class="nav-link active" href="hostel.php">Hostel</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">Hostel Facilities</h1>
            <p class="lead">Safe, Comfortable and Conducive Living Environment</p>
        </div>
    </div>

    <div class="container">
        <!-- Hostel Banner -->
        <div class="hostel-banner text-center">
            <h3><i class="fas fa-home me-2"></i>HOME AWAY FROM HOME</h3>
            <p class="mb-0 fs-5">Our hostels provide a secure and comfortable living space that fosters academic growth
                and personal development.</p>
        </div>

        <!-- About Section -->
        <div class="row mb-5">
            <div class="col-md-12">
                <div class="card document-card">
                    <div class="card-body p-4">
                        <h3 class="card-title text-primary mb-3"><i class="fas fa-info-circle me-2"></i>About Our
                            Hostels</h3>
                        <p class="card-text fs-5">The University College of Engineering, Panruti provides
                            well-maintained hostel facilities for both boys and girls. Our hostels are designed to
                            create a home-like atmosphere while ensuring safety, discipline, and academic focus.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Facilities Section -->
        <div class="row mb-5">
            <div class="col-md-12">
                <h3 class="text-center mb-4 text-primary"><i class="fas fa-star me-2"></i>Hostel Facilities</h3>
                <div class="row text-center">
                    <div class="col-md-3 mb-4">
                        <div class="facility-icon">
                            <i class="fas fa-wifi text-white fa-2x"></i>
                        </div>
                        <h6>Wi-Fi Connectivity</h6>
                        <p class="small text-muted">High-speed internet access</p>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="facility-icon">
                            <i class="fas fa-utensils text-white fa-2x"></i>
                        </div>
                        <h6>Mess Facility</h6>
                        <p class="small text-muted">Hygienic and nutritious food</p>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="facility-icon">
                            <i class="fas fa-book text-white fa-2x"></i>
                        </div>
                        <h6>Study Room</h6>
                        <p class="small text-muted">Dedicated study areas</p>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="facility-icon">
                            <i class="fas fa-dumbbell text-white fa-2x"></i>
                        </div>
                        <h6>Recreation</h6>
                        <p class="small text-muted">Sports and recreational facilities</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hostel Documents Section -->
        <div class="row">
            <div class="col-md-12">
                <h3 class="mb-4 text-primary"><i class="fas fa-file-pdf me-2"></i>Hostel Documents</h3>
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
                                <a href="uploads/hostel/<?php echo $row['file_path']; ?>" target="_blank"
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
                    <h5>No Hostel documents available.</h5>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Contact Information -->
        <!-- Contact Information -->
        <div class="row mt-5">
            <div class="col-md-12">
                <div class="card bg-light">
                    <div class="card-body p-4">
                        <h4 class="text-primary mb-3"><i class="fas fa-phone me-2"></i>Hostel Administration</h4>
                        <div class="row">
                            <?php
                    // Get active Boys Hostel administration
                    $boys_hostel = $conn->query("SELECT * FROM hostel_administration WHERE hostel_type = 'boys' AND is_active = 1 LIMIT 1");
                    ?>
                            <div class="col-md-6">
                                <h6 class="text-success"><i class="fas fa-male me-2"></i>Boys Hostel</h6>
                                <?php if ($boys_hostel->num_rows > 0): 
                            $boys = $boys_hostel->fetch_assoc();
                        ?>
                                <p class="mb-1"><strong>Warden:</strong> <?php echo $boys['warden_name']; ?></p>
                                <?php if ($boys['warden_qualification']): ?>
                                <p class="mb-1"><strong>Qualification:</strong>
                                    <?php echo $boys['warden_qualification']; ?></p>
                                <?php endif; ?>
                                <p class="mb-1"><strong>Capacity:</strong> <?php echo $boys['capacity']; ?> Students</p>
                                <p class="mb-0"><strong>Contact:</strong> <?php echo $boys['contact_number']; ?></p>
                                <?php if ($boys['email']): ?>
                                <p class="mb-0"><strong>Email:</strong> <?php echo $boys['email']; ?></p>
                                <?php endif; ?>
                                <?php else: ?>
                                <p class="text-muted">Boys Hostel information not available.</p>
                                <?php endif; ?>
                            </div>

                            <?php
                    // Get active Girls Hostel administration
                    $girls_hostel = $conn->query("SELECT * FROM hostel_administration WHERE hostel_type = 'girls' AND is_active = 1 LIMIT 1");
                    ?>
                            <div class="col-md-6">
                                <h6 class="text-success"><i class="fas fa-female me-2"></i>Girls Hostel</h6>
                                <?php if ($girls_hostel->num_rows > 0): 
                            $girls = $girls_hostel->fetch_assoc();
                        ?>
                                <p class="mb-1"><strong>Warden:</strong> <?php echo $girls['warden_name']; ?></p>
                                <?php if ($girls['warden_qualification']): ?>
                                <p class="mb-1"><strong>Qualification:</strong>
                                    <?php echo $girls['warden_qualification']; ?></p>
                                <?php endif; ?>
                                <p class="mb-1"><strong>Capacity:</strong> <?php echo $girls['capacity']; ?> Students
                                </p>
                                <p class="mb-0"><strong>Contact:</strong> <?php echo $girls['contact_number']; ?></p>
                                <?php if ($girls['email']): ?>
                                <p class="mb-0"><strong>Email:</strong> <?php echo $girls['email']; ?></p>
                                <?php endif; ?>
                                <?php else: ?>
                                <p class="text-muted">Girls Hostel information not available.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="text-success"><i class="fas fa-envelope me-2"></i>General Contact</h6>
                                <p class="mb-1"><strong>Email:</strong> hostel@ucepanruti.edu</p>
                                <p class="mb-1"><strong>Office Hours:</strong> 9:00 AM - 5:00 PM (Mon-Sat)</p>
                                <p class="mb-0"><strong>Location:</strong> Hostel Complex, Campus Premises</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rules Section -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body p-4">
                        <h4 class="text-primary mb-3"><i class="fas fa-clipboard-list me-2"></i>Hostel Rules &
                            Regulations</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-success">General Rules</h6>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Strict adherence to timings
                                    </li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Maintain cleanliness</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>No ragging policy</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Respect fellow students
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-success">Safety Measures</h6>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check-circle text-success me-2"></i>24/7 Security</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>CCTV Surveillance</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Fire Safety Equipment</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>First Aid Facilities</li>
                                </ul>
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