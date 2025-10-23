<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$committee_id = $_GET['committee_id'];
$committee = $conn->query("SELECT * FROM scst_committee WHERE id = $committee_id")->fetch_assoc();

// Add new member
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_member'])) {
    $member_name = $conn->real_escape_string($_POST['member_name']);
    $member_designation = $conn->real_escape_string($_POST['member_designation']);
    $member_department = $conn->real_escape_string($_POST['member_department']);
    $display_order = intval($_POST['display_order']);
    
    $sql = "INSERT INTO scst_committee_members (committee_id, member_name, member_designation, member_department, display_order) 
            VALUES ($committee_id, '$member_name', '$member_designation', '$member_department', $display_order)";
    
    if ($conn->query($sql)) {
        $_SESSION['success_message'] = "Committee member added successfully!";
    } else {
        $_SESSION['error_message'] = "Error adding member: " . $conn->error;
    }
    header("Location: manage_scst_members.php?committee_id=$committee_id");
    exit();
}

// Delete member
if (isset($_GET['delete_member'])) {
    $member_id = $_GET['delete_member'];
    if ($conn->query("DELETE FROM scst_committee_members WHERE id = $member_id")) {
        $_SESSION['success_message'] = "Committee member deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Error deleting member: " . $conn->error;
    }
    header("Location: manage_scst_members.php?committee_id=$committee_id");
    exit();
}

$members = $conn->query("SELECT * FROM scst_committee_members WHERE committee_id = $committee_id ORDER BY display_order, id");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage SC/ST Committee Members</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Manage SC/ST Committee Members</h2>
        <h4 class="text-primary">Academic Year: <?php echo $committee['academic_year']; ?></h4>

        <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
        <?php endif; ?>

        <!-- Add Member Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Add New Committee Member</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="member_name" class="form-label">Member Name *</label>
                                <input type="text" class="form-control" id="member_name" name="member_name" required
                                    placeholder="e.g., Mrs. M.V.V. THIRUMURUGAPOIYAMOZHI">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="member_designation" class="form-label">Designation *</label>
                                <input type="text" class="form-control" id="member_designation"
                                    name="member_designation" required placeholder="e.g., Assistant Professor">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="member_department" class="form-label">Department *</label>
                                <input type="text" class="form-control" id="member_department" name="member_department"
                                    required placeholder="e.g., CIVIL">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="display_order" class="form-label">Display Order</label>
                                <input type="number" class="form-control" id="display_order" name="display_order"
                                    value="0">
                            </div>
                        </div>
                    </div>
                    <button type="submit" name="add_member" class="btn btn-primary">Add Member</button>
                </form>
            </div>
        </div>

        <!-- Committee Members List -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Committee Members</h5>
            </div>
            <div class="card-body">
                <?php if ($members->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th>Order</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($member = $members->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $member['member_name']; ?></td>
                                <td><?php echo $member['member_designation']; ?></td>
                                <td><?php echo $member['member_department']; ?></td>
                                <td><?php echo $member['display_order']; ?></td>
                                <td>
                                    <a href="manage_scst_members.php?committee_id=<?php echo $committee_id; ?>&delete_member=<?php echo $member['id']; ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted">No committee members added yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-3">
            <a href="admin_dashboard.php#scst" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</body>

</html>