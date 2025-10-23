<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Downloads - Anna University Chennai</title>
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
                        <a class="nav-link active" href="downloads.php">Downloads</a>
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
            <h2 class="text-center mb-5 section-title">Downloads</h2>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">List of Downloads</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>File Type</th>
                                    <th>File Size</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $downloads_result = $conn->query("SELECT * FROM downloads WHERE is_active = 1 ORDER BY display_order, title");
                                
                                if ($downloads_result->num_rows > 0) {
                                    while ($row = $downloads_result->fetch_assoc()) {
                                        $file_icon = getFileIcon($row['file_type']);
                                        
                                        echo "<tr>
                                                <td>
                                                    <div class='d-flex align-items-center'>
                                                        <i class='{$file_icon} me-2 text-primary'></i>
                                                        <strong>{$row['title']}</strong>
                                                    </div>
                                                </td>
                                                <td>{$row['description']}</td>
                                                <td><span class='badge bg-secondary'>" . strtoupper($row['file_type']) . "</span></td>
                                                <td><small class='text-muted'>{$row['file_size']}</small></td>
                                                <td>
                                                    <a href='download_file.php?id={$row['id']}' class='btn btn-sm btn-primary'>
                                                        <i class='fas fa-download me-1'></i>Download
                                                    </a>
                                                </td>
                                            </tr>";
                                    }
                                } else {
                                    echo "<tr>
                                            <td colspan='5' class='text-center py-4'>
                                                <i class='fas fa-file-download fa-3x text-muted mb-3'></i>
                                                <p class='text-muted'>No downloads available at the moment.</p>
                                            </td>
                                        </tr>";
                                }
                                
                                function getFileIcon($file_type) {
                                    switch(strtolower($file_type)) {
                                        case 'pdf': return 'fas fa-file-pdf';
                                        case 'doc':
                                        case 'docx': return 'fas fa-file-word';
                                        case 'xls':
                                        case 'xlsx': return 'fas fa-file-excel';
                                        case 'zip':
                                        case 'rar': return 'fas fa-file-archive';
                                        default: return 'fas fa-file';
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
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
                        <li><a href="about.html">About Us</a></li>
                        <li><a href="downloads.php">Downloads</a></li>
                        <li><a href="#">Admissions</a></li>
                        <li><a href="#">Research</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Resources</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Library</a></li>
                        <li><a href="downloads.php">Downloads</a></li>
                        <li><a href="#">Faculty Directory</a></li>
                        <li><a href="#">Campus Map</a></li>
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