<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - UCEP</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Lightbox CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">
    <link rel="icon" type="images" href="./favicon.ico">
    <style>
    /* Hover Zoom Effect */
    .gallery-img {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }

    .gallery-img:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }
    </style>
</head>

<body>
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

    <!-- Gallery Section -->
    <div class="container mt-5">
        <h2 class="text-center mb-4">Campus Gallery</h2>
        <div class="row g-4">
            <?php
      $result = $conn->query("SELECT * FROM gallery ORDER BY uploaded_at DESC");
      $counter = 1;
      while ($row = $result->fetch_assoc()) {
          echo "<div class='col-md-4'>
            <a href='uploads/gallery/{$row['image_path']}' data-lightbox='gallery' data-title='{$row['caption']}'>
              <img src='uploads/gallery/{$row['image_path']}' class='img-fluid rounded shadow gallery-img' alt='{$row['caption']}'>
            </a>
          </div>";
          $counter++;
      }
      
      // If no images in database, show placeholder images
      if ($result->num_rows == 0) {
          for ($i = 1; $i <= 6; $i++) {
              echo "<div class='col-md-4'>
                <a href='https://picsum.photos/1200/800?random={$i}' data-lightbox='gallery' data-title='Campus View {$i}'>
                  <img src='https://picsum.photos/400/300?random={$i}' class='img-fluid rounded shadow gallery-img' alt='Gallery Image {$i}'>
                </a>
              </div>";
          }
      }
      ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Lightbox JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
</body>

</html>