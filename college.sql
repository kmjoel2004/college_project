-- Create database
CREATE DATABASE IF NOT EXISTS college;
USE college;

-- Table for announcements
CREATE TABLE IF NOT EXISTS announcements (
    id INT PRIMARY KEY,
    content TEXT NOT NULL
);

-- Table for news and events
CREATE TABLE IF NOT EXISTS news_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    type ENUM('news', 'event') NOT NULL,
    date DATE NOT NULL,
    redirect_url VARCHAR(500),
    target_blank BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for faculty
CREATE TABLE IF NOT EXISTS faculty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    department VARCHAR(255) NOT NULL,
    designation VARCHAR(255) NOT NULL,
    qualification TEXT,
    email VARCHAR(255),
    phone VARCHAR(20),
    experience TEXT,
    specialization TEXT,
    publications TEXT,
    image_path VARCHAR(255),
    pdf_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for gallery images
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_path VARCHAR(255) NOT NULL,
    caption TEXT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS administrative_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    position VARCHAR(255) NOT NULL UNIQUE,
    name VARCHAR(255) NOT NULL,
    designation VARCHAR(255) NOT NULL,
    qualification TEXT,
    contact_number VARCHAR(50),
    intercom VARCHAR(50),
    email VARCHAR(255),
    image_path VARCHAR(255),
    message TEXT,
    resume_pdf_path VARCHAR(255)
    resume TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS admission_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    file_path VARCHAR(500),
    content_type ENUM('pdf', 'link', 'text') DEFAULT 'pdf',
    redirect_url VARCHAR(500),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS aicet_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    file_path VARCHAR(500),
    content_type ENUM('pdf', 'link', 'text') DEFAULT 'pdf',
    redirect_url VARCHAR(500),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create downloads table
CREATE TABLE IF NOT EXISTS downloads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    file_path VARCHAR(500) NOT NULL,
    file_size VARCHAR(50),
    file_type VARCHAR(50),
    academic_year VARCHAR(20),
    category VARCHAR(100),
    download_count INT DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS hostel_fees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    file_path VARCHAR(500) NOT NULL,
    file_size VARCHAR(50),
    academic_year VARCHAR(20) NOT NULL,
    is_active BOOLEAN DEFAULT 1,
    download_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Committee structure table
CREATE TABLE IF NOT EXISTS internal_committees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    committee_name VARCHAR(255) NOT NULL,
    description TEXT,
    academic_year VARCHAR(20),
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Committee members table
CREATE TABLE IF NOT EXISTS committee_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    committee_id INT,
    member_name VARCHAR(255) NOT NULL,
    designation VARCHAR(255) NOT NULL,
    department VARCHAR(255),
    member_type ENUM('presiding_officer', 'faculty', 'non_teaching', 'student') NOT NULL,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    FOREIGN KEY (committee_id) REFERENCES internal_committees(id) ON DELETE CASCADE
);

-- Insert sample data
INSERT INTO internal_committees (committee_name, description, academic_year) VALUES
('Internal Committee', 'Internal Committee for the Institution', '2024-2025');

INSERT INTO committee_members (committee_id, member_name, designation, department, member_type, display_order) VALUES
(1, 'Dr.A.UMAMAHESWARI', 'Assistant Professor/HOD/ECE', 'ECE', 'presiding_officer', 1),
(1, 'Dr.A.SENTHILKUMAR', 'Assistant Professor', 'Mechanical Engineering', 'faculty', 2),
(1, 'Dr.S.AYSWARYA LAKSHMI', 'Assistant Professor', 'CSE', 'faculty', 3),
(1, 'Mrs.P.MANJULA', 'PA-II Librarian', 'Library', 'non_teaching', 4),
(1, 'Mrs.P.JHONSI', 'PA-I ECE', 'ECE', 'non_teaching', 5),
(1, 'Mr.BHARATHIPRIYAN.N', 'Student', 'III ECE', 'student', 6),
(1, 'Ms.KAVIYA.M', 'Student', 'III EEE', 'student', 7),
(1, 'Mr.AKASH.V', 'Student', 'IV MECHANICAL', 'student', 8),
(1, 'Ms.DHIVYA.M', 'Student', 'IV CIVIL', 'student', 9);

CREATE TABLE mandatory_disclosures (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size VARCHAR(50),
    file_type VARCHAR(10) DEFAULT 'pdf',
    is_active BOOLEAN DEFAULT 1,
    download_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Grievance Redressal Committee table
CREATE TABLE IF NOT EXISTS grievance_committees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    committee_name VARCHAR(255) NOT NULL,
    description TEXT,
    academic_year VARCHAR(20),
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Grievance Committee members table
CREATE TABLE IF NOT EXISTS grievance_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    committee_id INT,
    member_name VARCHAR(255) NOT NULL,
    designation VARCHAR(255) NOT NULL,
    department VARCHAR(255),
    member_type ENUM('faculty', 'student') NOT NULL,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    FOREIGN KEY (committee_id) REFERENCES grievance_committees(id) ON DELETE CASCADE
);

-- Insert sample data
INSERT INTO grievance_committees (committee_name, description, academic_year) VALUES
('Grievance Redressal Committee', 'Committee for addressing student and staff grievances', '2024-2025');

INSERT INTO grievance_members (committee_id, member_name, designation, department, member_type, display_order) VALUES
(1, 'Dr.P.SURESH KUMAR', 'Professor / HOD', 'Civil Engineering', 'faculty', 1),
(1, 'Dr.V.SEENIVASAN', 'Associate Professor / HOD', 'Mathematics', 'faculty', 2),
(1, 'Dr.D.MURUGANANDAM', 'Assistant Professor / HOD', 'CSE', 'faculty', 3),
(1, 'Ms.VANITHA.V', 'Student', 'Final Year CSE', 'student', 4);

CREATE TABLE iqac_documents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size VARCHAR(50),
    file_type VARCHAR(10) DEFAULT 'pdf',
    is_active BOOLEAN DEFAULT 1,
    download_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE scst_committee (
    id INT PRIMARY KEY AUTO_INCREMENT,
    academic_year VARCHAR(20) NOT NULL,
    nodal_officer_name VARCHAR(255) NOT NULL,
    nodal_officer_designation VARCHAR(255) NOT NULL,
    nodal_officer_department VARCHAR(255) NOT NULL,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE scst_committee_members (
    id INT PRIMARY KEY AUTO_INCREMENT,
    committee_id INT,
    member_name VARCHAR(255) NOT NULL,
    member_designation VARCHAR(255) NOT NULL,
    member_department VARCHAR(255) NOT NULL,
    display_order INT DEFAULT 0,
    FOREIGN KEY (committee_id) REFERENCES scst_committee(id) ON DELETE CASCADE
);
CREATE TABLE innovation_cell (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size VARCHAR(50),
    file_type VARCHAR(10) DEFAULT 'pdf',
    is_active BOOLEAN DEFAULT 1,
    download_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE student_grievance_cell (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size VARCHAR(50),
    file_type VARCHAR(10) DEFAULT 'pdf',
    is_active BOOLEAN DEFAULT 1,
    download_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
CREATE TABLE anti_ragging_committee (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size VARCHAR(50),
    file_type VARCHAR(10) DEFAULT 'pdf',
    is_active BOOLEAN DEFAULT 1,
    download_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE hostel_documents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size VARCHAR(50),
    file_type VARCHAR(10) DEFAULT 'pdf',
    is_active BOOLEAN DEFAULT 1,
    download_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
CREATE TABLE hostel_administration (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hostel_type ENUM('boys', 'girls') NOT NULL,
    warden_name VARCHAR(255) NOT NULL,
    warden_qualification VARCHAR(255),
    capacity INT NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    email VARCHAR(255),
    location VARCHAR(500),
    academic_year VARCHAR(20) NOT NULL,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Departments table
CREATE TABLE departments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    dept_code VARCHAR(10) NOT NULL UNIQUE,
    dept_name VARCHAR(100) NOT NULL,
    description TEXT,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Faculty users table
CREATE TABLE faculty_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    faculty_name VARCHAR(100) NOT NULL,
    department_id INT,
    email VARCHAR(100),
    phone VARCHAR(20),
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id)
);

-- Student users table
CREATE TABLE student_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    roll_number VARCHAR(20) NOT NULL,
    department_id INT,
    semester INT,
    email VARCHAR(100),
    phone VARCHAR(20),
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id)
);

-- Study materials table
CREATE TABLE study_materials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    subject_code VARCHAR(20),
    subject_name VARCHAR(100),
    semester INT,
    department_id INT,
    faculty_id INT,
    file_path VARCHAR(500) NOT NULL,
    file_size VARCHAR(50),
    file_type VARCHAR(10),
    upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT 1,
    download_count INT DEFAULT 0,
    FOREIGN KEY (department_id) REFERENCES departments(id),
    FOREIGN KEY (faculty_id) REFERENCES faculty_users(id)
);

-- Insert default departments
INSERT INTO departments (dept_code, dept_name, description) VALUES
('CIVIL', 'Civil Engineering', 'Department of Civil Engineering'),
('CSE', 'Computer Science & Engineering', 'Department of Computer Science & Engineering'),
('EEE', 'Electrical & Electronics Engineering', 'Department of Electrical & Electronics Engineering'),
('ECE', 'Electronics & Communication Engineering', 'Department of Electronics & Communication Engineering'),
('MECH', 'Mechanical Engineering', 'Department of Mechanical Engineering'),
('SCIENCE', 'Science & Humanities', 'Department of Science and Humanities'),
('CSE_AIML', 'Computer Science & Engineering (AI & ML)', 'Department of Computer Science & Engineering (AI & ML)'),
('CIVIL_TAMIL', 'Civil Engineering (Tamil Medium)', 'Department of Civil Engineering (Tamil Medium)'),
('MECH_TAMIL', 'Mechanical Engineering (Tamil Medium)', 'Department of Mechanical Engineering (Tamil Medium)');

CREATE TABLE about_page (
    id INT PRIMARY KEY AUTO_INCREMENT,
    section_title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image_path VARCHAR(500),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default about content
INSERT INTO about_page (section_title, content, display_order) VALUES 
('About Our College', 'University College of Engineering Panruti (A Constituent College of Anna University, Chennai) has been established by the Government of Tamil Nadu in the year 2008 with five departments namely Civil Engineering, Computer Science and Engineering, Electronics and Communication Engineering, Electrical Electronics Engineering, Mechanical Engineering with an intake of 300 students.

This university campus, is a place for budding engineers to widen their technical knowledge through which they could enhance their innovative ideas by effectively accessing all available technical resources found inside the campus.

This campus provides a great support to technical education by bringing in a number of well experienced experts from various disciplines as staff members. Most of the staff members here, being doctoral holders in their relative fields, are packed with information so that the students thirst for research is easily quenched.', 1);