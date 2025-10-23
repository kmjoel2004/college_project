<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM hostel_administration WHERE id = $id");
$hostel = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $warden_name = $conn->real_escape_string($_POST['warden_name']);
    $warden_qualification = $conn->real_escape_string($_POST['warden_qualification']);
    $capacity = intval($_POST['capacity']);
    $contact_number = $conn->real_escape_string($_POST['contact_number']);
    $email = $conn->real_escape_string($_POST['email']);
    $location = $conn->real_escape_string($_POST['location']);
    $academic_year = $conn->real_escape_string($_POST['academic_year']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $sql = "UPDATE hostel_administration SET 
            warden_name = '$warden_name',
            warden_qualification = '$warden_qualification',
            capacity = $capacity,
            contact_number = '$contact_number',
            email = '$email',
            location = '$location',
            academic_year = '$academic_year',
            is_active = '$is_active'
            WHERE id = $id";
    
    // If setting as active, deactivate other records for the same hostel type and academic year
    if ($is_active) {
        $conn->query("UPDATE hostel_administration SET is_active = 0 WHERE hostel_type = '{$hostel['hostel_type']}' AND academic_year = '$academic_year' AND id != $id");
    }
    
    if ($conn->query($sql)) {
        $_SESSION['success_message'] = ucfirst($hostel['hostel_type']) . " Hostel administration updated successfully!";
    } else {
        $_SESSION['error_message'] = "Error updating hostel administration: " . $conn->error;
    }
    
    header("Location: admin_dashboard.php#hostel");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit <?php echo ucfirst($hostel['hostel_type']); ?> Hostel Administration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Edit <?php echo ucfirst($hostel['hostel_type']); ?> Hostel Administration</h2>

        <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="warden_name" class="form-label">Warden Name</label>
                        <input type="text" class="form-control" id="warden_name" name="warden_name"
                            value="<?php echo $hostel['warden_name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="warden_qualification" class="form-label">Warden Qualification</label>
                        <input type="text" class="form-control" id="warden_qualification" name="warden_qualification"
                            value="<?php echo $hostel['warden_qualification']; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="capacity" class="form-label">Capacity</label>
                        <input type="number" class="form-control" id="capacity" name="capacity"
                            value="<?php echo $hostel['capacity']; ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="contact_number" class="form-label">Contact Number</label>
                        <input type="text" class="form-control" id="contact_number" name="contact_number"
                            value="<?php echo $hostel['contact_number']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?php echo $hostel['email']; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location"
                            value="<?php echo $hostel['location']; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="academic_year" class="form-label">Academic Year</label>
                        <input type="text" class="form-control" id="academic_year" name="academic_year"
                            value="<?php echo $hostel['academic_year']; ?>" required>
                    </div>
                </div>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                    <?php echo $hostel['is_active'] ? 'checked' : ''; ?>>
                <label class="form-check-label" for="is_active">Set as Active Administration</label>
            </div>
            <button type="submit" class="btn btn-primary">Update Hostel Administration</button>
            <a href="admin_dashboard.php#hostel" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>

</html>