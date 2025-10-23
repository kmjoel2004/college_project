<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AICTE Approvals - Anna University Chennai</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <!-- University Header with Logo -->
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
                            data-bs-toggle="dropdown">
                            Administration
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="vice_chancellor.php">Vice Chancellor</a></li>
                            <li><a class="dropdown-item" href="registrar.php">Registrar</a></li>
                            <li><a class="dropdown-item" href="director_ccc.php">Director(CCC)</a></li>
                            <li><a class="dropdown-item" href="dean_desk.php">Dean Desk</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown">
                            Departments
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="civil.php">Civil Engineering</a></li>
                            <li><a class="dropdown-item" href="cse.php">Computer Science &amp; Engineering</a></li>
                            <li><a class="dropdown-item" href="cse_aiml.php">Computer Science &amp; Engineering (AI
                                    &amp;
                                    ML)</a>
                            </li>
                            <li><a class="dropdown-item" href="eee.php">Electrical &amp; Electronics
                                    Engineering</a>
                            </li>
                            <li><a class="dropdown-item" href="ece.php">Electronics &amp; Communication
                                    Engineering</a>
                            </li>
                            <li><a class="dropdown-item" href="mech.php">Mechanical Engineering</a></li>
                            <li><a class="dropdown-item" href="science_humanities.php">Department of Science and
                                    Humanities</a></li>
                            <li><a class="dropdown-item" href="mech_tamil.php">Mechanical Engineering (Tamil
                                    Medium)</a>
                            </li>
                            <li><a class="dropdown-item" href="civil_tamil.php"> Civil Engineering (Tamil
                                    Medium)</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gallery.php">Gallery</a>
                    </li>
                    <?php
                    // Get current year for admission
                    $current_year = date('Y');
                    $next_year = $current_year + 1;
                    $academic_year = $current_year . '-' . $next_year;
                    ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown">
                            Admission <?php echo $current_year; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <?php
                            $admission_result = $conn->query("SELECT * FROM admission_content WHERE is_active = 1 AND academic_year = '$academic_year' ORDER BY display_order ASC");
                            if ($admission_result->num_rows > 0) {
                                while ($row = $admission_result->fetch_assoc()) {
                                    if ($row['content_type'] === 'pdf' && !empty($row['file_path'])) {
                                        echo "<li><a class='dropdown-item' href='uploads/admission/{$row['file_path']}' target='_blank'>{$row['title']}</a></li>";
                                    } elseif ($row['content_type'] === 'link' && !empty($row['redirect_url'])) {
                                        echo "<li><a class='dropdown-item' href='{$row['redirect_url']}' target='_blank'>{$row['title']}</a></li>";
                                    } else {
                                        echo "<li><a class='dropdown-item' href='#'>{$row['title']}</a></li>";
                                    }
                                }
                            } else {
                                // Default items if no content in database
                                echo "
                                <li><a class='dropdown-item' href='#'>College Fees Structure</a></li>
                                <li><a class='dropdown-item' href='#'>Hostel Fees Structure</a></li>
                                <li><a class='dropdown-item' href='#'>Documents Required</a></li>
                                <li><a class='dropdown-item' href='#'>Instructions & Fees Payment Procedure</a></li>
                                <li><a class='dropdown-item' href='#'>Medical Fitness Form</a></li>
                                <li><a class='dropdown-item' href='#'>Govt. School 7.5 Reservation Admitted Undertaking Form</a></li>
                                <li><a class='dropdown-item' href='#'>YouTube Demo Video</a></li>";
                            }
                            ?>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown">
                            AICET
                        </a>
                        <ul class="dropdown-menu">
                            <?php
                            $aicet_result = $conn->query("SELECT * FROM aicet_content WHERE is_active = 1 ORDER BY academic_year DESC, display_order ASC");
                            if ($aicet_result->num_rows > 0) {
                                while ($row = $aicet_result->fetch_assoc()) {
                                    if ($row['content_type'] === 'pdf' && !empty($row['file_path'])) {
                                        echo "<li><a class='dropdown-item' href='uploads/aicet/{$row['file_path']}' target='_blank'>{$row['title']} ({$row['academic_year']})</a></li>";
                                    } elseif ($row['content_type'] === 'link' && !empty($row['redirect_url'])) {
                                        echo "<li><a class='dropdown-item' href='{$row['redirect_url']}' target='_blank'>{$row['title']} ({$row['academic_year']})</a></li>";
                                    } else {
                                        echo "<li><a class='dropdown-item' href='#'>{$row['title']} ({$row['academic_year']})</a></li>";
                                    }
                                }
                            } else {
                                // Default items if no content in database
                                echo "
                                <li><a class='dropdown-item' href='#'>EoA 2024-2025</a></li>
                                <li><a class='dropdown-item' href='#'>EoA 2023-2024</a></li>
                                <li><a class='dropdown-item' href='#'>EoA 2022-2023</a></li>
                                <li><a class='dropdown-item' href='#'>EoA 2021-2022</a></li>
                                <li><a class='dropdown-item' href='#'>EoA 2020-2021</a></li>
                                <li><a class='dropdown-item' href='#'>EoA 2019-2020</a></li>
                                <li><a class='dropdown-item' href='#'>MANDATORY DISCLOSURE (2024-25)</a></li>";
                            }
                            ?>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.html">About</a>
                    </li>
                </ul>
                <div class="navbar-nav ms-auto">
                    <div class="nav-item">
                        <a class="btn btn-outline-light btn-sm admin-btn" href="login.php">
                            <i class="fas fa-user-shield me-2"></i>Admin Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 section-title">AICTE Approvals & Accreditation</h2>

            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">Approval Documents</h4>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                <?php
                                $aicet_result = $conn->query("SELECT * FROM aicet_content WHERE is_active = 1 ORDER BY academic_year DESC");
                                
                                if ($aicet_result->num_rows > 0) {
                                    while ($aicet_row = $aicet_result->fetch_assoc()) {
                                        if ($aicet_row['content_type'] === 'pdf' && !empty($aicet_row['file_path'])) {
                                            echo "<a href='uploads/aicet/{$aicet_row['file_path']}' target='_blank' class='list-group-item list-group-item-action'>
                                                    <div class='d-flex w-100 justify-content-between'>
                                                        <h5 class='mb-1'>{$aicet_row['title']}</h5>
                                                        <small>{$aicet_row['academic_year']}</small>
                                                    </div>
                                                    <p class='mb-1'>Click to view/download the approval document</p>
                                                    <small class='text-muted'>PDF Document</small>
                                                </a>";
                                        } elseif ($aicet_row['content_type'] === 'link' && !empty($aicet_row['redirect_url'])) {
                                            echo "<a href='{$aicet_row['redirect_url']}' target='_blank' class='list-group-item list-group-item-action'>
                                                    <div class='d-flex w-100 justify-content-between'>
                                                        <h5 class='mb-1'>{$aicet_row['title']}</h5>
                                                        <small>{$aicet_row['academic_year']}</small>
                                                    </div>
                                                    <p class='mb-1'>Click to visit the external approval page</p>
                                                    <small class='text-muted'>External Link</small>
                                                </a>";
                                        }
                                    }
                                } else {
                                    echo "<div class='list-group-item'>
                                            <p class='mb-0 text-muted'>No AICTE approval documents available at the moment.</p>
                                        </div>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </section>




    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>