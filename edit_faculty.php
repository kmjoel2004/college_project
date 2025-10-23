<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM faculty_users WHERE id = $id");
$faculty = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $faculty_name = $conn->real_escape_string($_POST['faculty_name']);
    $department_id = intval($_POST['department_id']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Check if username already exists (excluding current user)
    $check_username = $conn->query("SELECT id FROM faculty_users WHERE username = '$username' AND id != $id");
    if ($check_username->num_rows > 0) {
        $_SESSION['error_message'] = "Username already exists!";
        header("Location: edit_faculty.php?id=$id");
        exit();
    }
    
    $sql = "UPDATE faculty_users SET 
            username = '$username',
            faculty_name = '$faculty_name',
            department_id = $department_id,
            email = '$email',
            phone = '$phone',
            is_active = '$is_active'
            WHERE id = $id";
    
    if ($conn->query($sql)) {
        $_SESSION['success_message'] = "Faculty updated successfully!";
        header("Location: manage_faculty.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Error updating faculty: " . $conn->error;
        header("Location: edit_faculty.php?id=$id");
        exit();
    }
}

$departments = $conn->query("SELECT * FROM departments WHERE is_active = 1");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Faculty - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Edit Faculty</h2>

        <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username *</label>
                        <input type="text" class="form-control" id="username" name="username"
                            value="<?php echo htmlspecialchars($faculty['username']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="faculty_name" class="form-label">Faculty Name *</label>
                        <input type="text" class="form-control" id="faculty_name" name="faculty_name"
                            value="<?php echo htmlspecialchars($faculty['faculty_name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="department_id" class="form-label">Department *</label>
                        <select class="form-control" id="department_id" name="department_id" required>
                            <option value="">Select Department</option>
                            <?php while ($dept = $departments->fetch_assoc()): ?>
                            <option value="<?php echo $dept['id']; ?>"
                                <?php echo $faculty['department_id'] == $dept['id'] ? 'selected' : ''; ?>>
                                <?php echo $dept['dept_name']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?php echo htmlspecialchars($faculty['email']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone"
                            value="<?php echo htmlspecialchars($faculty['phone']); ?>">
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                            <?php echo $faculty['is_active'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Active Account</label>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Faculty</button>
            <a href="manage_faculty.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>

</html>