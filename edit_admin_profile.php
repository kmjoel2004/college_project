<?php
// edit_admin_profile.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

include 'config.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM administrative_profiles WHERE id = $id");
$profile = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Administrative Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Edit Administrative Profile</h2>
        <form method="POST" action="update_admin_profile.php" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $profile['id']; ?>">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="position" class="form-label">Position</label>
                        <input type="text" class="form-control"
                            value="<?php echo ucwords(str_replace('_', ' ', $profile['position'])); ?>" readonly>
                        <input type="hidden" name="position" value="<?php echo $profile['position']; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Name *</label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="<?php echo htmlspecialchars($profile['name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="designation" class="form-label">Designation *</label>
                        <input type="text" class="form-control" id="designation" name="designation"
                            value="<?php echo htmlspecialchars($profile['designation']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="qualification" class="form-label">Qualification</label>
                        <input type="text" class="form-control" id="qualification" name="qualification"
                            value="<?php echo htmlspecialchars($profile['qualification']); ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="contact_number" class="form-label">Contact Number</label>
                        <input type="text" class="form-control" id="contact_number" name="contact_number"
                            value="<?php echo htmlspecialchars($profile['contact_number']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="intercom" class="form-label">Intercom</label>
                        <input type="text" class="form-control" id="intercom" name="intercom"
                            value="<?php echo htmlspecialchars($profile['intercom']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?php echo htmlspecialchars($profile['email']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Profile Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <?php if (!empty($profile['image_path'])): ?>
                        <small class="text-muted">Current: <?php echo $profile['image_path']; ?></small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" name="message"
                    rows="6"><?php echo htmlspecialchars($profile['message']); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update Profile</button>
            <a href="admin_dashboard.php#admin-profiles" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>

</html>