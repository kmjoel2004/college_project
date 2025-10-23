<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Fees Payment - Anna University Chennai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <!-- University Header -->
    <div class="university-header">
        <div class="container">
            <div class="logo-container text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <img src="uceplogo.png" alt="Anna University Chennai Logo" class="logo" height="100px">
                    <div>
                        <h1 class="university-name">ANNA UNIVERSITY CHENNAI</h1>
                        <h2 class="college-name">பல்கலைக்கழகப் பொறியியல் கல்லூரி, பண்ருட்டி</h2>
                        <h2 class="college-name">UNIVERSITY COLLEGE OF ENGINEERING, PANRUTI</h2>
                        <p class="mb-0 text-muted">(A Constituent College of Anna University Chennai)</p>
                        <p class="mb-0 text-muted"> An AICTE Approved Institution</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown">Administration</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="vice_chancellor.php">Vice Chancellor</a></li>
                            <li><a class="dropdown-item" href="registrar.php">Registrar</a></li>
                            <li><a class="dropdown-item" href="director_ccc.php">Director(CCC)</a></li>
                            <li><a class="dropdown-item" href="dean_desk.php">Dean Desk</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown">Departments</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="civil.php">Civil Engineering</a></li>
                            <li><a class="dropdown-item" href="cse.php">Computer Science &amp; Engineering</a></li>
                            <li><a class="dropdown-item" href="cse_aiml.php">Computer Science &amp; Engineering (AI
                                    &amp; ML)</a></li>
                            <li><a class="dropdown-item" href="eee.php">Electrical &amp; Electronics Engineering</a>
                            </li>
                            <li><a class="dropdown-item" href="ece.php">Electronics &amp; Communication Engineering</a>
                            </li>
                            <li><a class="dropdown-item" href="mech.php">Mechanical Engineering</a></li>
                            <li><a class="dropdown-item" href="science_humanities.php">Department of Science and
                                    Humanities</a></li>
                            <li><a class="dropdown-item" href="mech_tamil.php">Mechanical Engineering (Tamil Medium)</a>
                            </li>
                            <li><a class="dropdown-item" href="civil_tamil.php"> Civil Engineering (Tamil Medium)</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gallery.php">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="hostel_fees.php">Hostel Fees</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="downloads.php">Downloads</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 section-title">Hostel Fees Payment</h2>

            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <!-- Current Academic Year Hostel Fees -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">Current Academic Year Hostel Fees</h4>
                        </div>
                        <div class="card-body">
                            <?php
                            $current_year = date('Y');
                            $next_year = $current_year + 1;
                            $current_academic_year = $current_year . '-' . $next_year;
                            
                            $current_fees = $conn->query("SELECT * FROM hostel_fees WHERE academic_year = '$current_academic_year' AND is_active = 1 ORDER BY id DESC");
                            
                            if ($current_fees->num_rows > 0) {
                                while ($row = $current_fees->fetch_assoc()) {
                                    echo "<div class='d-flex justify-content-between align-items-center mb-3 p-3 border rounded'>
                                            <div>
                                                <h5 class='mb-1'>{$row['title']}</h5>
                                                <p class='mb-1 text-muted'>{$row['description']}</p>
                                                <small class='text-muted'>Academic Year: {$row['academic_year']} | File Size: {$row['file_size']}</small>
                                            </div>
                                            <a href='download_hostel_file.php?id={$row['id']}' class='btn btn-primary'>
                                                <i class='fas fa-download me-1'></i>Download PDF
                                            </a>
                                        </div>";
                                }
                            } else {
                                echo "<p class='text-center text-muted'>No hostel fees information available for current academic year.</p>";
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Previous Years Hostel Fees -->
                    <div class="card">
                        <div class="card-header bg-secondary text-white">
                            <h4 class="mb-0">Previous Academic Years</h4>
                        </div>
                        <div class="card-body">
                            <?php
                            $previous_fees = $conn->query("SELECT * FROM hostel_fees WHERE academic_year != '$current_academic_year' AND is_active = 1 ORDER BY academic_year DESC");
                            
                            if ($previous_fees->num_rows > 0) {
                                while ($row = $previous_fees->fetch_assoc()) {
                                    echo "<div class='d-flex justify-content-between align-items-center mb-3 p-3 border rounded'>
                                            <div>
                                                <h6 class='mb-1'>{$row['title']}</h6>
                                                <p class='mb-1 text-muted'>{$row['description']}</p>
                                                <small class='text-muted'>Academic Year: {$row['academic_year']} | File Size: {$row['file_size']}</small>
                                            </div>
                                            <a href='download_hostel_file.php?id={$row['id']}' class='btn btn-outline-primary btn-sm'>
                                                <i class='fas fa-download me-1'></i>Download
                                            </a>
                                        </div>";
                                }
                            } else {
                                echo "<p class='text-center text-muted'>No previous hostel fees information available.</p>";
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Important Notes -->
                    <div class="card mt-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Important Information</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>Hostel fees should be paid at the
                                    beginning of each academic year</li>
                                <li><i class="fas fa-check text-success me-2"></i>Late payment may attract penalty
                                    charges</li>
                                <li><i class="fas fa-check text-success me-2"></i>For any payment-related queries,
                                    contact hostel office</li>
                                <li><i class="fas fa-check text-success me-2"></i>Keep the payment receipt safely for
                                    future reference</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>