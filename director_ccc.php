<?php
// Add at the top of vice_chancellor.php
include 'config.php';
$position = 'director_ccc';
$result = $conn->query("SELECT * FROM administrative_profiles WHERE position = '$position'");
if ($result->num_rows > 0) {
    $profile = $result->fetch_assoc();
} else {
    // Default values
    $profile = [
        'name' => 'Prof. Dr. R. Velraj',
        'designation' => 'Vice Chancellor',
        'contact_number' => '22351111',
        'intercom' => '1001',
        'email' => 'vc@annauniv.edu',
        'image_path' => 'vc.jpg'
    ];
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Director (CCC) - UCEP</title>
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

    /* Center alignment styles */
    .center-person {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 60vh;
    }

    .person-card-container {
        max-width: 500px;
        width: 100%;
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

        .person-card-container {
            max-width: 90%;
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

        .center-person {
            min-height: 50vh;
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

    <!-- Director (CCC) Header -->
    <section class="department-header">
        <div class="container">
            <h1 class="department-title">Director (CCC)</h1>
            <p class="department-subtitle">Centre for Counselling and Career Planning</p>
        </div>
    </section>



    <!-- Profile Section -->
    <section class="faculty-section">
        <div class="container">
            <div class="row center-person">
                <div class="person-card-container">
                    <div class="faculty-card">
                        <img src="uploads/faculty/<?php echo !empty($profile['image_path']) ? $profile['image_path'] : 'default.jpg'; ?>"
                            alt="<?php echo htmlspecialchars($profile['name']); ?>" class="hod-img"
                            onerror="this.src='uploads/faculty/default.jpg'" />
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
                                <div class="contact-item">
                                    <i class="fas fa-exchange-alt"></i>
                                    <strong>Intercom:</strong><br>
                                    <?php echo htmlspecialchars($profile['intercom']); ?>
                                </div>
                                <div class="contact-item">
                                    <i class="fas fa-envelope"></i>
                                    <strong>Email:</strong><br>
                                    <?php echo htmlspecialchars($profile['email']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>