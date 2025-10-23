<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: loginpage.html');
    exit;
}
include 'config.php';

$committee_id = $_GET['committee_id'];
$committee_result = $conn->query("SELECT * FROM internal_committees WHERE id = $committee_id");
$committee = $committee_result->fetch_assoc();

// Handle add member
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_member'])) {
    $member_name = $_POST['member_name'];
    $designation = $_POST['designation'];
    $department = $_POST['department'];
    $member_type = $_POST['member_type'];
    $display_order = $_POST['display_order'];

    $stmt = $conn->prepare("INSERT INTO committee_members (committee_id, member_name, designation, department, member_type, display_order) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssi", $committee_id, $member_name, $designation, $department, $member_type, $display_order);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Member added successfully!";
    } else {
        $_SESSION['error_message'] = "Error adding member: " . $conn->error;
    }
    
    header('Location: manage_committee_members.php?committee_id=' . $committee_id);
    exit;
}

// Handle delete member
if (isset($_GET['delete_member'])) {
    $member_id = $_GET['delete_member'];
    $stmt = $conn->prepare("DELETE FROM committee_members WHERE id = ?");
    $stmt->bind_param("i", $member_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Member deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Error deleting member: " . $conn->error;
    }
    
    header('Location: manage_committee_members.php?committee_id=' . $committee_id);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Committee Members</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Manage Committee Members - <?php echo $committee['committee_name']; ?></h2>

        <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Add Member Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Add New Member</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="member_name" class="form-label">Member Name *</label>
                                <input type="text" class="form-control" id="member_name" name="member_name" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="designation" class="form-label">Designation *</label>
                                <input type="text" class="form-control" id="designation" name="designation" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="department" class="form-label">Department</label>
                                <input type="text" class="form-control" id="department" name="department">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="member_type" class="form-label">Member Type *</label>
                                <select class="form-control" id="member_type" name="member_type" required>
                                    <option value="presiding_officer">Presiding Officer</option>
                                    <option value="faculty">Faculty Member</option>
                                    <option value="non_teaching">Non-Teaching Staff</option>
                                    <option value="student">Student Member</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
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

        <!-- Current Members -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Current Members</h5>
            </div>
            <div class="card-body">
                <?php
                $members_result = $conn->query("
                    SELECT * FROM committee_members 
                    WHERE committee_id = $committee_id 
                    ORDER BY 
                        CASE member_type 
                            WHEN 'presiding_officer' THEN 1
                            WHEN 'faculty' THEN 2
                            WHEN 'non_teaching' THEN 3
                            WHEN 'student' THEN 4
                        END,
                        display_order
                ");
                
                if ($members_result->num_rows > 0): 
                    $member_types = [
                        'presiding_officer' => 'Presiding Officer',
                        'faculty' => 'Faculty Member',
                        'non_teaching' => 'Non-Teaching Staff',
                        'student' => 'Student Member'
                    ];
                    
                    $current_type = '';
                    while($member = $members_result->fetch_assoc()):
                        if ($current_type !== $member['member_type']):
                            if ($current_type !== ''): ?>
                </tbody>
                </table>
                <?php endif; ?>
                <h6 class="mt-4 text-primary"><?php echo $member_types[$member['member_type']]; ?></h6>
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
                        <?php 
                            $current_type = $member['member_type'];
                        endif;
                        ?>
                        <tr>
                            <td><strong><?php echo $member['member_name']; ?></strong></td>
                            <td><?php echo $member['designation']; ?></td>
                            <td><?php echo $member['department']; ?></td>
                            <td><?php echo $member['display_order']; ?></td>
                            <td>
                                <a href="edit_committee_member.php?id=<?php echo $member['id']; ?>"
                                    class="btn btn-sm btn-warning">Edit</a>
                                <a href="manage_committee_members.php?committee_id=<?php echo $committee_id; ?>&delete_member=<?php echo $member['id']; ?>"
                                    class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p class="text-muted">No members added yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-3">
            <a href="admin_dashboard.php#internal-committee" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</body>

</html>