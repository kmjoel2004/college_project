<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mandatory Disclosure - University College of Engineering, Panruti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container mt-4">
        <h1 class="text-center mb-4">Mandatory Disclosure</h1>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Academic Year</th>
                        <th>File</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM mandatory_disclosures WHERE is_active = 1 ORDER BY academic_year DESC");
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['title']}</td>
                            <td><strong>{$row['academic_year']}</strong></td>
                            <td>
                                <i class='fas fa-file-pdf text-danger me-2'></i>
                                {$row['file_path']}
                            </td>
                            <td>
                                <a href='uploads/mandatory_disclosures/{$row['file_path']}' target='_blank' class='btn btn-primary btn-sm'>
                                    <i class='fas fa-download me-1'></i>Download
                                </a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <?php if ($result->num_rows == 0): ?>
        <div class="alert alert-info text-center">
            No mandatory disclosures available at the moment.
        </div>
        <?php endif; ?>
    </div>
</body>

</html>