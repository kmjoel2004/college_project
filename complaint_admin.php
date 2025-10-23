<?php
// Simple admin dashboard to view complaints
$complaints = [];
if (file_exists('complaints.json')) {
    $complaints = json_decode(file_get_contents('complaints.json'), true) ?: [];
}

$typeNames = [
    'student' => 'Student',
    'faculty' => 'Faculty',
    'staff' => 'Staff',
    'parent' => 'Parent',
    'alumni' => 'Alumni'
];

$statusColors = [
    'pending' => 'warning',
    'in-progress' => 'info',
    'resolved' => 'success',
    'rejected' => 'danger'
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Complaint Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .dashboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
    }

    .complaint-card {
        border-left: 4px solid #667eea;
        margin-bottom: 1rem;
    }

    .stats-card {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 1rem;
    }
    </style>
</head>

<body>
    <div class="dashboard-header">
        <div class="container">
            <h1>Complaint Management Dashboard</h1>
            <p class="lead">Manage and track all complaints</p>
        </div>
    </div>

    <div class="container">
        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <h3><?php echo count($complaints); ?></h3>
                    <p class="text-muted">Total Complaints</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <h3><?php echo count(array_filter($complaints, fn($c) => $c['status'] === 'pending')); ?></h3>
                    <p class="text-muted">Pending</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <h3><?php echo count(array_filter($complaints, fn($c) => $c['status'] === 'in-progress')); ?></h3>
                    <p class="text-muted">In Progress</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <h3><?php echo count(array_filter($complaints, fn($c) => $c['status'] === 'resolved')); ?></h3>
                    <p class="text-muted">Resolved</p>
                </div>
            </div>
        </div>

        <!-- Complaints List -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">All Complaints</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($complaints)): ?>
                        <div class="text-center py-4">
                            <p class="text-muted">No complaints found.</p>
                        </div>
                        <?php else: ?>
                        <?php foreach(array_reverse($complaints) as $complaint): ?>
                        <div class="card complaint-card mb-3">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h6 class="card-title">
                                            <?php echo $typeNames[$complaint['type']]; ?> Complaint
                                            <small class="text-muted">(<?php echo $complaint['id']; ?>)</small>
                                        </h6>
                                        <p class="card-text">
                                            <strong>From:</strong>
                                            <?php 
                                                    if (!empty($complaint['name'])) echo $complaint['name'];
                                                    elseif (!empty($complaint['id_no'])) echo "ID: " . $complaint['id_no'];
                                                    elseif (!empty($complaint['ward_details'])) echo "Ward: " . $complaint['ward_details'];
                                                    else echo $complaint['email'];
                                                    ?>
                                        </p>
                                        <p class="card-text"><small class="text-muted">Submitted:
                                                <?php echo $complaint['timestamp']; ?></small></p>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <span class="badge bg-<?php echo $statusColors[$complaint['status']]; ?>">
                                            <?php echo ucfirst($complaint['status']); ?>
                                        </span>
                                        <div class="mt-2">
                                            <button class="btn btn-sm btn-outline-primary"
                                                onclick="viewComplaint('<?php echo $complaint['id']; ?>')">
                                                View Details
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function viewComplaint(complaintId) {
        alert('Viewing complaint: ' + complaintId +
            '\n\nIn a real system, this would open a detailed view with options to update status, add notes, etc.');
    }
    </script>
</body>

</html>