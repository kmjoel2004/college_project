<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Computer Science & Engineering - UCEP</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link rel="icon" type="images" href="./favicon.ico">
    <style>
    :root {
        --primary-color: #1a4b8c;
        --secondary-color: #e63946;
        --accent-color: #2a9d8f;
        --light-color: #f8f9fa;
        --dark-color: #343a40;
    }

    body {
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
        line-height: 1.6;
        margin: 0;
        padding: 0;
    }

    .logo {
        height: 70px;
        margin-right: 15px;
    }

    .university-header {
        text-align: center;
        padding: 15px 0;
        background: #f8f9fa;
    }

    .university-name {
        font-size: 1.2rem;
        margin: 0;
        font-weight: bold;
    }

    .college-name {
        font-size: 1rem;
        margin: 0;
        color: #555;
    }

    /* Department Page Styles */
    .department-header {
        background: linear-gradient(135deg, var(--primary-color), #2a9d8f);
        color: white;
        padding: 60px 0;
        text-align: center;
    }

    .department-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .department-subtitle {
        font-size: 1.2rem;
        opacity: 0.9;
    }

    .faculty-section {
        padding: 60px 0;
        background-color: #f8f9fa;
    }

    .section-title {
        color: var(--primary-color);
        border-bottom: 3px solid var(--accent-color);
        padding-bottom: 10px;
        margin-bottom: 30px;
        display: inline-block;
        font-size: 2rem;
        font-weight: 600;
    }

    .faculty-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        margin-bottom: 30px;
        overflow: hidden;
        height: 100%;
    }

    .faculty-card:hover {
        transform: translateY(-5px);
    }

    .faculty-img {
        width: 50%;
        height: 250px;
        object-fit: cover;
        margin: 20px auto;
        display: block;
        border-radius: 10px;
    }

    .hod-img {
        width: 40%;
        height: 220px;
        object-fit: cover;
        margin: 20px auto;
        display: block;
        border-radius: 10px;
    }

    .faculty-info {
        padding: 20px;
        text-align: center;
    }

    .faculty-name {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 5px;
    }

    .faculty-designation {
        color: var(--accent-color);
        font-weight: 500;
        margin-bottom: 10px;
    }

    .faculty-qualification {
        font-size: 0.9rem;
        color: #666;
        margin-bottom: 15px;
    }

    .faculty-contact {
        font-size: 0.85rem;
        color: #888;
        margin-bottom: 5px;
    }

    .faculty-details {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        padding: 30px;
        margin-bottom: 30px;
    }

    .detail-section {
        margin-bottom: 20px;
    }

    .detail-title {
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 10px;
    }

    /* Responsive Design */
    @media (max-width: 991px) {
        .navbar-nav {
            flex-direction: column;
        }

        .navbar-nav .nav-item {
            flex: none;
            text-align: left;
            width: 100%;
        }

        .navbar-nav .nav-link {
            padding: 12px 15px;
            margin: 1px 0;
            border-radius: 0;
            text-align: left;
        }

        .navbar {
            position: relative;
            top: 0;
        }

        .logo-container {
            flex-direction: column;
            text-align: center;
        }

        .logo {
            margin-right: 0;
            margin-bottom: 10px;
        }

        .university-name {
            font-size: 1.5rem;
        }

        .college-name {
            font-size: 1.1rem;
        }

        .faculty-img {
            width: 60%;
            height: 220px;
        }

        .hod-img {
            width: 50%;
            height: 200px;
        }
    }

    @media (max-width: 768px) {
        .department-title {
            font-size: 2rem;
        }

        .section-title {
            font-size: 1.6rem;
        }

        .faculty-img {
            width: 70%;
            height: 200px;
        }

        .hod-img {
            width: 60%;
            height: 180px;
        }
    }

    @media (max-width: 576px) {
        .faculty-img {
            width: 80%;
            height: 180px;
        }

        .hod-img {
            width: 70%;
            height: 160px;
        }
    }

    /* Utility Classes */
    .text-justify {
        text-align: justify;
    }

    .bg-light-custom {
        background-color: #f8f9fa;
    }

    .no-faculty {
        text-align: center;
        padding: 40px;
        color: #666;
    }

    .faculty-section h3 {
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 25px;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--accent-color);
    }
    </style>
</head>

<body>
    <!-- University Header with Logo -->
    <div class="university-header" style="z-index: 1030;">
        <div class="container">
            <div class="logo-container text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <img src="uceplogo.png" alt="Anna University Chennai Logo" class="logo" />
                    <div>
                        <h1 class="university-name">ANNA UNIVERSITY CHENNAI</h1>
                        <h2 class="college-name">UNIVERSITY COLLEGE OF ENGINEERING, PANRUTI</h2>
                        <p class="mb-0 text-muted">(A Constituent College of Anna University Chennai)</p>
                        <p class="mb-0 text-muted">An AICTE Approved Institution</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark" style="top: 0px; z-index: 1029;">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <!-- Add other navigation items here -->
                </ul>
            </div>
        </div>
    </nav>

    <!-- Department Header -->
    <section class="department-header">
        <div class="container">
            <h1 class="department-title">Department of Computer Science and Engineering</h1>
            <p class="department-subtitle">Building the Intellectual Capital of Society</p>
        </div>
    </section>

    <!-- Department Overview -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="faculty-details">
                        <h2 class="section-title">About the Department</h2>
                        <div class="text-justify">
                            <p>
                                The future of computing rests here. The department's
                                mission is to advance, evolve and enhance computer science
                                and engineering fundamentals to build the intellectual
                                capital of society. The Department of Computer Science and
                                Engineering, University College of Engineering Panruti,
                                Panruti Campus was established in the year 2008 with a
                                view to render services to the student community to meet
                                the growing global challenges. The Department offers a B.E
                                programme in Computer Science and Engineering.
                            </p>

                            <p>
                                The Department is well equipped with new hardware and
                                software laboratories with Internet and WI-FI connectivity
                                (28 Mbps leased line with OFC connectivity). Special
                                seminars covering latest developments and trends in the
                                field of Computer Science have been conducted in a well
                                equipped hall. The equipments cover Over Head Projector,
                                LCD Projector, and a Public Addressing System.
                            </p>

                            <p>
                                The Department will expand its crucial role within the
                                academic and intellectual development strategy of the
                                University. The Department will be noted for its
                                commitment to applied research, current technological
                                expertise, relevant service to the community and
                                geographic region, and innovative classroom practices and
                                offering courses that will enhance the intellectual
                                capacity and career opportunities for our U.G students,
                                and will provide essential computer literacy skills for
                                other disciplinary students.
                            </p>

                            <p>
                                The department has 14 well-qualified and experienced
                                faculty who excel in their chosen field. Our faculty
                                regularly publish their research work in reputed
                                international, national journals and attend and organize
                                various international conference. It also expand its
                                crucial role within the academic and intellectual
                                development strategy of the university. The department
                                will be noted for its commitment to applied research,
                                current technological expertise, relevant service and
                                career opportunities for our students.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Faculty Section -->
    <section class="faculty-section">
        <div class="container">
            <h2 class="text-center section-title">Our Faculty</h2>

            <?php
            include 'config.php';
            
            // Department name - adjust this based on what's in your database
            $department = "Computer Science & Engineering";
            
            // Try different variations if needed
            $department_variations = [
                "Computer Science & Engineering",
                "Computer Science and Engineering",
                "CSE",
                "Computer Science"
            ];
            
            $faculty_data = [];
            $actual_department = "";
            
            // Find which department name exists in database
            foreach ($department_variations as $dept) {
                $result = $conn->query("SELECT * FROM faculty WHERE department = '$dept'");
                if ($result->num_rows > 0) {
                    $faculty_data = $result->fetch_all(MYSQLI_ASSOC);
                    $actual_department = $dept;
                    break;
                }
            }
            ?>

            <!-- HOD Section - Single member centered -->
            <div class="row mb-5">
                <div class="col-lg-12">
                    <h3 class="mb-4">Head of the Department</h3>
                </div>
                <?php
                $hod_found = false;
                if (!empty($faculty_data)) {
                    foreach ($faculty_data as $faculty) {
                        if (stripos($faculty['designation'], 'head') !== false || 
                            stripos($faculty['designation'], 'hod') !== false) {
                            $hod_found = true;
                            ?>
                <div class="col-lg-6 mx-auto">
                    <div class="faculty-card">
                        <img src="uploads/faculty/<?php echo $faculty['image_path'] ? $faculty['image_path'] : 'default.jpg'; ?>"
                            alt="<?php echo htmlspecialchars($faculty['name']); ?>" class="hod-img" />
                        <div class="faculty-info">
                            <h4 class="faculty-name"><?php echo htmlspecialchars($faculty['name']); ?></h4>
                            <p class="faculty-designation"><?php echo htmlspecialchars($faculty['designation']); ?></p>
                            <p class="faculty-qualification"><?php echo htmlspecialchars($faculty['qualification']); ?>
                            </p>
                            <p class="faculty-contact">Email: <?php echo htmlspecialchars($faculty['email']); ?></p>
                            <?php if (!empty($faculty['phone'])): ?>
                            <p class="faculty-contact">Phone: <?php echo htmlspecialchars($faculty['phone']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($faculty['pdf_path'])): ?>
                            <a href="uploads/faculty_pdf/<?php echo $faculty['pdf_path']; ?>" target="_blank"
                                class="btn btn-sm btn-primary mt-2">View Details</a>
                            <?php else: ?>
                            <span class="text-muted mt-2 d-block">No PDF available</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php
                        }
                    }
                }
                
                if (!$hod_found): ?>
                <div class="col-12">
                    <div class="no-faculty">
                        <p>No Head of Department assigned yet.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Professors Section - Multiple members in grid -->
            <div class="row mb-5">
                <div class="col-lg-12">
                    <h3 class="mb-4">Professors</h3>
                </div>
                <?php
                $professors_found = false;
                if (!empty($faculty_data)) {
                    foreach ($faculty_data as $faculty) {
                        // Skip HODs and look for professors
                        if (stripos($faculty['designation'], 'head') === false && 
                            stripos($faculty['designation'], 'hod') === false &&
                            (stripos($faculty['designation'], 'professor') !== false && 
                             stripos($faculty['designation'], 'assistant') === false &&
                             stripos($faculty['designation'], 'associate') === false)) {
                            $professors_found = true;
                            ?>
                <div class="col-lg-4 col-md-6">
                    <div class="faculty-card">
                        <img src="uploads/faculty/<?php echo $faculty['image_path'] ? $faculty['image_path'] : 'default.jpg'; ?>"
                            alt="<?php echo htmlspecialchars($faculty['name']); ?>" class="faculty-img" />
                        <div class="faculty-info">
                            <h4 class="faculty-name"><?php echo htmlspecialchars($faculty['name']); ?></h4>
                            <p class="faculty-designation"><?php echo htmlspecialchars($faculty['designation']); ?></p>
                            <p class="faculty-qualification"><?php echo htmlspecialchars($faculty['qualification']); ?>
                            </p>
                            <p class="faculty-contact">Email: <?php echo htmlspecialchars($faculty['email']); ?></p>
                            <?php if (!empty($faculty['phone'])): ?>
                            <p class="faculty-contact">Phone: <?php echo htmlspecialchars($faculty['phone']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($faculty['pdf_path'])): ?>
                            <a href="uploads/faculty_pdf/<?php echo $faculty['pdf_path']; ?>" target="_blank"
                                class="btn btn-sm btn-primary mt-2">View Details</a>
                            <?php else: ?>
                            <span class="text-muted mt-2 d-block">No PDF available</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php
                        }
                    }
                }
                
                if (!$professors_found): ?>
                <div class="col-12">
                    <div class="no-faculty">
                        <p>No Professors found for <?php echo $actual_department ?: $department; ?>.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Assistant Professors Section - Multiple members in grid -->
            <div class="row mb-5">
                <div class="col-lg-12">
                    <h3 class="mb-4">Assistant Professors</h3>
                </div>
                <?php
                $assistant_professors_found = false;
                if (!empty($faculty_data)) {
                    foreach ($faculty_data as $faculty) {
                        // Look for assistant professors specifically
                        if (stripos($faculty['designation'], 'assistant professor') !== false) {
                            $assistant_professors_found = true;
                            ?>
                <div class="col-lg-4 col-md-6">
                    <div class="faculty-card">
                        <img src="uploads/faculty/<?php echo $faculty['image_path'] ? $faculty['image_path'] : 'default.jpg'; ?>"
                            alt="<?php echo htmlspecialchars($faculty['name']); ?>" class="faculty-img" />
                        <div class="faculty-info">
                            <h4 class="faculty-name"><?php echo htmlspecialchars($faculty['name']); ?></h4>
                            <p class="faculty-designation"><?php echo htmlspecialchars($faculty['designation']); ?></p>
                            <p class="faculty-qualification"><?php echo htmlspecialchars($faculty['qualification']); ?>
                            </p>
                            <p class="faculty-contact">Email: <?php echo htmlspecialchars($faculty['email']); ?></p>
                            <?php if (!empty($faculty['phone'])): ?>
                            <p class="faculty-contact">Phone: <?php echo htmlspecialchars($faculty['phone']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($faculty['pdf_path'])): ?>
                            <a href="uploads/faculty_pdf/<?php echo $faculty['pdf_path']; ?>" target="_blank"
                                class="btn btn-sm btn-primary mt-2">View Details</a>
                            <?php else: ?>
                            <span class="text-muted mt-2 d-block">No PDF available</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php
                        }
                    }
                }
                
                if (!$assistant_professors_found): ?>
                <div class="col-12">
                    <div class="no-faculty">
                        <p>No Assistant Professors found for <?php echo $actual_department ?: $department; ?>.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Teaching Fellows Section - Multiple members in grid -->
            <div class="row mb-5">
                <div class="col-lg-12">
                    <h3 class="mb-4">Teaching Fellows</h3>
                </div>
                <?php
                $teaching_fellows_found = false;
                if (!empty($faculty_data)) {
                    foreach ($faculty_data as $faculty) {
                        // Look for teaching fellows specifically
                        if (stripos($faculty['designation'], 'teaching fellow') !== false || 
                            stripos($faculty['designation'], 'fellow') !== false) {
                            $teaching_fellows_found = true;
                            ?>
                <div class="col-lg-4 col-md-6">
                    <div class="faculty-card">
                        <img src="uploads/faculty/<?php echo $faculty['image_path'] ? $faculty['image_path'] : 'default.jpg'; ?>"
                            alt="<?php echo htmlspecialchars($faculty['name']); ?>" class="faculty-img" />
                        <div class="faculty-info">
                            <h4 class="faculty-name"><?php echo htmlspecialchars($faculty['name']); ?></h4>
                            <p class="faculty-designation"><?php echo htmlspecialchars($faculty['designation']); ?></p>
                            <p class="faculty-qualification"><?php echo htmlspecialchars($faculty['qualification']); ?>
                            </p>
                            <p class="faculty-contact">Email: <?php echo htmlspecialchars($faculty['email']); ?></p>
                            <?php if (!empty($faculty['phone'])): ?>
                            <p class="faculty-contact">Phone: <?php echo htmlspecialchars($faculty['phone']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($faculty['pdf_path'])): ?>
                            <a href="uploads/faculty_pdf/<?php echo $faculty['pdf_path']; ?>" target="_blank"
                                class="btn btn-sm btn-primary mt-2">View Details</a>
                            <?php else: ?>
                            <span class="text-muted mt-2 d-block">No PDF available</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php
                        }
                    }
                }
                
                if (!$teaching_fellows_found): ?>
                <div class="col-12">
                    <div class="no-faculty">
                        <p>No Teaching Fellows found for <?php echo $actual_department ?: $department; ?>.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>




            <?php $conn->close(); ?>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>