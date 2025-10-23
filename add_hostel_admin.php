<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$hostel_type = $_GET['type']; // 'boys' or 'girls'
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add <?php echo ucfirst($hostel_type); ?> Hostel Administration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Add <?php echo ucfirst($hostel_type); ?> Hostel Administration</h2>

        <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="save_hostel_admin.php">
            <input type="hidden" name="hostel_type" value="<?php echo $hostel_type; ?>">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="warden_name" class="form-label">Warden Name *</label>
                        <input type="text" class="form-control" id="warden_name" name="warden_name" required
                            placeholder="e.g., Dr. John Smith">
                    </div>
                    <div class="mb-3">
                        <label for="warden_qualification" class="form-label">Warden Qualification</label>
                        <input type="text" class="form-control" id="warden_qualification" name="warden_qualification"
                            placeholder="e.g., Ph.D. in Computer Science">
                    </div>
                    <div class="mb-3">
                        <label for="capacity" class="form-label">Capacity *</label>
                        <input type="number" class="form-control" id="capacity" name="capacity" required
                            placeholder="e.g., 300">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="contact_number" class="form-label">Contact Number *</label>
                        <input type="text" class="form-control" id="contact_number" name="contact_number" required
                            placeholder="e.g., +91 44 2235 7895">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            placeholder="e.g., warden@ucepanruti.edu">
                    </div>
                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location"
                            placeholder="e.g., Hostel Complex, Near Main Gate">
                    </div>
                    <div class="mb-3">
                        <label for="academic_year" class="form-label">Academic Year *</label>
                        <input type="text" class="form-control" id="academic_year" name="academic_year" required
                            placeholder="e.g., 2024-2025">
                    </div>
                </div>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" checked>
                <label class="form-check-label" for="is_active">Set as Active Administration</label>
            </div>
            <button type="submit" class="btn btn-primary">Save Hostel Administration</button>
            <a href="admin_dashboard.php#hostel" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>

</html>