<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News & Events - UCEP</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="images" href="./favicon.ico">
    <style>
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

    .news-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
        height: 100%;
    }

    .news-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .clickable-card {
        text-decoration: none;
        color: inherit;
    }

    .clickable-card:hover {
        color: inherit;
        text-decoration: none;
    }

    .external-link-icon {
        font-size: 0.8rem;
        margin-left: 5px;
        opacity: 0.7;
    }
    </style>
</head>

<body>
    <!-- University Header with Logo -->
    <div class="university-header sticky-top">
        <div class="container">
            <div class="logo-container text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <img src="uceplogo.png" alt="Anna University Chennai Logo" class="logo">
                    <div>
                        <h1 class="university-name">ANNA UNIVERSITY CHENNAI</h1>
                        <h2 class="college-name">UNIVERSITY COLLEGE OF ENGINEERING, PANRUTI</h2>
                        <p class="mb-0 text-muted">(A Constituent College of Anna University Chennai)</p>
                        <p class="mb-0 text-muted"> An AICTE Approved Institution</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            </ul>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">

            </div>
        </div>
    </nav>

    <!-- News & Events Section -->
    <div class="container mt-5">
        <h2 class="text-center mb-4">Latest News & Events</h2>
        <div class="row g-4">
            <?php
            $result = $conn->query("SELECT * FROM news_events ORDER BY date DESC");
            while ($row = $result->fetch_assoc()) {
                $badge_class = '';
                $badge_text = '';
                
                if ($row['type'] == 'news') {
                    $badge_class = 'bg-primary';
                    $badge_text = 'News';
                } else {
                    $badge_class = 'bg-success';
                    $badge_text = 'Event';
                }
                
                // Check if redirect URL exists
                $has_redirect = !empty($row['redirect_url']);
                $target_attr = $row['target_blank'] ? 'target="_blank"' : '';
                
                if ($has_redirect) {
                    echo "<div class='col-md-6'>
                        <a href='" . htmlspecialchars($row['redirect_url']) . "' class='clickable-card' $target_attr>
                            <div class='card news-card p-3'>
                                <h5 class='card-title'>{$row['title']} <i class='fas fa-external-link-alt external-link-icon'></i></h5>
                                <p class='card-text'>{$row['description']}</p>
                                <span class='badge {$badge_class}'>{$badge_text}</span>
                                <small class='text-muted d-block mt-2'>" . date('F j, Y', strtotime($row['date'])) . "</small>
                            </div>
                        </a>
                    </div>";
                } else {
                    echo "<div class='col-md-6'>
                        <div class='card news-card p-3'>
                            <h5 class='card-title'>{$row['title']}</h5>
                            <p class='card-text'>{$row['description']}</p>
                            <span class='badge {$badge_class}'>{$badge_text}</span>
                            <small class='text-muted d-block mt-2'>" . date('F j, Y', strtotime($row['date'])) . "</small>
                        </div>
                    </div>";
                }
            }
            ?>
        </div>
    </div>

    <!-- Font Awesome for external link icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>