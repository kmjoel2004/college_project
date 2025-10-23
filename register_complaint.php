<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Registration System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 600px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .header p {
            opacity: 0.9;
            font-size: 16px;
        }
        
        .form-container {
            padding: 30px;
        }
        
        .complaint-type-selector {
            margin-bottom: 30px;
        }
        
        .complaint-type-selector h3 {
            margin-bottom: 15px;
            color: #333;
            font-size: 18px;
        }
        
        .dropdown {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        
        .dropdown-btn {
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            padding: 15px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            text-align: left;
            font-size: 16px;
            font-weight: 500;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s;
        }
        
        .dropdown-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 100%;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            border-radius: 8px;
            z-index: 1;
            margin-top: 5px;
            overflow: hidden;
        }
        
        .dropdown-content button {
            color: #333;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            width: 100%;
            border: none;
            background: white;
            text-align: left;
            cursor: pointer;
            transition: background-color 0.3s;
            font-size: 14px;
        }
        
        .dropdown-content button:hover {
            background-color: #f1f3ff;
            color: #667eea;
        }
        
        .complaint-form {
            display: none;
            animation: fadeIn 0.5s ease-in;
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
        
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e1e1;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .submit-btn {
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 15px 20px;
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
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .success-message {
            display: none;
            text-align: center;
            padding: 40px 30px;
            background-color: #f8f9fa;
            border-radius: 10px;
        }
        
        .success-message h2 {
            color: #28a745;
            margin-bottom: 15px;
            font-size: 24px;
        }
        
        .success-message p {
            color: #555;
            margin-bottom: 20px;
            line-height: 1.6;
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
        
        .back-btn {
            background: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            margin-bottom: 20px;
            transition: background-color 0.3s;
        }
        
        .back-btn:hover {
            background: #5a6268;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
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
            <h1>Complaint Registration</h1>
            <p>Select your category and register your complaint</p>
        </div>
        
        <div class="form-container">
            <div id="message" class="message"></div>
            
            <div class="complaint-type-selector" id="type-selector">
                <h3>Select Complaint Type</h3>
                <div class="dropdown">
                    <button class="dropdown-btn" onclick="toggleDropdown()">
                        Choose Complaint Type
                        <span>▼</span>
                    </button>
                    <div class="dropdown-content" id="dropdownContent">
                        <button onclick="selectComplaintType('student')">Student Complaint</button>
                        <button onclick="selectComplaintType('faculty')">Faculty Complaint</button>
                        <button onclick="selectComplaintType('staff')">Other Staff Complaint</button>
                        <button onclick="selectComplaintType('parent')">Parent Complaint</button>
                        <button onclick="selectComplaintType('alumni')">Alumni Complaint</button>
                    </div>
                </div>
            </div>
            
            <!-- Student Complaint Form -->
            <div class="complaint-form" id="student-form">
                <button class="back-btn" onclick="showTypeSelector()">← Back</button>
                <h3>Student Complaint Form</h3>
                <form id="student-complaint-form" action="submit_complaint.php" method="POST">
                    <input type="hidden" name="complaint_type" value="student">
                    
                    <div class="form-group">
                        <label for="student_name">Full Name *</label>
                        <input type="text" id="student_name" name="name" placeholder="Enter your full name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="student_email">Email Address *</label>
                        <input type="email" id="student_email" name="email" placeholder="Enter your email address" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="student_phone">Phone Number *</label>
                        <input type="tel" id="student_phone" name="phone" placeholder="Enter your phone number" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="student_regno">Registration Number *</label>
                        <input type="text" id="student_regno" name="regno" placeholder="Enter your registration number" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="student_department">Department *</label>
                        <select id="student_department" name="department" required>
                            <option value="">Select Department</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Electrical Engineering">Electrical Engineering</option>
                            <option value="Mechanical Engineering">Mechanical Engineering</option>
                            <option value="Civil Engineering">Civil Engineering</option>
                            <option value="Business Administration">Business Administration</option>
                            <option value="Arts and Science">Arts and Science</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="student_complaint">Complaint Details *</label>
                        <textarea id="student_complaint" name="complaint" placeholder="Please describe your complaint in detail..." required></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn" id="student-submit-btn">Submit Complaint</button>
                </form>
            </div>
            
            <!-- Faculty Complaint Form -->
            <div class="complaint-form" id="faculty-form">
                <button class="back-btn" onclick="showTypeSelector()">← Back</button>
                <h3>Faculty Complaint Form</h3>
                <form id="faculty-complaint-form" action="submit_complaint.php" method="POST">
                    <input type="hidden" name="complaint_type" value="faculty">
                    
                    <div class="form-group">
                        <label for="faculty_id">Faculty ID Number *</label>
                        <input type="text" id="faculty_id" name="id_no" placeholder="Enter your faculty ID number" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="faculty_email">Email Address *</label>
                        <input type="email" id="faculty_email" name="email" placeholder="Enter your email address" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="faculty_phone">Phone Number *</label>
                        <input type="tel" id="faculty_phone" name="phone" placeholder="Enter your phone number" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="faculty_department">Department *</label>
                        <select id="faculty_department" name="department" required>
                            <option value="">Select Department</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Electrical Engineering">Electrical Engineering</option>
                            <option value="Mechanical Engineering">Mechanical Engineering</option>
                            <option value="Civil Engineering">Civil Engineering</option>
                            <option value="Business Administration">Business Administration</option>
                            <option value="Arts and Science">Arts and Science</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="faculty_complaint">Complaint Details *</label>
                        <textarea id="faculty_complaint" name="complaint" placeholder="Please describe your complaint in detail..." required></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn" id="faculty-submit-btn">Submit Complaint</button>
                </form>
            </div>
            
            <!-- Staff Complaint Form -->
            <div class="complaint-form" id="staff-form">
                <button class="back-btn" onclick="showTypeSelector()">← Back</button>
                <h3>Staff Complaint Form</h3>
                <form id="staff-complaint-form" action="submit_complaint.php" method="POST">
                    <input type="hidden" name="complaint_type" value="staff">
                    
                    <div class="form-group">
                        <label for="staff_id">Staff ID Number *</label>
                        <input type="text" id="staff_id" name="id_no" placeholder="Enter your staff ID number" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="staff_email">Email Address *</label>
                        <input type="email" id="staff_email" name="email" placeholder="Enter your email address" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="staff_phone">Phone Number *</label>
                        <input type="tel" id="staff_phone" name="phone" placeholder="Enter your phone number" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="staff_section">Section/Department *</label>
                        <input type="text" id="staff_section" name="section" placeholder="Enter your section/department" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="staff_complaint">Complaint Details *</label>
                        <textarea id="staff_complaint" name="complaint" placeholder="Please describe your complaint in detail..." required></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn" id="staff-submit-btn">Submit Complaint</button>
                </form>
            </div>
            
            <!-- Parent Complaint Form -->
            <div class="complaint-form" id="parent-form">
                <button class="back-btn" onclick="showTypeSelector()">← Back</button>
                <h3>Parent Complaint Form</h3>
                <form id="parent-complaint-form" action="submit_complaint.php" method="POST">
                    <input type="hidden" name="complaint_type" value="parent">
                    
                    <div class="form-group">
                        <label for="parent_ward">Ward Details *</label>
                        <input type="text" id="parent_ward" name="ward_details" placeholder="Enter your ward's name and details" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="parent_email">Email Address *</label>
                        <input type="email" id="parent_email" name="email" placeholder="Enter your email address" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="parent_phone">Phone Number *</label>
                        <input type="tel" id="parent_phone" name="phone" placeholder="Enter your phone number" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="parent_complaint">Complaint Details *</label>
                        <textarea id="parent_complaint" name="complaint" placeholder="Please describe your complaint in detail..." required></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn" id="parent-submit-btn">Submit Complaint</button>
                </form>
            </div>
            
            <!-- Alumni Complaint Form -->
            <div class="complaint-form" id="alumni-form">
                <button class="back-btn" onclick="showTypeSelector()">← Back</button>
                <h3>Alumni Complaint Form</h3>
                <form id="alumni-complaint-form" action="submit_complaint.php" method="POST">
                    <input type="hidden" name="complaint_type" value="alumni">
                    
                    <div class="form-group">
                        <label for="alumni_name">Full Name *</label>
                        <input type="text" id="alumni_name" name="name" placeholder="Enter your full name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="alumni_email">Email Address *</label>
                        <input type="email" id="alumni_email" name="email" placeholder="Enter your email address" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="alumni_phone">Phone Number *</label>
                        <input type="tel" id="alumni_phone" name="phone" placeholder="Enter your phone number" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="alumni_regno">Registration Number *</label>
                        <input type="text" id="alumni_regno" name="regno" placeholder="Enter your registration number" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="alumni_year">Year of Passing *</label>
                        <input type="number" id="alumni_year" name="year_passing" placeholder="Enter year of passing" min="1950" max="2030" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="alumni_complaint">Complaint Details *</label>
                        <textarea id="alumni_complaint" name="complaint" placeholder="Please describe your complaint in detail..." required></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn" id="alumni-submit-btn">Submit Complaint</button>
                </form>
            </div>
            
            <div class="success-message" id="success-message">
                <h2>Complaint Submitted Successfully!</h2>
                <p>Your complaint has been registered and will be reviewed by our admin team.</p>
                <p>You will receive updates on your registered email address.</p>
                <button class="back-btn" onclick="showTypeSelector()">Submit Another Complaint</button>
            </div>
        </div>
    </div>

    <script>
        let currentForm = null;
        
        function toggleDropdown() {
            const dropdown = document.getElementById('dropdownContent');
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        }
        
        function selectComplaintType(type) {
            // Hide all forms and type selector
            document.getElementById('type-selector').style.display = 'none';
            document.querySelectorAll('.complaint-form').forEach(form => {
                form.style.display = 'none';
            });
            document.getElementById('success-message').style.display = 'none';
            
            // Show selected form
            currentForm = document.getElementById(`${type}-form`);
            currentForm.style.display = 'block';
            
            // Close dropdown
            document.getElementById('dropdownContent').style.display = 'none';
            
            // Update dropdown button text
            const dropdownBtn = document.querySelector('.dropdown-btn');
            const typeNames = {
                'student': 'Student Complaint',
                'faculty': 'Faculty Complaint',
                'staff': 'Staff Complaint',
                'parent': 'Parent Complaint',
                'alumni': 'Alumni Complaint'
            };
            dropdownBtn.innerHTML = `${typeNames[type]} <span>▼</span>`;
        }
        
        function showTypeSelector() {
            // Hide all forms
            document.querySelectorAll('.complaint-form').forEach(form => {
                form.style.display = 'none';
            });
            document.getElementById('success-message').style.display = 'none';
            
            // Show type selector
            document.getElementById('type-selector').style.display = 'block';
            currentForm = null;
            
            // Reset forms
            document.querySelectorAll('form').forEach(form => form.reset());
            document.querySelectorAll('.submit-btn').forEach(btn => {
                btn.classList.remove('active');
            });
        }
        
        // Close dropdown when clicking outside
        window.onclick = function(event) {
            if (!event.target.matches('.dropdown-btn')) {
                const dropdowns = document.getElementsByClassName("dropdown-content");
                for (let i = 0; i < dropdowns.length; i++) {
                    const openDropdown = dropdowns[i];
                    if (openDropdown.style.display === 'block') {
                        openDropdown.style.display = 'none';
                    }
                }
            }
        }
        
        // Form validation and submit button activation
        document.addEventListener('DOMContentLoaded', function() {
            // Add event listeners to all forms
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                const inputs = form.querySelectorAll('input, select, textarea');
                const submitBtn = form.querySelector('.submit-btn');
                
                inputs.forEach(input => {
                    input.addEventListener('input', function() {
                        checkFormCompletion(form, submitBtn);
                    });
                });
            });
            
            // Check URL parameters for success/error messages
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('success') === '1') {
                document.getElementById('type-selector').style.display = 'none';
                document.getElementById('success-message').style.display = 'block';
            }
            if (urlParams.get('error') === '1') {
                showMessage('There was an error submitting your complaint. Please try again.', 'error');
            }
        });
        
        function checkFormCompletion(form, submitBtn) {
            const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
            let allFilled = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    allFilled = false;
                }
            });
            
            if (allFilled) {
                submitBtn.classList.add('active');
            } else {
                submitBtn.classList.remove('active');
            }
        }
        
        function showMessage(message, type) {
            const messageDiv = document.getElementById('message');
            messageDiv.textContent = message;
            messageDiv.className = 'message ' + type;
            messageDiv.style.display = 'block';
            
            setTimeout(function() {
                messageDiv.style.display = 'none';
            }, 5000);
        }
    </script>
</body>
</html>