<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
        Anna University Chennai - University College of Engineering, Panruti
    </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Font Awesome -->

    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css" />
    <link rel="icon" type="images" href="./favicon.ico" />
</head>

<body>
    <!-- University Header with Logo -->
    <div class="university-header">
        <div class="container">
            <div class="logo-container text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <div class="index-topic">
                        <img src="uceplogo.png" alt="Anna University Chennai Logo" class="logo" />
                        <div class="index-maintext">
                            <h1 class="university-name">ANNA UNIVERSITY CHENNAI</h1>

                            <h2 class="college-name">
                                பல்கலைக்கழகப் பொறியியல் கல்லூரி, பண்ருட்டி
                            </h2>
                            <h2 class="college-names">
                                UNIVERSITY COLLEGE OF ENGINEERING, PANRUTI
                            </h2>
                            <p class="mb-0 text-muted sub-topic">
                                (A Constituent College of Anna University Chennai)
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Marquee for announcements -->
    <div class=" marquee">
        <div class="container">
            <marquee behavior="scroll" direction="left">
                <strong>Announcements:</strong>
                <?php
            include 'config.php';
            $result = $conn->query("SELECT content FROM announcements WHERE id =
          1"); if ($result->num_rows > 0) { $row = $result->fetch_assoc(); echo
          htmlspecialchars($row['content']); } else { echo "2025 Admissions Open
          | Last date for application submission: October 30, 2025 | Entrance
          exam scheduled for November 15, 2025"; } ?>
            </marquee>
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
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown">
                            Administration
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="vice_chancellor.php">Vice
                                    Chancellor</a></li>
                            <li><a class="dropdown-item" href="registrar.php">Registrar</a></li>
                            <li><a class="dropdown-item" href="director_ccc.php">Director(CCC)</a>
                            </li>
                            <li><a class="dropdown-item" href="dean_desk.php">Dean Desk</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown">
                            Departments
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="civil.php">Civil Engineering</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="cse.php">Computer Science &amp;
                                    Engineering</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="eee.php">Electrical &amp; Electronics
                                    Engineering</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="ece.php">Electronics &amp;
                                    Communication Engineering</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="mech.php">Mechanical Engineering</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="science_humanities.php">Department of
                                    Science and
                                    Humanities</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="cse_aiml.php">Computer Science &amp;
                                    Engineering (AI
                                    &amp; ML)</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="civil_tamil.php">Civil Engineering
                                    (Tamil Medium)</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="mech_tamil.php">Mechanical
                                    Engineering (Tamil Medium)</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="gallery.php">Gallery</a>
                    </li>
                    <?php
                    include 'config.php';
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
                            AICTE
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
                        <a class="nav-link" href="student_portal.php">Student Portal</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="contact.html">Contact</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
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

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4 img-txt">
                Excellence in Engineering Education
            </h1>
            <p class="lead mb-4 img-txt">
                Preparing future engineers with cutting-edge knowledge, practical
                skills, and ethical values.
            </p>
        </div>
    </section>

    <!-- Stats Counter -->
    <section class="stats-counter">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-number">950+</div>
                    <div class="stat-label">Students</div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-number">60+</div>
                    <div class="stat-label">Faculty</div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-number">7+</div>
                    <div class="stat-label">Courses</div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-number">70%</div>
                    <div class="stat-label">Placement Rate</div>
                </div>
            </div>
        </div>
    </section>
    <!-- News & Events Auto Scrolling Section -->
    <section class="news-events-scroll">
        <div class="container">
            <h2 class="text-center mb-5 section-title newandevent">News & Events</h2>

            <div class="scroll-container">
                <div class="scroll-content">
                    <?php
                include 'config.php';
                $result = $conn->query("SELECT * FROM news_events ORDER BY date DESC LIMIT 6");
                while ($row = $result->fetch_assoc()) {
                    $badge_class = $row['type'] == 'news' ? 'news-badge' : 'event-badge';
                    $badge_text = strtoupper($row['type']);
                    $date_class = $row['type'] == 'news' ? 'news-date' : 'event-date';
                    
                    echo "<div class='scroll-item'>
                        <div class='{$badge_class}'>{$badge_text}</div>
                        <div class='scroll-item-content'>
                            <h5>{$row['title']}</h5>
                            <p>{$row['description']}</p>
                            <span class='{$date_class}'>" . date('M j, Y', strtotime($row['date'])) . "</span>
                        </div>
                    </div>";
                }
                ?>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="newsandevent.php" class="btn btn-primary">View All News & Events</a>
            </div>
        </div>
    </section>
    <!-- Vision & Mission -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <h2 class="section-title">Our Vision</h2>
                    <p>
                        To provide valuable resources for industry and society through excellence in technical education
                        and research.
                    </p>

                </div>
                <div class="col-lg-6 mb-4">
                    <h2 class="section-title">Our Mission</h2>
                    <ul>
                        <li>To offer state-of-the-art undergraduate</li>
                        <li>To generate new knowledge by engaging in cutting-edge research.</li>

                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Academic Programs -->
    <section class="academic-programs">
        <div class="container">
            <h2 class="text-center mb-5 section-title">Academic Programs</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card program-card">
                        <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                            class="card-img-top" alt="Civil Engineering" />
                        <div class="card-body">
                            <h5 class="card-title">Civil Engineering</h5>
                            <p class="card-text">
                                B.E. Civil Engineering program with focus on infrastructure
                                development construction.
                            </p>
                            <a href="civil.php" class="btn btn-primary">view details</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card program-card">
                        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                            class="card-img-top" alt="Computer Science" />
                        <div class="card-body">
                            <h5 class="card-title">Computer Science & Engineering</h5>
                            <p class="card-text">
                                B.E. CSE program with specialization in AI, Data Science, and Cyber Security.
                            </p>
                            <a href="cse.php" class="btn btn-primary">view details</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card program-card">
                        <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                            class="card-img-top" alt="Electronics and Communication Engineering" />
                        <div class="card-body">
                            <h5 class="card-title">Electronics & Communication</h5>
                            <p class="card-text">
                                B.E. ECE program focusing on VLSI, Embedded Systems, and Communication Technologies.
                            </p>
                            <a href="ece.php" class="btn btn-primary">view details</a>
                        </div>
                    </div>
                </div>
                <!-- Electrical Engineering -->
                <div class="col-md-4 mb-4">
                    <div class="card program-card">
                        <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                            class="card-img-top" alt="Electrical Engineering" />
                        <div class="card-body">
                            <h5 class="card-title">Electrical & Electronics Engineering</h5>
                            <p class="card-text">
                                B.E. EEE program with focus on power systems, smart grids, and
                                renewable energy.
                            </p>
                            <a href="eee.php" class="btn btn-primary">view details</a>
                        </div>
                    </div>
                </div>

                <!-- Mechanical Engineering -->
                <div class="col-md-4 mb-4">
                    <div class="card program-card">
                        <img src="https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                            class="card-img-top" alt="Mechanical Engineering" />
                        <div class="card-body">
                            <h5 class="card-title">Mechanical Engineering</h5>
                            <p class="card-text">
                                B.E. Mechanical Engineering with emphasis on CAD, Robotics,
                                and Thermal Systems.
                            </p>
                            <a href="mech.php" class="btn btn-primary">view details</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card program-card">
                        <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                            class="card-img-top" alt="Department of Science and Humanities" />
                        <div class="card-body">
                            <h5 class="card-title">Science & Humanities</h5>
                            <p class="card-text">
                                The Department offers foundational courses in Physics,
                                Chemistry, Mathematics, and English.
                            </p>
                            <a href="science_humanities.php" class="btn btn-primary">view
                                details</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card program-card">
                        <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                            class="card-img-top" alt="Department of Science and Humanities" />
                        <div class="card-body">
                            <h5 class="card-title">
                                Computer Science & Engineering (AI & ML)
                            </h5>
                            <p class="card-text">
                                B.E. CSE program with specialization in AI.
                                (Focused on Artificial Intelligence and Computer Science Engineering)
                            </p>
                            <a href="cse_aiml.php" class="btn btn-primary">view details</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card program-card">
                        <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                            class="card-img-top" alt="Department of Science and Humanities" />
                        <div class="card-body">
                            <h5 class="card-title">Civil Engineering (Tamil Medium)</h5>
                            <p class="card-text">
                                B.E. Civil Engineering program with focus on infrastructure
                                development and sustainable construction.
                            </p>
                            <a href="civil_tamil.php" class="btn btn-primary">view details</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card program-card">
                        <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                            class="card-img-top" alt="Department of Science and Humanities" />
                        <div class="card-body">
                            <h5 class="card-title">
                                Mechanical Engineering (Tamil Medium)
                            </h5>
                            <p class="card-text">
                                B.E. Mechanical Engineering with emphasis on CAD, Robotics, and Thermal Systems
                                (Focused on advanced design automation.)
                            </p>
                            <a href="mech_tamil.php" class="btn btn-primary">view details</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Links -->
    <section class="quick-links">
        <div class="container">
            <h2 class="text-center mb-5 section-title">Quick Links</h2>
            <div class="row">
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center p-4">
                        <div class="card-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h5>Library</h5>
                        <p>Access digital resources and research materials</p>
                        <a href="lib.html" class="btn btn-outline-primary">Explore</a>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center p-4">
                        <div class="card-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h5>Placement</h5>
                        <p>Career opportunities and placement support</p>
                        <a href="#" class="btn btn-outline-primary">Learn More</a>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center p-4">
                        <div class="card-icon">
                            <i class="fas fa-running"></i>
                        </div>
                        <h5>Sports</h5>
                        <p>Athletics and recreational facilities and support</p>
                        <a href="#" class="btn btn-outline-primary">Discover</a>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center p-4">
                        <div class="card-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <h5>Hostel</h5>
                        <p>Safe and comfortable accommodation</p>
                        <a href="hostel.php" class="btn btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Campus Life -->
    <section class="campus-life">
        <div class="container">
            <h2 class="text-center mb-5 section-title">Campus Life</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <img src="https://images.unsplash.com/photo-1562774053-701939374585?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                        class="campus-image w-100" alt="Campus Building" />
                    <h4 class="mt-3">Modern Infrastructure</h4>
                    <p>
                        State-of-the-art laboratories, smart classrooms, and advanced
                        research facilities.
                    </p>
                </div>
                <div class="col-md-4 mb-4">
                    <img src="https://images.unsplash.com/photo-1541336032412-2048a678540d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                        class="campus-image w-100" alt="Student Activities" />
                    <h4 class="mt-3">Student Activities</h4>
                    <p>
                        Clubs, technical festivals, cultural events, and sports
                        competitions.
                    </p>
                </div>
                <div class="col-md-4 mb-4">
                    <img src="https://images.unsplash.com/photo-1588072432836-e10032774350?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                        class="campus-image w-100" alt="Research" />
                    <h4 class="mt-3">Research & Innovation</h4>
                    <p>Cutting-edge research projects and innovation centers.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- Campus Services & Resources -->
    <section class="campus-services">
        <div class="container">
            <h2 class="text-center mb-5 section-title">Campus Services & Resources</h2>
            <div class="row">
                <!-- AICTE Approvals -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <h5>AICTE Approvals</h5>
                            <p>Official approvals and accreditation documents</p>
                            <a href="" class="btn btn-outline-primary btn-sm">View Details</a>
                        </div>
                    </div>
                </div>

                <!-- Online Fees Payment -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <h5>Online Fees Payment</h5>
                            <p>Secure online payment gateway for fee transactions</p>
                            <a href="https://www.auegov.ac.in/" class="btn btn-outline-primary btn-sm">Pay Now</a>
                        </div>
                    </div>
                </div>

                <!-- Research -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-flask"></i>
                            </div>
                            <h5>Research</h5>
                            <p>Research centers, projects and publications</p>
                            <a href="https://cfr.annauniv.edu/research/academics/index.php"
                                class="btn btn-outline-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>

                <!-- Downloads -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-download"></i>
                            </div>
                            <h5>Downloads</h5>
                            <p>Forms, circulars, and important documents</p>
                            <a href="downloads.php" class="btn btn-outline-primary btn-sm">Download</a>
                        </div>
                    </div>
                </div>

                <!-- Hostel Fees Payment -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-home"></i>
                            </div>
                            <h5>Hostel Fees Payment</h5>
                            <p>Online payment for hostel accommodation fees</p>
                            <a href="hostel_fees.php" class="btn btn-outline-primary btn-sm">Pay
                                Fees</a>
                        </div>
                    </div>
                </div>

                <!-- Internal Committee -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h5>Internal Committee</h5>
                            <p>Various internal committees and their functions</p>
                            <a href="internal_committee.php" class="btn btn-outline-primary btn-sm">View Committees</a>
                        </div>
                    </div>
                </div>

                <!-- Mandatory Disclosure -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <h5>Mandatory Disclosure</h5>
                            <p>Statutory disclosures and compliance information</p>
                            <a href="mandatory_disclosure.php" class="btn btn-outline-primary btn-sm">View Details</a>
                        </div>
                    </div>
                </div>

                <!-- Feedback -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-comment-dots"></i>
                            </div>
                            <h5>Feedback</h5>
                            <p>Provide feedback for continuous improvement</p>
                            <a href="feedback.php" class="btn btn-outline-primary btn-sm">Submit Feedback</a>
                        </div>
                    </div>
                </div>

                <!-- Grievance Redressal -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-balance-scale"></i>
                            </div>
                            <h5>Grievance Redressal</h5>
                            <p>Platform for addressing student grievances</p>
                            <a href="grievance_committee.php" class="btn btn-outline-primary btn-sm">view
                                Grievance</a>
                        </div>
                    </div>
                </div>

                <!-- Internal Quality Assurance -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h5>IQAC</h5>
                            <p>Internal Quality Assurance Cell activities</p>
                            <a href="iqac.php" class="btn btn-outline-primary btn-sm">Learn More</a>
                        </div>
                    </div>
                </div>

                <!-- SC/ST Cell -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-hands-helping"></i>
                            </div>
                            <h5>SC/ST Cell</h5>
                            <p>Support and welfare for SC/ST students</p>
                            <a href="scst_committee.php" class="btn btn-outline-primary btn-sm">Contact Cell</a>
                        </div>
                    </div>
                </div>

                <!-- Innovation Cell -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                            <h5>Innovation Cell</h5>
                            <p>Promoting innovation and entrepreneurship</p>
                            <a href="innovation_cell.php" class="btn btn-outline-primary btn-sm">Explore</a>
                        </div>
                    </div>
                </div>

                <!-- Student Grievance Cell -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <h5>Student Grievance Cell</h5>
                            <p>Dedicated cell for student concerns</p>
                            <a href="student_grievance.php" class="btn btn-outline-primary btn-sm">Report Issue</a>
                        </div>
                    </div>
                </div>

                <!-- Anti Ragging Committee -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-ban"></i>
                            </div>
                            <h5>Anti Ragging</h5>
                            <p>Zero tolerance policy against ragging</p>
                            <a href="anti_ragging.php" class="btn btn-outline-primary btn-sm">Know
                                More</a>
                        </div>
                    </div>
                </div>

                <!-- OMBUDSMAN Committee -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-gavel"></i>
                            </div>
                            <h5>OMBUDSMAN</h5>
                            <p>Independent grievance resolution mechanism</p>
                            <a href="#" class="btn btn-outline-primary btn-sm">Contact</a>
                        </div>
                    </div>
                </div>

                <!-- COE -->
                <div class="col-md-3 col-6 mb-4">
                    <div class="card text-center service-card h-100">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="fas fa-university"></i>
                            </div>
                            <h5>COE</h5>
                            <p>Controller of Examinations</p>
                            <a href="https://acoe.annauniv.edu/" class="btn btn-outline-primary btn-sm">Examination
                                Info</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Scroll indicator -->
    <div class="scroll-indicator">
        <div class="scroll-text">Scroll Down</div>
        <div class="scroll-arrow">↓</div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>ANNA UNIVERSITY CHENNAI</h5>
                    <p>University College of Engineering, Panruti</p>
                    <p>Panruti, Cuddalore District<br />Tamil Nadu 607106</p>
                    <p><i class="fas fa-phone me-2"></i> +91 04142 241000</p>
                    <p><i class="fas fa-envelope me-2"></i> info@ucep.edu.in</p>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="https://cfr.annauniv.edu/research/academics/index.php">Research</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Resources</h5>
                    <ul class="list-unstyled">
                        <li><a href="lib.html">Library</a></li>
                        <li><a href="student_portal.php">Student Portal</a></li>
                        <li><a href="https://maps.app.goo.gl/ZPtXLLEEjUxChSA79">Campus Map</a></li>

                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5>Connect With Us</h5>
                    <div class="d-flex">
                        <a href="https://www.facebook.com/share/1MLBquEQnd/" class="me-3 text-white"><i
                                class="fab fa-facebook-f fa-lg"></i></a>
                        <a href="https://x.com/EduUcep?t=IxnaTyIhOx-IBq-rdgi6Zw&s=08 " class="me-3 text-white"><i
                                class="fab fa-twitter fa-lg"></i></a>
                        <a href="https://www.instagram.com/eduucep?igsh=MXFscXd4ZjN0eDdneg==" class="me-3 text-white"><i
                                class="fab fa-instagram fa-lg"></i></a>
                        <a href="https://www.linkedin.com/in/ucep-ucep-03b05638b?utm_source=share_via&utm_content=profile&utm_medium=member_android"
                            class="me-3 text-white"><i class="fab fa-linkedin-in fa-lg"></i></a>
                        <a href="https://www.youtube.com/@Ucepedu" class="text-white"><i
                                class="fab fa-youtube fa-lg"></i></a>
                    </div>

                </div>
            </div>
            <hr />
            <div class="row">
                <div class="col-md-6">
                    <p>
                        &copy; 2025 Anna University Chennai - University College of Engineering,
                        Panruti. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="teams.html" class="text-white">&copy; 2025 Coding Club</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js">
    </script>
</body>

</html>