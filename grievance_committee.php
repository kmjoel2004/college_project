<?php
include 'config.php';

// Get the active committee
$committee_result = $conn->query("SELECT * FROM grievance_committees WHERE is_active = 1 LIMIT 1");

if ($committee_result->num_rows > 0) {
    $committee = $committee_result->fetch_assoc();
    
    // Get committee members
    $members_result = $conn->query("
        SELECT * FROM grievance_members 
        WHERE committee_id = {$committee['id']} AND is_active = 1 
        ORDER BY 
            CASE member_type 
                WHEN 'faculty' THEN 1
                WHEN 'student' THEN 2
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
    <title>Grievance Redressal Committee - Anna University Chennai</title>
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
                        <a class="nav-link" href="internal_committee.php">Internal Committee</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="grievance_committee.php">Grievance Redressal</a>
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
            <h2 class="text-center mb-5 section-title">Grievance Redressal Committee</h2>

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

                            <!-- Faculty Members -->
                            <div class="mb-5">
                                <h5 class="text-primary border-bottom pb-2">Faculty Members</h5>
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
                                <p class="text-muted">No faculty members assigned.</p>
                                <?php endif; ?>
                            </div>

                            <!-- Student Members -->
                            <div class="mb-5">
                                <h5 class="text-primary border-bottom pb-2">Student Members</h5>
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
                                <p class="text-muted">No student members assigned.</p>
                                <?php endif; ?>
                            </div>


                        </div>
                    </div>

                    <?php else: ?>
                    <div class="alert alert-info text-center">
                        <h4>No Grievance Redressal Committee Information Available</h4>
                        <p>Committee details are not yet available.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>