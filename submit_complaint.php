<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include PHPMailer classes
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get complaint type and common data
    $complaint_type = htmlspecialchars(trim($_POST['complaint_type']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $complaint_details = htmlspecialchars(trim($_POST['complaint']));
    
    // Initialize variables for different complaint types
    $name = $regno = $department = $id_no = $section = $ward_details = $year_passing = '';
    
    // Get type-specific data
    switch($complaint_type) {
        case 'student':
            $name = htmlspecialchars(trim($_POST['name']));
            $regno = htmlspecialchars(trim($_POST['regno']));
            $department = htmlspecialchars(trim($_POST['department']));
            break;
            
        case 'faculty':
            $id_no = htmlspecialchars(trim($_POST['id_no']));
            $department = htmlspecialchars(trim($_POST['department']));
            break;
            
        case 'staff':
            $id_no = htmlspecialchars(trim($_POST['id_no']));
            $section = htmlspecialchars(trim($_POST['section']));
            break;
            
        case 'parent':
            $ward_details = htmlspecialchars(trim($_POST['ward_details']));
            break;
            
        case 'alumni':
            $name = htmlspecialchars(trim($_POST['name']));
            $regno = htmlspecialchars(trim($_POST['regno']));
            $year_passing = htmlspecialchars(trim($_POST['year_passing']));
            break;
    }
    
    // Validate required fields
    if (empty($email) || empty($phone) || empty($complaint_details)) {
        header("Location: index.html?error=1&message=" . urlencode("Please fill in all required fields."));
        exit;
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.html?error=1&message=" . urlencode("Please enter a valid email address."));
        exit;
    }
    
    // Generate complaint ID
    $complaint_id = generateComplaintID($complaint_type);
    
    try {
        // Create PHPMailer instance
        $mail = new PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'kmjoel2004@gmail.com';  // Your Gmail address
        $mail->Password   = 'your-app-password';     // Your Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        // Recipients
        $mail->setFrom('kmjoel2004@gmail.com', 'Complaint System');
        $mail->addAddress('kmjoel2004@gmail.com');     // Admin email
        $mail->addReplyTo($email);                     // Allow reply to complainant
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = "New {$complaint_type} Complaint - {$complaint_id}";
        $mail->Body = generateEmailBody($complaint_type, $complaint_id, $name, $email, $phone, $regno, $department, $id_no, $section, $ward_details, $year_passing, $complaint_details);
        
        // Alternative plain text version
        $mail->AltBody = generatePlainTextBody($complaint_type, $complaint_id, $name, $email, $phone, $regno, $department, $id_no, $section, $ward_details, $year_passing, $complaint_details);
        
        // Send email
        if ($mail->send()) {
            // Save to database (you can implement this later)
            saveComplaintToFile($complaint_id, $complaint_type, $name, $email, $phone, $regno, $department, $id_no, $section, $ward_details, $year_passing, $complaint_details);
            
            // Success - redirect back to form with success message
            header("Location: index.html?success=1");
            exit;
        } else {
            throw new Exception('Mailer Error: ' . $mail->ErrorInfo);
        }
        
    } catch (Exception $e) {
        // Log the error
        error_log("Complaint submission failed: " . $e->getMessage());
        
        // Redirect with error message
        header("Location: index.html?error=1&message=" . urlencode("There was a problem submitting your complaint. Please try again."));
        exit;
    }
} else {
    // Not a POST request - redirect to form
    header("Location: index.html");
    exit;
}

function generateComplaintID($type) {
    $prefix = strtoupper(substr($type, 0, 3));
    $timestamp = time();
    $random = rand(1000, 9999);
    return $prefix . '-' . $timestamp . '-' . $random;
}

function generateEmailBody($type, $id, $name, $email, $phone, $regno, $department, $id_no, $section, $ward_details, $year_passing, $complaint) {
    $typeNames = [
        'student' => 'Student',
        'faculty' => 'Faculty',
        'staff' => 'Staff',
        'parent' => 'Parent',
        'alumni' => 'Alumni'
    ];
    
    $html = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9f9f9; padding: 20px; border-radius: 0 0 10px 10px; }
            .field { margin-bottom: 15px; padding: 10px; background: white; border-radius: 5px; }
            .field-label { font-weight: bold; color: #667eea; display: inline-block; width: 150px; }
            .complaint-box { background: white; padding: 15px; border-left: 4px solid #667eea; margin: 10px 0; font-style: italic; }
            .complaint-id { background: #667eea; color: white; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>New {$typeNames[$type]} Complaint</h1>
                <div class='complaint-id'>Complaint ID: {$id}</div>
            </div>
            <div class='content'>
                <div class='field'><span class='field-label'>Complaint Type:</span> {$typeNames[$type]}</div>
                <div class='field'><span class='field-label'>Complaint ID:</span> {$id}</div>
                <div class='field'><span class='field-label'>Submitted On:</span> " . date('F j, Y \a\t g:i A') . "</div>";
    
    // Add type-specific fields
    switch($type) {
        case 'student':
            $html .= "
                <div class='field'><span class='field-label'>Name:</span> {$name}</div>
                <div class='field'><span class='field-label'>Email:</span> {$email}</div>
                <div class='field'><span class='field-label'>Phone:</span> {$phone}</div>
                <div class='field'><span class='field-label'>Registration No:</span> {$regno}</div>
                <div class='field'><span class='field-label'>Department:</span> {$department}</div>";
            break;
            
        case 'faculty':
            $html .= "
                <div class='field'><span class='field-label'>Faculty ID:</span> {$id_no}</div>
                <div class='field'><span class='field-label'>Email:</span> {$email}</div>
                <div class='field'><span class='field-label'>Phone:</span> {$phone}</div>
                <div class='field'><span class='field-label'>Department:</span> {$department}</div>";
            break;
            
        case 'staff':
            $html .= "
                <div class='field'><span class='field-label'>Staff ID:</span> {$id_no}</div>
                <div class='field'><span class='field-label'>Email:</span> {$email}</div>
                <div class='field'><span class='field-label'>Phone:</span> {$phone}</div>
                <div class='field'><span class='field-label'>Section:</span> {$section}</div>";
            break;
            
        case 'parent':
            $html .= "
                <div class='field'><span class='field-label'>Ward Details:</span> {$ward_details}</div>
                <div class='field'><span class='field-label'>Email:</span> {$email}</div>
                <div class='field'><span class='field-label'>Phone:</span> {$phone}</div>";
            break;
            
        case 'alumni':
            $html .= "
                <div class='field'><span class='field-label'>Name:</span> {$name}</div>
                <div class='field'><span class='field-label'>Email:</span> {$email}</div>
                <div class='field'><span class='field-label'>Phone:</span> {$phone}</div>
                <div class='field'><span class='field-label'>Registration No:</span> {$regno}</div>
                <div class='field'><span class='field-label'>Year of Passing:</span> {$year_passing}</div>";
            break;
    }
    
    $html .= "
                <div class='field'>
                    <span class='field-label'>Complaint Details:</span>
                    <div class='complaint-box'>{$complaint}</div>
                </div>
            </div>
        </div>
    </body>
    </html>";
    
    return $html;
}

function generatePlainTextBody($type, $id, $name, $email, $phone, $regno, $department, $id_no, $section, $ward_details, $year_passing, $complaint) {
    $typeNames = [
        'student' => 'Student',
        'faculty' => 'Faculty',
        'staff' => 'Staff',
        'parent' => 'Parent',
        'alumni' => 'Alumni'
    ];
    
    $text = "NEW {$typeNames[$type]} COMPLAINT\n";
    $text .= "Complaint ID: {$id}\n";
    $text .= "Submitted On: " . date('F j, Y \a\t g:i A') . "\n\n";
    
    switch($type) {
        case 'student':
            $text .= "Name: {$name}\n";
            $text .= "Email: {$email}\n";
            $text .= "Phone: {$phone}\n";
            $text .= "Registration No: {$regno}\n";
            $text .= "Department: {$department}\n";
            break;
            
        case 'faculty':
            $text .= "Faculty ID: {$id_no}\n";
            $text .= "Email: {$email}\n";
            $text .= "Phone: {$phone}\n";
            $text .= "Department: {$department}\n";
            break;
            
        case 'staff':
            $text .= "Staff ID: {$id_no}\n";
            $text .= "Email: {$email}\n";
            $text .= "Phone: {$phone}\n";
            $text .= "Section: {$section}\n";
            break;
            
        case 'parent':
            $text .= "Ward Details: {$ward_details}\n";
            $text .= "Email: {$email}\n";
            $text .= "Phone: {$phone}\n";
            break;
            
        case 'alumni':
            $text .= "Name: {$name}\n";
            $text .= "Email: {$email}\n";
            $text .= "Phone: {$phone}\n";
            $text .= "Registration No: {$regno}\n";
            $text .= "Year of Passing: {$year_passing}\n";
            break;
    }
    
    $text .= "\nCOMPLAINT DETAILS:\n";
    $text .= "{$complaint}\n";
    
    return $text;
}

function saveComplaintToFile($id, $type, $name, $email, $phone, $regno, $department, $id_no, $section, $ward_details, $year_passing, $complaint) {
    $data = [
        'id' => $id,
        'type' => $type,
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'regno' => $regno,
        'department' => $department,
        'id_no' => $id_no,
        'section' => $section,
        'ward_details' => $ward_details,
        'year_passing' => $year_passing,
        'complaint' => $complaint,
        'timestamp' => date('Y-m-d H:i:s'),
        'status' => 'pending'
    ];
    
    $file = 'complaints.json';
    $complaints = [];
    
    if (file_exists($file)) {
        $complaints = json_decode(file_get_contents($file), true) ?: [];
    }
    
    $complaints[] = $data;
    file_put_contents($file, json_encode($complaints, JSON_PRETTY_PRINT));
}
?>