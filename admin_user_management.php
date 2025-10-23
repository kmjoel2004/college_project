<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Handle user creation
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_type = $_POST['user_type'];
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $name = $conn->real_escape_string($_POST['name']);
    $department_id = intval($_POST['department_id']);
    
    if ($user_type == 'student') {
        $roll_number = $conn->real_escape_string($_POST['roll_number']);
        $semester = intval($_POST['semester']);
        $email = $conn->real_escape_string($_POST['email']);
        $phone = $conn->real_escape_string($_POST['phone']);
        
        $sql = "INSERT INTO student_users (username, password, student_name, roll_number, department_id, semester, email, phone) 
                VALUES ('$username', '$password', '$name', '$roll_number', $department_id, $semester, '$email', '$phone')";
    } else {
        $email = $conn->real_escape_string($_POST['email']);
        $phone = $conn->real_escape_string($_POST['phone']);
        
        $sql = "INSERT INTO faculty_users (username, password, faculty_name, department_id, email, phone) 
                VALUES ('$username', '$password', '$name', $department_id, '$email', '$phone')";
    }
    
    if ($conn->query($sql)) {
        $_SESSION['success_message'] = ucfirst($user_type) . " user created successfully!";
    } else {
        $_SESSION['error_message'] = "Error creating user: " . $conn->error;
    }
    
    header("Location: admin_user_management.php");
    exit();
}

$departments = $conn->query("SELECT * FROM departments WHERE is_active = 1");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Student Portal User Management</h2>

        <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Create New User</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="user_type" class="form-label">User Type *</label>
                                <select class="form-control" id="user_type" name="user_type" required>
                                    <option value="">Select Type</option>
                                    <option value="student">Student</option>
                                    <option value="faculty">Faculty</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="username" class="form-label">Username *</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password *</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <span id="name_label">Full Name</span> *
                                </label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="department_id" class="form-label">Department *</label>
                                <select class="form-control" id="department_id" name="department_id" required>
                                    <option value="">Select Department</option>
                                    <?php while ($dept = $departments->fetch_assoc()): ?>
                                    <option value="<?php echo $dept['id']; ?>"><?php echo $dept['dept_name']; ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3" id="roll_number_field" style="display: none;">
                                <label for="roll_number" class="form-label">Roll Number *</label>
                                <input type="text" class="form-control" id="roll_number" name="roll_number">
                            </div>
                            <div class="mb-3" id="semester_field" style="display: none;">
                                <label for="semester" class="form-label">Semester *</label>
                                <select class="form-control" id="semester" name="semester">
                                    <option value="">Select Semester</option>
                                    <?php for ($i = 1; $i <= 8; $i++): ?>
                                    <option value="<?php echo $i; ?>">Semester <?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email">
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Create User</button>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('user_type').addEventListener('change', function() {
        const userType = this.value;
        const rollNumberField = document.getElementById('roll_number_field');
        const semesterField = document.getElementById('semester_field');
        const nameLabel = document.getElementById('name_label');

        if (userType === 'student') {
            rollNumberField.style.display = 'block';
            semesterField.style.display = 'block';
            nameLabel.textContent = 'Student Name *';
            document.getElementById('roll_number').required = true;
            document.getElementById('semester').required = true;
        } else {
            rollNumberField.style.display = 'none';
            semesterField.style.display = 'none';
            nameLabel.textContent = 'Faculty Name *';
            document.getElementById('roll_number').required = false;
            document.getElementById('semester').required = false;
        }
    });
    </script>
</body>

</html>