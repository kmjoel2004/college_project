<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: loginpage.html');
    exit;
}
include 'config.php';

$member_id = $_GET['id'];
$member_result = $conn->query("SELECT * FROM committee_members WHERE id = $member_id");
$member = $member_result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $member_name = $_POST['member_name'];
    $designation = $_POST['designation'];
    $department = $_POST['department'];
    $member_type = $_POST['member_type'];
    $display_order = $_POST['display_order'];

    $stmt = $conn->prepare("UPDATE committee_members SET member_name = ?, designation = ?, department = ?, member_type = ?, display_order = ? WHERE id = ?");
    $stmt->bind_param("ssssii", $member_name, $designation, $department, $member_type, $display_order, $member_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Member updated successfully!";
        header('Location: manage_committee_members.php?committee_id=' . $member['committee_id']);
        exit;
    } else {
        $_SESSION['error_message'] = "Error updating member: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Committee Member</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Edit Committee Member</h2>

        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="member_name" class="form-label">Member Name *</label>
                                <input type="text" class="form-control" id="member_name" name="member_name"
                                    value="<?php echo htmlspecialchars($member['member_name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="designation" class="form-label">Designation *</label>
                                <input type="text" class="form-control" id="designation" name="designation"
                                    value="<?php echo htmlspecialchars($member['designation']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="department" class="form-label">Department</label>
                                <input type="text" class="form-control" id="department" name="department"
                                    value="<?php echo htmlspecialchars($member['department']); ?>">
                            </div>
                            <div class="mb-3">
                                <label for="member_type" class="form-label">Member Type *</label>
                                <select class="form-control" id="member_type" name="member_type" required>
                                    <option value="presiding_officer"
                                        <?php echo $member['member_type'] == 'presiding_officer' ? 'selected' : ''; ?>>
                                        Presiding Officer</option>
                                    <option value="faculty"
                                        <?php echo $member['member_type'] == 'faculty' ? 'selected' : ''; ?>>Faculty
                                        Member</option>
                                    <option value="non_teaching"
                                        <?php echo $member['member_type'] == 'non_teaching' ? 'selected' : ''; ?>>
                                        Non-Teaching Staff</option>
                                    <option value="student"
                                        <?php echo $member['member_type'] == 'student' ? 'selected' : ''; ?>>Student
                                        Member</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="display_order" class="form-label">Display Order</label>
                                <input type="number" class="form-control" id="display_order" name="display_order"
                                    value="<?php echo $member['display_order']; ?>">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Member</button>
                    <a href="manage_committee_members.php?committee_id=<?php echo $member['committee_id']; ?>"
                        class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>