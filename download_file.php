<?php
// download_file.php
include 'config.php';

if (isset($_GET['id'])) {
    $download_id = intval($_GET['id']);
    
    // Get file information
    $result = $conn->query("SELECT * FROM downloads WHERE id = $download_id AND is_active = 1");
    
    if ($result->num_rows > 0) {
        $file = $result->fetch_assoc();
        
        // Update download count
        $conn->query("UPDATE downloads SET download_count = download_count + 1 WHERE id = $download_id");
        
        $file_path = 'uploads/downloads/' . $file['file_path'];
        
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
        echo "Download not found.";
    }
} else {
    echo "Invalid request.";
}
?>