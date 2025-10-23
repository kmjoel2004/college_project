<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];
$committee = $conn->query("SELECT * FROM scst_committee WHERE id = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $academic_year = $conn->real_escape_string($_POST['academic_year']);
    $nodal_officer_name = $conn->real_escape_string($_POST['nodal_officer_name']);
    $nodal_officer_designation = $conn->real_escape_string($_POST['nodal_officer_designation']);
    $nodal_officer_department = $conn->real_escape_string($_POST['nodal_officer_department']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // If setting as active, deactivate other committees
    if ($is_active) {
        $conn->query("UPDATE scst_committee SET is_active = 0 WHERE id != $id");
    }
    
    $sql = "UPDATE scst_committee SET 
            academic_year = '$academic_year',
            nodal_officer_name = '$nodal_officer_name',
            nodal_officer_designation = '$nodal_officer_designation',
            nodal_officer_department = '$nodal_officer_department',
            is_active = '$is_active'
            WHERE id = $id";
    
    if ($conn->query($sql)) {
        $_SESSION['success_message'] = "SC/ST Committee updated successfully!";
    } else {
        $_SESSION['error_message'] = "Error updating committee: " . $conn->error;
    }
    
    header("Location: admin_dashboard.php#scst");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit SC/ST Committee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Edit SC/ST Committee</h2>

        <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="academic_year" class="form-label">Academic Year</label>
                        <input type="text" class="form-control" id="academic_year" name="academic_year"
                            value="<?php echo $committee['academic_year']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="nodal_officer_name" class="form-label">Nodal Officer Name</label>
                        <input type="text" class="form-control" id="nodal_officer_name" name="nodal_officer_name"
                            value="<?php echo $committee['nodal_officer_name']; ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nodal_officer_designation" class="form-label">Nodal Officer Designation</label>
                        <input type="text" class="form-control" id="nodal_officer_designation"
                            name="nodal_officer_designation"
                            value="<?php echo $committee['nodal_officer_designation']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="nodal_officer_department" class="form-label">Nodal Officer Department</label>
                        <input type="text" class="form-control" id="nodal_officer_department"
                            name="nodal_officer_department"
                            value="<?php echo $committee['nodal_officer_department']; ?>" required>
                    </div>
                </div>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                    <?php echo $committee['is_active'] ? 'checked' : ''; ?>>
                <label class="form-check-label" for="is_active">Set as Active Committee</label>
            </div>
            <button type="submit" class="btn btn-primary">Update Committee</button>
            <a href="admin_dashboard.php#scst" class="btn btn-secondary">Cancel</a>
            <a href="manage_scst_members.php?committee_id=<?php echo $committee['id']; ?>"
                class="btn btn-success">Manage Members</a>
        </form>
    </div>
</body>

</html>