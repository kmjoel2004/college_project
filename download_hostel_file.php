<?php
// download_hostel_file.php
include 'config.php';

if (isset($_GET['id'])) {
    $file_id = intval($_GET['id']);
    
    // Get file information
    $result = $conn->query("SELECT * FROM hostel_fees WHERE id = $file_id AND is_active = 1");
    
    if ($result->num_rows > 0) {
        $file = $result->fetch_assoc();
        
        // Update download count
        $conn->query("UPDATE hostel_fees SET download_count = download_count + 1 WHERE id = $file_id");
        
        $file_path = 'uploads/hostel_fees/' . $file['file_path'];
        
        if (file_exists($file_path)) {
            // Set headers for file download
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($file_path));
            readfile($file_path);
            exit;
        } else {
            echo "File not found.";
        }
    } else {
        echo "File not found.";
    }
} else {
    echo "Invalid request.";
}
?>