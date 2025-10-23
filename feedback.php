<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Form</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .container {
        width: 100%;
        max-width: 500px;
        background-color: white;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        overflow: hidden;
    }

    .header {
        background: linear-gradient(to right, #4a00e0, #8e2de2);
        color: white;
        padding: 25px 20px;
        text-align: center;
    }

    .header h1 {
        font-size: 28px;
        margin-bottom: 8px;
    }

    .header p {
        opacity: 0.9;
    }

    .form-container {
        padding: 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
    }

    input,
    textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e1e1e1;
        border-radius: 8px;
        font-size: 16px;
        transition: all 0.3s;
    }

    input:focus,
    textarea:focus {
        border-color: #6a11cb;
        outline: none;
        box-shadow: 0 0 0 3px rgba(106, 17, 203, 0.1);
    }

    textarea {
        min-height: 120px;
        resize: vertical;
    }

    .submit-btn {
        background: linear-gradient(to right, #4a00e0, #8e2de2);
        color: white;
        border: none;
        padding: 14px 20px;
        font-size: 18px;
        font-weight: 600;
        border-radius: 8px;
        cursor: pointer;
        width: 100%;
        transition: all 0.3s;
        opacity: 0.7;
        pointer-events: none;
    }

    .submit-btn.active {
        opacity: 1;
        pointer-events: all;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(106, 17, 203, 0.4);
    }

    .success-message {
        display: none;
        text-align: center;
        padding: 30px;
        background-color: #f8f9fa;
    }

    .success-message h2 {
        color: #28a745;
        margin-bottom: 15px;
    }

    .success-message p {
        color: #555;
        margin-bottom: 20px;
    }

    .email-settings {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid #6a11cb;
    }

    .email-settings h3 {
        margin-bottom: 10px;
        color: #333;
        font-size: 16px;
    }

    .email-input-group {
        display: flex;
    }

    .email-input-group input {
        flex: 1;
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .email-input-group button {
        background: #6a11cb;
        color: white;
        border: none;
        padding: 0 15px;
        border-top-right-radius: 8px;
        border-bottom-right-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .current-email {
        margin-top: 10px;
        font-size: 14px;
        color: #666;
    }

    .current-email span {
        font-weight: 600;
        color: #6a11cb;
    }

    .message {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
        display: none;
    }

    .message.success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .message.error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    @media (max-width: 480px) {
        .container {
            border-radius: 10px;
        }

        .form-container {
            padding: 20px;
        }

        .header h1 {
            font-size: 24px;
        }
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>We Value Your Feedback</h1>
            <p>Please share your thoughts with us</p>
        </div>

        <div class="form-container">
            <div id="message" class="message"></div>

            <div class="email-settings">
                <h3>Change Receiving Email</h3>
                <div class="email-input-group">
                    <input type="email" id="new-email" placeholder="Enter new email address">
                    <button id="update-email">Update</button>
                </div>
                <div class="current-email">Currently sending to: <span
                        id="current-email-display">kmjoel2004@gmail.com</span></div>
            </div>

            <form id="feedback-form" action="submit_feedback.php" method="POST">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Your Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
                </div>

                <div class="form-group">
                    <label for="feedback">Your Feedback</label>
                    <textarea id="feedback" name="feedback"
                        placeholder="Please share your feedback, suggestions, or concerns..." required></textarea>
                </div>

                <input type="hidden" id="receiving-email" name="receiving_email" value="kmjoel2004@gmail.com">

                <button type="submit" class="submit-btn" id="submit-btn">Submit Feedback</button>
            </form>

            <div class="success-message" id="success-message">
                <h2>Thank You!</h2>
                <p>Your feedback has been submitted successfully.</p>
                <p>We appreciate you taking the time to share your thoughts with us.</p>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('feedback-form');
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const feedbackInput = document.getElementById('feedback');
        const submitBtn = document.getElementById('submit-btn');
        const successMessage = document.getElementById('success-message');
        const newEmailInput = document.getElementById('new-email');
        const updateEmailBtn = document.getElementById('update-email');
        const currentEmailDisplay = document.getElementById('current-email-display');
        const receivingEmailInput = document.getElementById('receiving-email');
        const messageDiv = document.getElementById('message');

        // Store the receiving email (default is kmjoel2004@gmail.com)
        let receivingEmail = 'kmjoel2004@gmail.com';

        // Function to check if all fields are filled
        function checkFormCompletion() {
            const name = nameInput.value.trim();
            const email = emailInput.value.trim();
            const phone = phoneInput.value.trim();
            const feedback = feedbackInput.value.trim();

            if (name && email && phone && feedback) {
                submitBtn.classList.add('active');
            } else {
                submitBtn.classList.remove('active');
            }
        }

        // Add event listeners to form inputs
        nameInput.addEventListener('input', checkFormCompletion);
        emailInput.addEventListener('input', checkFormCompletion);
        phoneInput.addEventListener('input', checkFormCompletion);
        feedbackInput.addEventListener('input', checkFormCompletion);

        // Update email functionality
        updateEmailBtn.addEventListener('click', function() {
            const newEmail = newEmailInput.value.trim();
            if (newEmail && isValidEmail(newEmail)) {
                receivingEmail = newEmail;
                receivingEmailInput.value = receivingEmail;
                currentEmailDisplay.textContent = receivingEmail;
                newEmailInput.value = '';
                showMessage('Receiving email updated successfully!', 'success');
            } else {
                showMessage('Please enter a valid email address.', 'error');
            }
        });

        // Email validation function
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        // Show message function
        function showMessage(message, type) {
            messageDiv.textContent = message;
            messageDiv.className = 'message ' + type;
            messageDiv.style.display = 'block';

            setTimeout(function() {
                messageDiv.style.display = 'none';
            }, 5000);
        }

        // Form submission
        form.addEventListener('submit', function(e) {
            // In a real implementation, the form would submit to the PHP file
            // For this demo, we'll simulate the submission
            e.preventDefault();

            // Show success message
            form.style.display = 'none';
            successMessage.style.display = 'block';

            // In a real implementation, the form would submit to the PHP file
            // which would then send the email
            console.log('Form would submit to: ' + form.action);
            console.log('With data:');
            console.log('Name:', nameInput.value);
            console.log('Email:', emailInput.value);
            console.log('Phone:', phoneInput.value);
            console.log('Feedback:', feedbackInput.value);
            console.log('Sending to email:', receivingEmail);

            // Reset form after 5 seconds (for demo purposes)
            setTimeout(function() {
                form.reset();
                form.style.display = 'block';
                successMessage.style.display = 'none';
                submitBtn.classList.remove('active');
            }, 5000);
        });
    });
    </script>
</body>

</html>