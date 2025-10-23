<?php
include 'config.php';

// Get about page content
$about_content = $conn->query("SELECT * FROM about_page WHERE is_active = 1 ORDER BY display_order");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - University College of Engineering, Panruti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    .navbar-brand {
        font-weight: bold;
    }

    .hero-section {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.8) 0%, rgba(118, 75, 162, 0.8) 100%),
            url('colimage.jpg');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 100px 0;
        text-align: center;
        margin-bottom: 0;
    }

    .slideshow-section {
        background: #f8f9fa;
        padding: 80px 0;
    }

    .about-content {
        padding: 80px 0;
        background: white;
    }

    .footer {
        background-color: #343a40;
        color: white;
        padding: 40px 0;
        margin-top: 0;
    }

    .section-title {
        position: relative;
        margin-bottom: 3rem;
        text-align: center;
    }

    .section-title:after {
        content: '';
        display: block;
        width: 80px;
        height: 4px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        margin: 15px auto;
        border-radius: 2px;
    }

    /* Slideshow Styles */
    .slideshow-container {
        max-width: 1200px;
        position: relative;
        margin: auto;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
    }

    .mySlides {
        display: none;
    }

    .mySlides img {
        width: 100%;
        height: 500px;
        object-fit: cover;
    }

    .slide-caption {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
        color: white;
        padding: 30px;
        text-align: center;
    }

    .prev,
    .next {
        cursor: pointer;
        position: absolute;
        top: 50%;
        width: auto;
        padding: 16px;
        margin-top: -22px;
        color: white;
        font-weight: bold;
        font-size: 24px;
        transition: 0.6s ease;
        border-radius: 0 3px 3px 0;
        user-select: none;
        background: rgba(0, 0, 0, 0.3);
    }

    .next {
        right: 0;
        border-radius: 3px 0 0 3px;
    }

    .prev:hover,
    .next:hover {
        background: rgba(0, 0, 0, 0.8);
    }

    .dot-container {
        text-align: center;
        padding: 20px;
        background: #f8f9fa;
    }

    .dot {
        cursor: pointer;
        height: 15px;
        width: 15px;
        margin: 0 8px;
        background-color: #bbb;
        border-radius: 50%;
        display: inline-block;
        transition: background-color 0.6s ease;
    }

    .active,
    .dot:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .fade {
        animation-name: fade;
        animation-duration: 1.5s;
    }

    @keyframes fade {
        from {
            opacity: .4
        }

        to {
            opacity: 1
        }
    }

    /* Content Styles */
    .content-card {
        background: white;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
        border: none;
    }

    .stats-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 60px 0;
        text-align: center;
    }

    .stat-number {
        font-size: 3rem;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .stat-label {
        font-size: 1.2rem;
        opacity: 0.9;
    }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-university me-2"></i>UCE Panruti
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="student_portal.php">Student Portal</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4">About Our College</h1>
            <p class="lead fs-3">Excellence in Engineering Education Since 2008</p>
        </div>
    </section>

    <!-- Slideshow Section -->
    <section class="slideshow-section">
        <div class="container">
            <h2 class="section-title text-primary">Campus Gallery</h2>
            <div class="slideshow-container">
                <!-- Slide 1 -->
                <div class="mySlides fade">
                    <img src="1.jpg" alt="Campus Building">
                    <div class="slide-caption">
                        <h3>Modern Infrastructure</h3>
                        <p>State-of-the-art campus with advanced facilities</p>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="mySlides fade">
                    <img src="2.jpg" alt="Library">
                    <div class="slide-caption">
                        <h3>Central Library</h3>
                        <p>Well-stocked library with digital resources</p>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="mySlides fade">
                    <img src="7.jpg" alt="Students">
                    <div class="slide-caption">
                        <h3>Student Life</h3>
                        <p>Vibrant campus life with various activities</p>
                    </div>
                </div>

                <!-- Slide 4 -->
                <div class="mySlides fade">
                    <img src="8.jpg" alt="Laboratory">
                    <div class="slide-caption">
                        <h3>Advanced Laboratories</h3>
                        <p>Well-equipped labs for practical learning</p>
                    </div>
                </div>

                <!-- Navigation arrows -->
                <a class="prev" onclick="plusSlides(-1)">❮</a>
                <a class="next" onclick="plusSlides(1)">❯</a>
            </div>

            <!-- Dots/bullets/indicators -->
            <div class="dot-container">
                <span class="dot" onclick="currentSlide(1)"></span>
                <span class="dot" onclick="currentSlide(2)"></span>
                <span class="dot" onclick="currentSlide(3)"></span>
                <span class="dot" onclick="currentSlide(4)"></span>
            </div>
        </div>
    </section>

    <!-- Stats Section -->


    <!-- About Content Section -->
    <section class="about-content">
        <div class="container">
            <?php while ($section = $about_content->fetch_assoc()): ?>
            <div class="content-card">
                <h2 class="section-title text-primary"><?php echo $section['section_title']; ?></h2>
                <?php if ($section['image_path']): ?>
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <img src="uploads/about/<?php echo $section['image_path']; ?>"
                            alt="<?php echo $section['section_title']; ?>" class="img-fluid rounded mb-4">
                    </div>
                    <div class="col-md-6">
                        <div class="content-text">
                            <?php echo nl2br($section['content']); ?>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="content-text text-center">
                    <?php echo nl2br($section['content']); ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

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
                        <a href="about.php" class="text-white">About</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    // Slideshow functionality
    let slideIndex = 1;
    showSlides(slideIndex);

    function plusSlides(n) {
        showSlides(slideIndex += n);
    }

    function currentSlide(n) {
        showSlides(slideIndex = n);
    }

    function showSlides(n) {
        let i;
        let slides = document.getElementsByClassName("mySlides");
        let dots = document.getElementsByClassName("dot");
        if (n > slides.length) {
            slideIndex = 1
        }
        if (n < 1) {
            slideIndex = slides.length
        }
        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }
        for (i = 0; i < dots.length; i++) {
            dots[i].className = dots[i].className.replace(" active", "");
        }
        slides[slideIndex - 1].style.display = "block";
        dots[slideIndex - 1].className += " active";
    }

    // Auto slide change every 5 seconds
    setInterval(() => {
        plusSlides(1);
    }, 5000);
    </script>
</body>

</html>