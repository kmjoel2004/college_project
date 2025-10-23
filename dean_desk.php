<?php
include 'config.php';
$position = 'dean';
$result = $conn->query("SELECT * FROM administrative_profiles WHERE position = '$position'");

if ($result->num_rows > 0) {
    $profile = $result->fetch_assoc();
} else {
    // If no profile exists, show empty page or redirect
    echo "<div class='container text-center mt-5'><h3>No Dean profile found.</h3></div>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dean's Desk - UCEP</title>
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

    .contact-info {
        background: var(--light-color);
        padding: 25px;
        border-radius: 10px;
        margin-bottom: 20px;
        border-left: 4px solid var(--accent-color);
    }

    .contact-item {
        margin-bottom: 15px;
        padding-left: 30px;
        position: relative;
    }

    .contact-item i {
        position: absolute;
        left: 0;
        top: 2px;
        color: var(--primary-color);
    }

    .center-person {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: auto;
    }

    .person-card-container {
        max-width: 500px;
        width: 100%;
    }

    .message-section {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        padding: 40px;
        margin-top: 30px;
    }

    .message-title {
        color: var(--primary-color);
        border-bottom: 3px solid var(--accent-color);
        padding-bottom: 15px;
        margin-bottom: 30px;
        font-size: 2rem;
        font-weight: 600;
        text-align: center;
    }

    .message-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #444;
    }

    .message-content p {
        margin-bottom: 25px;
        text-align: justify;
    }

    .message-content strong {
        color: var(--primary-color);
    }

    .signature {
        text-align: right;
        margin-top: 40px;
        padding-top: 20px;
        border-top: 2px solid var(--light-color);
    }

    .signature-name {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 5px;
    }

    .signature-designation {
        color: var(--accent-color);
        font-size: 1.1rem;
    }

    /* Resume Section Styles */
    .resume-section {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        padding: 40px;
        margin-top: 30px;
        display: none;
    }

    .resume-title {
        color: var(--primary-color);
        border-bottom: 3px solid var(--accent-color);
        padding-bottom: 15px;
        margin-bottom: 30px;
        font-size: 2rem;
        font-weight: 600;
        text-align: center;
    }

    .pdf-container {
        width: 100%;
        height: 800px;
        border: 1px solid #ddd;
        border-radius: 5px;
        overflow: hidden;
    }

    .pdf-container iframe {
        width: 100%;
        height: 100%;
        border: none;
    }

    .no-resume {
        text-align: center;
        padding: 40px;
        background: #f8f9fa;
        border-radius: 10px;
    }

    .no-resume i {
        font-size: 3rem;
        color: #6c757d;
        margin-bottom: 20px;
    }

    .btn-view-details {
        background-color: var(--primary-color);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        transition: background-color 0.3s ease;
    }

    .btn-view-details:hover {
        background-color: var(--accent-color);
        color: white;
    }

    @media (max-width: 991px) {
        .person-card-container {
            max-width: 90%;
        }

        .hod-img {
            width: 50%;
            height: 200px;
        }

        .message-section {
            padding: 30px;
        }

        .resume-section {
            padding: 30px;
        }

        .pdf-container {
            height: 600px;
        }
    }

    @media (max-width: 768px) {
        .department-title {
            font-size: 2rem;
        }

        .message-title {
            font-size: 1.6rem;
        }

        .message-content {
            font-size: 1rem;
        }

        .resume-title {
            font-size: 1.6rem;
        }

        .pdf-container {
            height: 500px;
        }
    }

    @media (max-width: 576px) {
        .hod-img {
            width: 70%;
            height: 160px;
        }

        .message-section {
            padding: 20px;
        }

        .resume-section {
            padding: 20px;
        }

        .signature {
            text-align: center;
        }

        .pdf-container {
            height: 400px;
        }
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

    <!-- Dean's Desk Header -->
    <section class="department-header">
        <div class="container">
            <h1 class="department-title">Dean Message</h1>
        </div>
    </section>

    <!-- Dean Profile and Message Section -->
    <section class="faculty-section">
        <div class="container">
            <div class="row">
                <!-- Dean Profile Card -->
                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="faculty-card">
                        <img src="uploads/faculty/<?php echo !empty($profile['image_path']) ? $profile['image_path'] : 'default.jpg'; ?>"
                            alt="Dean" class="hod-img" onerror="this.src='uploads/faculty/default.jpg'" />
                        <div class="faculty-info">
                            <h4 class="faculty-name"><?php echo htmlspecialchars($profile['name']); ?></h4>
                            <p class="faculty-designation"><?php echo htmlspecialchars($profile['designation']); ?></p>
                            <p class="faculty-qualification"><?php echo htmlspecialchars($profile['qualification']); ?>
                            </p>

                            <!-- Contact Information -->
                            <div class="contact-info mt-3">
                                <div class="contact-item">
                                    <i class="fas fa-phone"></i>
                                    <strong>Contact Number:</strong><br>
                                    <?php echo htmlspecialchars($profile['contact_number']); ?>
                                </div>
                                <!-- <div class="contact-item">
                                    <i class="fas fa-exchange-alt"></i>
                                    <strong>Intercom:</strong><br>
                                    <?php echo htmlspecialchars($profile['intercom']); ?>
                                </div>-->
                                <div class="contact-item">
                                    <i class="fas fa-envelope"></i>
                                    <strong>Email:</strong><br>
                                    <?php echo htmlspecialchars($profile['email']); ?>
                                </div>
                            </div>

                            <!-- View Details Button -->
                            <?php if (!empty($profile['resume_pdf_path'])): ?>
                            <button class="btn btn-view-details mt-3" id="viewDetailsBtn">
                                <i class="fas fa-file-pdf me-2"></i>View Details
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Dean's Message -->
                <div class="col-lg-8 col-md-12">
                    <div class="message-section" id="messageSection">
                        <h2 class="message-title">Message from the Dean</h2>
                        <div class="message-content">
                            <?php echo nl2br(htmlspecialchars($profile['message'])); ?>
                        </div>

                        <div class="signature">
                            <div class="signature-name">
                                <?php echo htmlspecialchars($profile['name']); ?></div>
                            <div class="signature-designation">
                                <?php echo htmlspecialchars($profile['designation']); ?>
                            </div>
                            <div class="signature-designation">University College of Engineering,
                                Panruti</div>
                        </div>
                    </div>

                    <!-- Resume PDF Section (Hidden by default) -->
                    <?php if (!empty($profile['resume_pdf_path'])): ?>
                    <div class="resume-section" id="resumeSection">
                        <h2 class="resume-title">Dean's Resume</h2>
                        <div class="pdf-container">
                            <iframe src="uploads/resumes/<?php echo htmlspecialchars($profile['resume_pdf_path']); ?>"
                                type="application/pdf">
                                Your browser does not support PDF viewing.
                                <a href="uploads/resumes/<?php echo htmlspecialchars($profile['resume_pdf_path']); ?>"
                                    download>Download the PDF instead.</a>
                            </iframe>
                        </div>
                        <div class="text-center mt-3">
                            <a href="uploads/resumes/<?php echo htmlspecialchars($profile['resume_pdf_path']); ?>"
                                class="btn btn-primary" download>
                                <i class="fas fa-download me-2"></i>Download PDF
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const viewDetailsBtn = document.getElementById('viewDetailsBtn');
        const resumeSection = document.getElementById('resumeSection');
        const messageSection = document.getElementById('messageSection');

        if (viewDetailsBtn && resumeSection) {
            viewDetailsBtn.addEventListener('click', function() {
                if (resumeSection.style.display === 'none' || resumeSection.style.display === '') {
                    // Show resume section
                    resumeSection.style.display = 'block';
                    messageSection.style.display = 'none';
                    viewDetailsBtn.innerHTML = '<i class="fas fa-times me-2"></i>Hide Details';
                    viewDetailsBtn.classList.remove('btn-view-details');
                    viewDetailsBtn.classList.add('btn-secondary');
                } else {
                    // Hide resume section
                    resumeSection.style.display = 'none';
                    messageSection.style.display = 'block';
                    viewDetailsBtn.innerHTML = '<i class="fas fa-file-pdf me-2"></i>View Details';
                    viewDetailsBtn.classList.remove('btn-secondary');
                    viewDetailsBtn.classList.add('btn-view-details');
                }
            });
        }
    });
    </script>
</body>

</html>