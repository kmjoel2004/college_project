<?php
// add_admin_profile.php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: loginpage.html');
    exit;
}
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Administrative Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .resume-field {
        display: none;
    }
    </style>
</head>

<body>
    <div class="container mt-4">
        <h2>Add Administrative Profile</h2>
        <form method="POST" action="save_admin_profile.php" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="position" class="form-label">Position *</label>
                        <select class="form-control" id="position" name="position" required>
                            <option value="">Select Position</option>
                            <option value="vice_chancellor">Vice Chancellor</option>
                            <option value="registrar">Registrar</option>
                            <option value="director_ccc">Director (CCC)</option>
                            <option value="dean">Dean</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="designation" class="form-label">Designation *</label>
                        <input type="text" class="form-control" id="designation" name="designation" required
                            placeholder="Enter official designation">
                        <small class="form-text text-muted">Official title/position (e.g., Vice Chancellor, Registrar
                            i/c, Dean, Director (CCC)) </small>

                    </div>
                    <div class=" mb-3">
                        <label for="qualification" class="form-label">Qualification</label>
                        <input type="text" class="form-control" id="qualification" name="qualification">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="contact_number" class="form-label">Contact Number</label>
                        <input type="text" class="form-control" id="contact_number" name="contact_number">
                    </div>
                    <div class="mb-3">
                        <label for="intercom" class="form-label">Intercom</label>
                        <input type="text" class="form-control" id="intercom" name="intercom">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email">
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Profile Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Message (For Dean only)</label>
                <textarea class="form-control" id="message" name="message" rows="6"></textarea>
            </div>

            <!-- Resume PDF Field (For Dean only) -->
            <div class="mb-3 resume-field" id="resumeField">
                <label for="resume_pdf" class="form-label">Resume PDF (For Dean only)</label>
                <input type="file" class="form-control" id="resume_pdf" name="resume_pdf" accept=".pdf">
                <small class="form-text text-muted">Upload PDF file containing dean's resume/CV. This will be displayed
                    when users click "View Details".</small>
            </div>

            <button type="submit" class="btn btn-primary">Save Profile</button>
            <a href="admin_dashboard.php#admin-profiles" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const positionSelect = document.getElementById('position');
        const resumeField = document.getElementById('resumeField');
        const messageField = document.getElementById('message');

        function toggleResumeField() {
            if (positionSelect.value === 'dean') {
                resumeField.style.display = 'block';
                messageField.placeholder = "Enter the dean's welcome message";
            } else {
                resumeField.style.display = 'none';
                messageField.placeholder = "";
            }
        }

        // Initial check
        toggleResumeField();

        // Add event listener for position change
        positionSelect.addEventListener('change', toggleResumeField);
    });
    </script>
</body>

</html>