<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Handle bulk actions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bulk_action'])) {
    $bulk_action = $_POST['bulk_action'];
    $selected_students = $_POST['selected_students'] ?? [];
    
    if (!empty($selected_students)) {
        $ids = implode(',', array_map('intval', $selected_students));
        
        switch ($bulk_action) {
            case 'activate':
                $conn->query("UPDATE student_users SET is_active = 1 WHERE id IN ($ids)");
                $_SESSION['success_message'] = "Selected students activated successfully!";
                break;
            case 'deactivate':
                $conn->query("UPDATE student_users SET is_active = 0 WHERE id IN ($ids)");
                $_SESSION['success_message'] = "Selected students deactivated successfully!";
                break;
            case 'delete':
                $conn->query("DELETE FROM student_users WHERE id IN ($ids)");
                $_SESSION['success_message'] = "Selected students deleted successfully!";
                break;
        }
    }
    
    header("Location: manage_students.php");
    exit();
}

// Get all students with search and filter
$search = $_GET['search'] ?? '';
$department_filter = $_GET['department'] ?? '';
$status_filter = $_GET['status'] ?? '';

$query = "
    SELECT s.*, d.dept_name 
    FROM student_users s 
    LEFT JOIN departments d ON s.department_id = d.id 
    WHERE 1=1
";

if (!empty($search)) {
    $search_term = $conn->real_escape_string($search);
    $query .= " AND (s.username LIKE '%$search_term%' OR s.student_name LIKE '%$search_term%' OR s.roll_number LIKE '%$search_term%')";
}

if (!empty($department_filter)) {
    $dept_id = intval($department_filter);
    $query .= " AND s.department_id = $dept_id";
}

if (!empty($status_filter)) {
    $status = $status_filter == 'active' ? 1 : 0;
    $query .= " AND s.is_active = $status";
}

$query .= " ORDER BY s.created_at DESC";

$students = $conn->query($query);
$departments = $conn->query("SELECT * FROM departments WHERE is_active = 1");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container-fluid mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Students</h2>
            <a href="admin_user_management.php" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Add New Student
            </a>
        </div>

        <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
        <?php endif; ?>

        <!-- Filters and Search -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="search" class="form-label">Search</label>
                                <input type="text" class="form-control" id="search" name="search"
                                    value="<?php echo htmlspecialchars($search); ?>"
                                    placeholder="Search by username, name, or roll number">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="department" class="form-label">Department</label>
                                <select class="form-control" id="department" name="department">
                                    <option value="">All Departments</option>
                                    <?php while ($dept = $departments->fetch_assoc()): ?>
                                    <option value="<?php echo $dept['id']; ?>"
                                        <?php echo $department_filter == $dept['id'] ? 'selected' : ''; ?>>
                                        <?php echo $dept['dept_name']; ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="">All Status</option>
                                    <option value="active" <?php echo $status_filter == 'active' ? 'selected' : ''; ?>>
                                        Active</option>
                                    <option value="inactive"
                                        <?php echo $status_filter == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">Filter</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Bulk Actions -->
        <form method="POST" action="" id="bulkForm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <select class="form-select" name="bulk_action" style="width: auto;">
                        <option value="">Bulk Actions</option>
                        <option value="activate">Activate</option>
                        <option value="deactivate">Deactivate</option>
                        <option value="delete">Delete</option>
                    </select>
                    <button type="submit" class="btn btn-outline-primary ms-2"
                        onclick="return confirmBulkAction()">Apply</button>
                </div>
                <div>
                    <a href="admin_dashboard.php#portal-users" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                    </a>
                </div>
            </div>

            <!-- Students Table -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th width="30">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th>Username</th>
                                    <th>Student Name</th>
                                    <th>Roll Number</th>
                                    <th>Department</th>
                                    <th>Semester</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($students->num_rows > 0): ?>
                                <?php while ($student = $students->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="selected_students[]"
                                            value="<?php echo $student['id']; ?>">
                                    </td>
                                    <td><?php echo htmlspecialchars($student['username']); ?></td>
                                    <td><?php echo htmlspecialchars($student['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                                    <td><?php echo htmlspecialchars($student['dept_name']); ?></td>
                                    <td>Sem <?php echo $student['semester']; ?></td>
                                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                                    <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                    <td>
                                        <?php if ($student['is_active']): ?>
                                        <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($student['created_at'])); ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="edit_student.php?id=<?php echo $student['id']; ?>"
                                                class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="delete_user.php?type=student&id=<?php echo $student['id']; ?>"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this student?')"
                                                title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-4">
                                        <i class="fas fa-users fa-2x mb-3"></i>
                                        <p>No students found matching your criteria.</p>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
    // Select all checkbox
    document.getElementById('selectAll').addEventListener('click', function() {
        const checkboxes = document.querySelectorAll('input[name="selected_students[]"]');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    function confirmBulkAction() {
        const selected = document.querySelectorAll('input[name="selected_students[]"]:checked');
        const action = document.querySelector('select[name="bulk_action"]').value;

        if (selected.length === 0) {
            alert('Please select at least one student.');
            return false;
        }

        if (!action) {
            alert('Please select a bulk action.');
            return false;
        }

        const actionText = action.charAt(0).toUpperCase() + action.slice(1);
        return confirm(`Are you sure you want to ${action} ${selected.length} student(s)?`);
    }
    </script>
</body>

</html>