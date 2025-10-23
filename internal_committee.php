<?php
include 'config.php';

// Get the active committee
$committee_result = $conn->query("SELECT * FROM internal_committees WHERE is_active = 1 LIMIT 1");

if ($committee_result->num_rows > 0) {
    $committee = $committee_result->fetch_assoc();
    
    // Get committee members
    $members_result = $conn->query("
        SELECT * FROM committee_members 
        WHERE committee_id = {$committee['id']} AND is_active = 1 
        ORDER BY 
            CASE member_type 
                WHEN 'presiding_officer' THEN 1
                WHEN 'faculty' THEN 2
                WHEN 'non_teaching' THEN 3
                WHEN 'student' THEN 4
            END,
            display_order
    ");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internal Committee - Anna University Chennai</title>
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
                        <a class="nav-link active" href="internal_committee.php">Internal Committee</a>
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
            <h2 class="text-center mb-5 section-title">Internal Committee</h2>

            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <?php if (isset($committee) && $members_result->num_rows > 0): ?>
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0"><?php echo $committee['committee_name']; ?></h4>
                            <?php if ($committee['academic_year']): ?>
                            <p class="mb-0">Academic Year: <?php echo $committee['academic_year']; ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <?php if ($committee['description']): ?>
                            <p class="lead"><?php echo $committee['description']; ?></p>
                            <?php endif; ?>

                            <!-- Presiding Officer -->
                            <div class="mb-5">
                                <h5 class="text-primary border-bottom pb-2">Presiding Officer</h5>
                                <?php
                                $members_result->data_seek(0);
                                $has_presiding = false;
                                while($member = $members_result->fetch_assoc()):
                                    if ($member['member_type'] === 'presiding_officer'):
                                        $has_presiding = true;
                                ?>
                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <strong><?php echo $member['member_name']; ?></strong><br>
                                        <span class="text-muted"><?php echo $member['designation']; ?></span>
                                        <?php if ($member['department']): ?>
                                        <br><small class="text-muted">Department:
                                            <?php echo $member['department']; ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endif; endwhile; ?>

                                <?php if (!$has_presiding): ?>
                                <p class="text-muted">No presiding officer assigned.</p>
                                <?php endif; ?>
                            </div>

                            <!-- Faculty Representatives -->
                            <div class="mb-5">
                                <h5 class="text-primary border-bottom pb-2">Faculty Representatives</h5>
                                <?php
                                $members_result->data_seek(0);
                                $has_faculty = false;
                                while($member = $members_result->fetch_assoc()):
                                    if ($member['member_type'] === 'faculty'):
                                        $has_faculty = true;
                                ?>
                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <strong><?php echo $member['member_name']; ?></strong><br>
                                        <span class="text-muted"><?php echo $member['designation']; ?></span>
                                        <?php if ($member['department']): ?>
                                        <br><small class="text-muted">Department:
                                            <?php echo $member['department']; ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endif; endwhile; ?>

                                <?php if (!$has_faculty): ?>
                                <p class="text-muted">No faculty representatives assigned.</p>
                                <?php endif; ?>
                            </div>

                            <!-- Non-Teaching Representatives -->
                            <div class="mb-5">
                                <h5 class="text-primary border-bottom pb-2">Non-Teaching Representatives</h5>
                                <?php
                                $members_result->data_seek(0);
                                $has_non_teaching = false;
                                while($member = $members_result->fetch_assoc()):
                                    if ($member['member_type'] === 'non_teaching'):
                                        $has_non_teaching = true;
                                ?>
                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <strong><?php echo $member['member_name']; ?></strong><br>
                                        <span class="text-muted"><?php echo $member['designation']; ?></span>
                                        <?php if ($member['department']): ?>
                                        <br><small class="text-muted">Department:
                                            <?php echo $member['department']; ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endif; endwhile; ?>

                                <?php if (!$has_non_teaching): ?>
                                <p class="text-muted">No non-teaching representatives assigned.</p>
                                <?php endif; ?>
                            </div>

                            <!-- Student Representatives -->
                            <div class="mb-5">
                                <h5 class="text-primary border-bottom pb-2">Student Representatives</h5>
                                <?php
                                $members_result->data_seek(0);
                                $has_student = false;
                                while($member = $members_result->fetch_assoc()):
                                    if ($member['member_type'] === 'student'):
                                        $has_student = true;
                                ?>
                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <strong><?php echo $member['member_name']; ?></strong><br>
                                        <span class="text-muted"><?php echo $member['designation']; ?></span>
                                        <?php if ($member['department']): ?>
                                        <br><small class="text-muted">Year & Department:
                                            <?php echo $member['department']; ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endif; endwhile; ?>

                                <?php if (!$has_student): ?>
                                <p class="text-muted">No student representatives assigned.</p>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>

                    <?php else: ?>
                    <div class="alert alert-info text-center">
                        <h4>No Internal Committee Information Available</h4>
                        <p>Internal committee details are not yet available.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>ANNA UNIVERSITY CHENNAI</h5>
                    <p>University College of Engineering, Panruti</p>
                    <p>Panruti, Cuddalore District<br>Tamil Nadu 607106</p>
                    <p><i class="fas fa-phone me-2"></i> +91 04142241000</p>
                    <p><i class="fas fa-envelope me-2"></i> info@ucep.edu.in</p>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="internal_committee.php">Internal Committee</a></li>
                        <li><a href="downloads.php">Downloads</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Committees</h5>
                    <ul class="list-unstyled">
                        <li><a href="internal_committee.php">Internal Committee</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5>Connect With Us</h5>
                    <div class="d-flex">
                        <a href="#" class="me-3 text-white"><i class="fab fa-facebook-f fa-lg"></i></a>
                        <a href="#" class="me-3 text-white"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="me-3 text-white"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="me-3 text-white"><i class="fab fa-linkedin-in fa-lg"></i></a>
                    </div>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-12">
                    <p class="footer-text text-center mb-0">&copy; 2025 Anna University Chennai - University College of
                        Engineering,
                        Panruti. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>