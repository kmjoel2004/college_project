<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM student_users WHERE id = $id");
$student = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $student_name = $conn->real_escape_string($_POST['student_name']);
    $roll_number = $conn->real_escape_string($_POST['roll_number']);
    $department_id = intval($_POST['department_id']);
    $semester = intval($_POST['semester']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Check if username already exists (excluding current user)
    $check_username = $conn->query("SELECT id FROM student_users WHERE username = '$username' AND id != $id");
    if ($check_username->num_rows > 0) {
        $_SESSION['error_message'] = "Username already exists!";
        header("Location: edit_student.php?id=$id");
        exit();
    }
    
    $sql = "UPDATE student_users SET 
            username = '$username',
            student_name = '$student_name',
            roll_number = '$roll_number',
            department_id = $department_id,
            semester = $semester,
            email = '$email',
            phone = '$phone',
            is_active = '$is_active'
            WHERE id = $id";
    
    if ($conn->query($sql)) {
        $_SESSION['success_message'] = "Student updated successfully!";
        header("Location: manage_students.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Error updating student: " . $conn->error;
        header("Location: edit_student.php?id=$id");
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
    <title>Edit Student - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Edit Student</h2>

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
                            value="<?php echo htmlspecialchars($student['username']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="student_name" class="form-label">Student Name *</label>
                        <input type="text" class="form-control" id="student_name" name="student_name"
                            value="<?php echo htmlspecialchars($student['student_name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="roll_number" class="form-label">Roll Number *</label>
                        <input type="text" class="form-control" id="roll_number" name="roll_number"
                            value="<?php echo htmlspecialchars($student['roll_number']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="department_id" class="form-label">Department *</label>
                        <select class="form-control" id="department_id" name="department_id" required>
                            <option value="">Select Department</option>
                            <?php while ($dept = $departments->fetch_assoc()): ?>
                            <option value="<?php echo $dept['id']; ?>"
                                <?php echo $student['department_id'] == $dept['id'] ? 'selected' : ''; ?>>
                                <?php echo $dept['dept_name']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="semester" class="form-label">Semester *</label>
                        <select class="form-control" id="semester" name="semester" required>
                            <option value="">Select Semester</option>
                            <?php for ($i = 1; $i <= 8; $i++): ?>
                            <option value="<?php echo $i; ?>"
                                <?php echo $student['semester'] == $i ? 'selected' : ''; ?>>
                                Semester <?php echo $i; ?>
                            </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?php echo htmlspecialchars($student['email']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone"
                            value="<?php echo htmlspecialchars($student['phone']); ?>">
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                            <?php echo $student['is_active'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Active Account</label>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Student</button>
            <a href="manage_students.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>

</html>