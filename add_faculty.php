<?php
// add_faculty.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $department = $_POST['department'];
    $designation = $_POST['designation'];
    $qualification = $_POST['qualification'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    
    // Handle image upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $target_dir = "uploads/faculty/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $image_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = uniqid() . '.' . $image_extension;
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $image_name;
        }
    }
    
    // Handle PDF upload
    $pdf_path = '';
    if (isset($_FILES['pdf']) && $_FILES['pdf']['error'] === 0) {
        $target_dir = "uploads/faculty_pdf/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $pdf_extension = pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION);
        $pdf_name = uniqid() . '.' . $pdf_extension;
        $target_file = $target_dir . $pdf_name;
        
        if (move_uploaded_file($_FILES['pdf']['tmp_name'], $target_file)) {
            $pdf_path = $pdf_name;
        }
    }
    
    $stmt = $conn->prepare("INSERT INTO faculty (name, department, designation, qualification, email, phone, image_path, pdf_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $department, $designation, $qualification, $email, $phone, $image_path, $pdf_path);
    
    if ($stmt->execute()) {
        header('Location: admin_dashboard.php?success=faculty_added');
    } else {
        header('Location: admin_dashboard.php?error=add_failed');
    }
    
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Faculty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Add Faculty Member</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" name="name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Department</label>
                <select class="form-control" name="department" required>
                    <option value="Civil Engineering">Civil Engineering</option>
                    <option value="Computer Science & Engineering">Computer Science & Engineering</option>
                    <option value="Electrical & Electronics Engineering">Electrical & Electronics Engineering</option>
                    <option value="Electronics & Communication Engineering">Electronics & Communication Engineering
                    </option>
                    <option value="Mechanical Engineering">Mechanical Engineering</option>
                    <option value="Computer Science & Engineering (AI & ML)">Computer Science & Engineering (AI & ML)
                    </option>
                    <option value="Civil Engineering Tamil Medium">Civil Engineering (Tamil Medium)</option>
                    <option value="Mechanical Engineering Tamil Medium">Mechanical Engineering (Tamil Medium)</option>
                    <option value="Science & Humanities">Science & Humanities</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Designation</label>
                <input type="text" class="form-control" name="designation" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Qualification</label>
                <input type="text" class="form-control" name="qualification" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control" name="phone">
            </div>
            <div class="mb-3">
                <label class="form-label">Profile Image</label>
                <input type="file" class="form-control" name="image" accept="image/*">
            </div>
            <div class="mb-3">
                <label class="form-label">Profile PDF (Details)</label>
                <input type="file" class="form-control" name="pdf" accept=".pdf">
            </div>
            <button type="submit" class="btn btn-primary">Add Faculty</button>
            <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>

</html>