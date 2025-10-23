<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: loginpage.html');
    exit;
}
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $committee_name = $_POST['committee_name'];
    $description = $_POST['description'];
    $academic_year = $_POST['academic_year'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    // If setting as active, deactivate other committees
    if ($is_active) {
        $conn->query("UPDATE grievance_committees SET is_active = 0");
    }

    $stmt = $conn->prepare("INSERT INTO grievance_committees (committee_name, description, academic_year, is_active) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $committee_name, $description, $academic_year, $is_active);
    
    if ($stmt->execute()) {
        $committee_id = $stmt->insert_id;
        $_SESSION['success_message'] = "Grievance Committee created successfully!";
        header('Location: manage_grievance_members.php?committee_id=' . $committee_id);
        exit;
    } else {
        $_SESSION['error_message'] = "Error creating committee: " . $conn->error;
        header('Location: admin_dashboard.php#grievance-committee');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Grievance Committee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Create New Grievance Committee</h2>

        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label for="committee_name" class="form-label">Committee Name *</label>
                        <input type="text" class="form-control" id="committee_name" name="committee_name"
                            value="Grievance Redressal Committee" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"
                            placeholder="Brief description of the committee">Committee for addressing student and staff grievances</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="academic_year" class="form-label">Academic Year</label>
                        <input type="text" class="form-control" id="academic_year" name="academic_year"
                            placeholder="e.g., 2024-2025">
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                            checked>
                        <label class="form-check-label" for="is_active">Set as Active Committee</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Create Committee</button>
                    <a href="admin_dashboard.php#grievance-committee" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>