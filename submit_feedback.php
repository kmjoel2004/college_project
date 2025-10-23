<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $feedback = htmlspecialchars(trim($_POST['feedback']));
    $receiving_email = htmlspecialchars(trim($_POST['receiving_email']));
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($phone) || empty($feedback)) {
        echo "Please fill in all required fields.";
        exit;
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Please enter a valid email address.";
        exit;
    }
    
    // Validate receiving email format
    if (!filter_var($receiving_email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid receiving email address.";
        exit;
    }
    
    // Email subject
    $subject = "New Feedback from " . $name;
    
    // Email content
    $email_content = "You have received new feedback:\n\n";
    $email_content .= "Name: $name\n";
    $email_content .= "Email: $email\n";
    $email_content .= "Phone: $phone\n";
    $email_content .= "Feedback:\n$feedback\n";
    
    // Email headers
    $headers = "From: $email" . "\r\n" .
               "Reply-To: $email" . "\r\n" .
               "X-Mailer: PHP/" . phpversion();
    
    // Send email
    if (mail($receiving_email, $subject, $email_content, $headers)) {
        echo "success";
    } else {
        echo "There was a problem sending your feedback. Please try again.";
    }
} else {
    echo "Invalid request method.";
}
?>