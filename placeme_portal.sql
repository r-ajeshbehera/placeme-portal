-- PlaceMe Portal database
CREATE DATABASE IF NOT EXISTS placeme_portal;
USE placeme_portal;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mobile VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'student',
    branch VARCHAR(50) DEFAULT '',
    cgpa DECIMAL(4,2) DEFAULT 0,
    passing_year INT DEFAULT NULL,
    photo VARCHAR(255) DEFAULT '',
    resume VARCHAR(255) DEFAULT '',
    tenth VARCHAR(255) DEFAULT '',
    twelfth VARCHAR(255) DEFAULT '',
    graduation VARCHAR(255) DEFAULT '',
    address VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE companies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    website VARCHAR(255) DEFAULT '',
    location VARCHAR(100) DEFAULT '',
    about TEXT
);

CREATE TABLE drives (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    job_role VARCHAR(100) NOT NULL,
    package_lpa DECIMAL(5,2) NOT NULL,
    description TEXT,
    min_cgpa DECIMAL(4,2) NOT NULL DEFAULT 0,
    branches VARCHAR(255) DEFAULT '',
    eligibility TEXT,
    stages TEXT,
    apply_link VARCHAR(255) DEFAULT '',
    last_date DATE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Ongoing',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    drive_id INT NOT NULL,
    student_id INT NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'Applied',
    applied_on DATE NOT NULL,
    UNIQUE (drive_id, student_id),
    FOREIGN KEY (drive_id) REFERENCES drives(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    drive_id INT DEFAULT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    target VARCHAR(20) NOT NULL DEFAULT 'all',
    branch VARCHAR(50) DEFAULT '',
    sent_to VARCHAR(100) DEFAULT 'All students',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (drive_id) REFERENCES drives(id) ON DELETE CASCADE
);

CREATE TABLE announcement_students (
    announcement_id INT NOT NULL,
    student_id INT NOT NULL,
    PRIMARY KEY (announcement_id, student_id),
    FOREIGN KEY (announcement_id) REFERENCES announcements(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);

-- admin login: admin@placeme.com / admin123   student password: 12345
INSERT INTO users (name, email, mobile, password, role, branch, cgpa, passing_year, tenth, twelfth, graduation, address) VALUES
('Placement Cell', 'admin@placeme.com', '9437000000', '$2y$10$aieKC4bz.qQKBUtwI6t.sewXWtSePNPs4IzI17wb8AelDzovFlhim', 'admin', '', 0, NULL, '', '', '', 'Silicon University, Bhubaneswar'),
('Rajesh Behera', 'rajesh@gmail.com', '9437000001', '$2y$10$guaeHw3DeOY3SafvVU3OPufQurkNSCSY7GzRlQRglAqJFcpp7eX..', 'student', 'MCA', 7.28, 2027, 'BSE Odisha, 2020, 83.33%', 'CHSE Odisha, 2022, 73.17%', 'B.Sc. (Hons.) Computer Science, 2025, CGPA 7.61', 'Patia, Bhubaneswar'),
('Anshuman Sahoo', 'anshuman@gmail.com', '9437000002', '$2y$10$guaeHw3DeOY3SafvVU3OPufQurkNSCSY7GzRlQRglAqJFcpp7eX..', 'student', 'MCA', 8.10, 2027, '', '', '', 'Bhubaneswar'),
('Rakesh Kumar Nayak', 'rakesh@gmail.com', '9437000003', '$2y$10$guaeHw3DeOY3SafvVU3OPufQurkNSCSY7GzRlQRglAqJFcpp7eX..', 'student', 'MCA', 6.40, 2027, '', '', '', 'Cuttack'),
('Priya Das', 'priya@gmail.com', '9437000004', '$2y$10$guaeHw3DeOY3SafvVU3OPufQurkNSCSY7GzRlQRglAqJFcpp7eX..', 'student', 'B.Tech CSE', 8.75, 2027, '', '', '', 'Puri'),
('Sneha Mishra', 'sneha@gmail.com', '9437000005', '$2y$10$guaeHw3DeOY3SafvVU3OPufQurkNSCSY7GzRlQRglAqJFcpp7eX..', 'student', 'B.Tech ECE', 7.90, 2027, '', '', '', 'Berhampur');

INSERT INTO companies (name, website, location, about) VALUES
('TCS', 'https://www.tcs.com', 'Bhubaneswar', 'Tata Consultancy Services is an IT services and consulting company.'),
('Infosys', 'https://www.infosys.com', 'Bhubaneswar', 'Infosys is a global leader in digital services and consulting.'),
('Wipro', 'https://www.wipro.com', 'Bengaluru', 'Wipro is a technology services and consulting company.'),
('Mindfire Solutions', 'https://www.mindfiresolutions.com', 'Bhubaneswar', 'Software development company based in Bhubaneswar.');

INSERT INTO drives (company_id, job_role, package_lpa, description, min_cgpa, branches, eligibility, stages, apply_link, last_date, status) VALUES
(1, 'Assistant System Engineer', 3.60, 'Work on software development and support projects for TCS clients. Training will be given after joining.', 6.00, 'MCA, B.Tech CSE, B.Tech IT', 'MCA / B.Tech (CSE, IT) 2027 batch, minimum 6.0 CGPA, no active backlog.', 'Online Aptitude Test\nTechnical Interview\nHR Interview', 'https://www.tcs.com/careers', '2026-12-31', 'Ongoing'),
(2, 'Systems Engineer', 3.60, 'Develop and test applications using Java and SQL. Candidates will join the Mysore training centre first.', 6.50, '', 'All branches, 2027 batch, minimum 6.5 CGPA.', 'Aptitude Test\nTechnical Interview\nHR Interview', 'https://www.infosys.com/careers', '2026-12-25', 'Ongoing'),
(4, 'Junior Software Developer', 4.50, 'Build web applications with PHP, Java and MySQL for international clients.', 7.00, 'MCA, B.Tech CSE', 'MCA / B.Tech CSE, minimum 7.0 CGPA, good knowledge of OOP and SQL.', 'Coding Test\nTechnical Interview\nHR Interview', 'https://www.mindfiresolutions.com/careers', '2026-12-20', 'Ongoing'),
(3, 'Project Engineer', 3.50, 'Work on application development and maintenance projects.', 6.00, '', 'All branches, 2026 batch, minimum 6.0 CGPA.', 'Online Test\nTechnical Interview\nHR Interview', 'https://careers.wipro.com', '2026-10-30', 'Completed');

-- old completed drive with results
INSERT INTO applications (drive_id, student_id, status, applied_on) VALUES
(4, 2, 'Rejected in Technical Round', '2026-10-20'),
(4, 3, 'Selected', '2026-10-21'),
(4, 5, 'Selected', '2026-10-21');
