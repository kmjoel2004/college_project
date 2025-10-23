<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Innovation Cell - University College of Engineering, Panruti</title>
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

    .feature-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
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
                        <a class="nav-link active" href="innovation_cell.php">Innovation Cell</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">Innovation Cell</h1>
            <p class="lead">Fostering Innovation, Creativity and Entrepreneurship</p>
        </div>
    </div>

    <div class="container">
        <!-- About Innovation Cell Section -->
        <div class="row mb-5">
            <div class="col-md-12">
                <div class="card document-card">
                    <div class="card-body p-4">
                        <h3 class="card-title text-primary mb-3">
                            <i class="fas fa-info-circle me-2"></i>About Innovation Cell
                        </h3>
                        <p class="card-text fs-5">
                            The Innovation Cell at University College of Engineering, Panruti is dedicated to promoting
                            a culture of innovation, creativity, and entrepreneurship among students and faculty.
                            We provide platform for innovative ideas, research projects, and startup initiatives.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="row mb-5">
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-lightbulb text-white fa-2x"></i>
                    </div>
                    <h5>Idea Incubation</h5>
                    <p class="text-muted">Nurturing innovative ideas and transforming them into viable projects</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-flask text-white fa-2x"></i>
                    </div>
                    <h5>Research & Development</h5>
                    <p class="text-muted">Promoting research activities and collaborative projects</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-rocket text-white fa-2x"></i>
                    </div>
                    <h5>Startup Support</h5>
                    <p class="text-muted">Providing mentorship and resources for startup ventures</p>
                </div>
            </div>
        </div>

        <!-- Innovation Cell Documents Section -->
        <div class="row">
            <div class="col-md-12">
                <h3 class="mb-4 text-primary">
                    <i class="fas fa-file-pdf me-2"></i>Innovation Cell Documents
                </h3>

                <?php
                $result = $conn->query("SELECT * FROM innovation_cell WHERE is_active = 1 ORDER BY academic_year DESC, title ASC");
                if ($result->num_rows > 0): ?>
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
                                    <i class="fas fa-file me-1"></i>
                                    <?php echo $row['file_path']; ?>
                                </p>
                                <p class="card-text text-muted small">
                                    <i class="fas fa-download me-1"></i>
                                    <?php echo $row['download_count']; ?> downloads
                                </p>
                            </div>
                            <div class="card-footer bg-transparent">
                                <a href="uploads/innovation_cell/<?php echo $row['file_path']; ?>" target="_blank"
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
                    <h5>No Innovation Cell documents available at the moment.</h5>
                    <p class="mb-0">Please check back later for updated documents.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="row mt-5">
            <div class="col-md-12">
                <div class="card bg-light">
                    <div class="card-body p-4">
                        <h4 class="text-primary mb-3">
                            <i class="fas fa-question-circle me-2"></i>Get Involved
                        </h4>
                        <p class="mb-3">
                            Interested in innovation and entrepreneurship? Join the Innovation Cell to transform your
                            ideas into reality.
                        </p>
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-success"><i class="fas fa-bullseye me-2"></i>Activities</h6>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Innovation Workshops</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Idea Competitions</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Startup Mentorship</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Prototype Development</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>Industry Collaboration</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-success"><i class="fas fa-phone me-2"></i>Contact Information</h6>
                                <p class="mb-1"><strong>Email:</strong> innovation-cell@ucepanruti.edu</p>
                                <p class="mb-1"><strong>Phone:</strong> +91 44 2235 7891</p>
                                <p class="mb-1"><strong>Location:</strong> Innovation Center, Main Building</p>
                                <p class="mb-0"><strong>Coordinator:</strong> Dr. Innovation Coordinator</p>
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
                        <a href="innovation_cell.php" class="text-white">Innovation Cell</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>