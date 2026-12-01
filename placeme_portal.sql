-- PlaceMe Portal database
CREATE DATABASE IF NOT EXISTS placeme_portal;
USE placeme_portal;

-- drop old tables (child tables first)
DROP TABLE IF EXISTS announcement_students;
DROP TABLE IF EXISTS announcements;
DROP TABLE IF EXISTS applications;
DROP TABLE IF EXISTS drives;
DROP TABLE IF EXISTS companies;
DROP TABLE IF EXISTS users;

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

-- PlaceMe demo data
-- 1 admin, 20 students, 9 companies, 10 drives, 48 applications, 6 announcements
-- admin: admin@placeme.com / admin123, students: name@gmail.com / 12345

USE placeme_portal;

-- remove all old data (child tables first) and reset ids
DELETE FROM announcement_students;
DELETE FROM announcements;
DELETE FROM applications;
DELETE FROM drives;
DELETE FROM companies;
DELETE FROM users;
ALTER TABLE announcements AUTO_INCREMENT = 1;
ALTER TABLE applications AUTO_INCREMENT = 1;
ALTER TABLE drives AUTO_INCREMENT = 1;
ALTER TABLE companies AUTO_INCREMENT = 1;
ALTER TABLE users AUTO_INCREMENT = 1;

-- users (id 1 = admin, 2 to 21 = students)
INSERT INTO users (id, name, email, mobile, password, role, branch, cgpa, passing_year, tenth, twelfth, graduation, address) VALUES
(1, 'Placement Cell', 'admin@placeme.com', '9437000000', '$2y$10$Xg8n6/D0KRIvFQFxtZL9j.ioJ/7YXHH9iGRT6wOugNzknLZwl6s.O', 'admin', '', 0, NULL, '', '', '', 'Silicon University, Bhubaneswar'),
(2, 'Rajesh Behera', 'rajesh@gmail.com', '9437000001', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'MCA', 7.28, 2027, 'BSE Odisha, 2020, 83.33%', 'CHSE Odisha, 2022, 73.17%', 'B.Sc. (Hons.) Computer Science, 2025, CGPA 7.61', 'Patia, Bhubaneswar'),
(3, 'Anshuman Sahoo', 'anshuman@gmail.com', '9437000002', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'MCA', 8.10, 2027, 'BSE Odisha, 2020, 88.50%', 'CHSE Odisha, 2022, 81.00%', 'BCA, 2025, CGPA 8.20', 'Jaydev Vihar, Bhubaneswar'),
(4, 'Rakesh Kumar Nayak', 'rakesh@gmail.com', '9437000003', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'MCA', 6.40, 2027, 'BSE Odisha, 2020, 72.00%', 'CHSE Odisha, 2022, 65.50%', 'B.Sc. Physics, 2025, CGPA 6.80', 'Cuttack'),
(5, 'Priya Das', 'priya@gmail.com', '9437000004', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'B.Tech CSE', 8.75, 2027, 'CBSE, 2021, 92.40%', 'CBSE, 2023, 89.20%', '', 'Puri'),
(6, 'Sneha Mishra', 'sneha@gmail.com', '9437000005', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'B.Tech ECE', 7.90, 2027, 'BSE Odisha, 2021, 86.00%', 'CHSE Odisha, 2023, 80.40%', '', 'Berhampur'),
(7, 'Amit Kumar Sahu', 'amit@gmail.com', '9437000006', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'MCA', 6.20, 2027, 'BSE Odisha, 2020, 70.10%', 'CHSE Odisha, 2022, 62.00%', 'B.Com, 2025, 64%', 'Khordha'),
(8, 'Subhashree Panda', 'subhashree@gmail.com', '9437000007', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'B.Tech CSE', 9.10, 2027, 'CBSE, 2021, 95.20%', 'CBSE, 2023, 93.00%', '', 'Saheed Nagar, Bhubaneswar'),
(9, 'Debasis Mohanty', 'debasis@gmail.com', '9437000008', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'B.Tech IT', 7.45, 2027, 'BSE Odisha, 2021, 84.00%', 'CHSE Odisha, 2023, 76.50%', '', 'Balasore'),
(10, 'Ankita Pradhan', 'ankita@gmail.com', '9437000009', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'BCA', 8.30, 2027, 'BSE Odisha, 2021, 87.00%', 'CHSE Odisha, 2023, 82.00%', '', 'Sambalpur'),
(11, 'Soumya Ranjan Swain', 'soumya@gmail.com', '9437000010', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'B.Tech EEE', 6.85, 2027, 'BSE Odisha, 2021, 78.00%', 'CHSE Odisha, 2023, 70.00%', '', 'Jajpur'),
(12, 'Pooja Rath', 'pooja@gmail.com', '9437000011', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'MBA', 7.60, 2027, 'CBSE, 2019, 85.00%', 'CBSE, 2021, 83.00%', 'BBA, 2024, CGPA 7.9', 'Nayapalli, Bhubaneswar'),
(13, 'Abhishek Jena', 'abhishek@gmail.com', '9437000012', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'B.Tech CSE', 5.90, 2027, 'BSE Odisha, 2021, 68.00%', 'CHSE Odisha, 2023, 60.00%', '', 'Kendrapara'),
(14, 'Smruti Rekha Behera', 'smruti@gmail.com', '9437000013', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'MCA', 8.55, 2027, 'BSE Odisha, 2020, 90.00%', 'CHSE Odisha, 2022, 84.00%', 'B.Sc. Computer Science, 2025, CGPA 8.70', 'Rourkela'),
(15, 'Sanjay Kumar Patra', 'sanjay@gmail.com', '9437000014', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'B.Tech ECE', 6.10, 2027, 'BSE Odisha, 2021, 71.00%', 'CHSE Odisha, 2023, 63.00%', '', 'Angul'),
(16, 'Lipsa Mahapatra', 'lipsa@gmail.com', '9437000015', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'B.Tech IT', 8.05, 2027, 'CBSE, 2021, 89.00%', 'CBSE, 2023, 85.00%', '', 'Patia, Bhubaneswar'),
(17, 'Biswajit Dash', 'biswajit@gmail.com', '9437000016', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'MCA', 7.05, 2027, 'BSE Odisha, 2020, 79.00%', 'CHSE Odisha, 2022, 71.00%', 'BCA, 2025, CGPA 7.30', 'Dhenkanal'),
(18, 'Ritika Sahu', 'ritika@gmail.com', '9437000017', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'BCA', 6.95, 2027, 'BSE Odisha, 2021, 80.00%', 'CHSE Odisha, 2023, 74.00%', '', 'Bhadrak'),
(19, 'Satyajit Nayak', 'satyajit@gmail.com', '9437000018', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'B.Tech CSE', 7.70, 2027, 'BSE Odisha, 2021, 85.00%', 'CHSE Odisha, 2023, 79.00%', '', 'Balangir'),
(20, 'Ipsita Mishra', 'ipsita@gmail.com', '9437000019', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'MBA', 8.40, 2027, 'CBSE, 2019, 91.00%', 'CBSE, 2021, 88.00%', 'BBA, 2024, CGPA 8.5', 'Cuttack'),
(21, 'Manas Ranjan Barik', 'manas@gmail.com', '9437000020', '$2y$10$.k4aOs2amrnX4tefBRtmze8UgbOhPO5DCEnJtf6slJvsvTsMHSgQO', 'student', 'B.Tech EEE', 7.15, 2027, 'BSE Odisha, 2021, 82.00%', 'CHSE Odisha, 2023, 75.00%', '', 'Baripada');

-- companies
INSERT INTO companies (id, name, website, location, about) VALUES
(1, 'TCS', 'https://www.tcs.com', 'Bhubaneswar', 'Tata Consultancy Services is an IT services, consulting and business solutions company.'),
(2, 'Infosys', 'https://www.infosys.com', 'Bhubaneswar', 'Infosys is a global leader in next-generation digital services and consulting.'),
(3, 'Wipro', 'https://www.wipro.com', 'Bengaluru', 'Wipro is a technology services and consulting company.'),
(4, 'Accenture', 'https://www.accenture.com', 'Bhubaneswar', 'Accenture is a global professional services company.'),
(5, 'Capgemini', 'https://www.capgemini.com', 'Mumbai', 'Capgemini is a global leader in technology and engineering services.'),
(6, 'Cognizant', 'https://www.cognizant.com', 'Chennai', 'Cognizant is an IT services and consulting company.'),
(7, 'Mindfire Solutions', 'https://www.mindfiresolutions.com', 'Bhubaneswar', 'Software development company based in Bhubaneswar.'),
(8, 'Deloitte', 'https://www2.deloitte.com/in', 'Hyderabad', 'Deloitte provides audit, consulting and advisory services.'),
(9, 'HCLTech', 'https://www.hcltech.com', 'Noida', 'HCLTech is a global technology company.');

-- drives (8 ongoing, 2 completed)
INSERT INTO drives (id, company_id, job_role, package_lpa, description, min_cgpa, branches, eligibility, stages, apply_link, last_date, status, created_at) VALUES
(1, 1, 'Assistant System Engineer', 3.60, 'Work on software development and support projects for TCS clients. Training at TCS Initial Learning Program after joining.', 6.00, 'MCA, B.Tech CSE, B.Tech IT, B.Tech ECE', 'MCA / B.Tech (CSE, IT, ECE) 2027 batch, minimum 6.0 CGPA, no active backlog.', 'Online Aptitude Test\nTechnical Interview\nHR Interview', 'https://www.tcs.com/careers', '2026-12-20', 'Ongoing', '2026-11-18 10:00:00'),
(2, 2, 'Systems Engineer', 3.60, 'Develop and test applications using Java and SQL. Training at Infosys Mysore campus.', 6.50, '', 'All branches, 2027 batch, minimum 6.5 CGPA.', 'Aptitude Test\nTechnical Interview\nHR Interview', 'https://www.infosys.com/careers', '2026-12-15', 'Ongoing', '2026-11-20 10:00:00'),
(3, 7, 'Junior Software Developer', 4.50, 'Build web applications with PHP, Java and MySQL for international clients.', 7.00, 'MCA, B.Tech CSE', 'MCA / B.Tech CSE, minimum 7.0 CGPA, good OOP and SQL knowledge.', 'Coding Test\nTechnical Interview\nHR Interview', 'https://www.mindfiresolutions.com/careers', '2026-12-12', 'Ongoing', '2026-11-22 10:00:00'),
(4, 4, 'Associate Software Engineer', 4.60, 'Work on application development, testing and cloud projects for global clients.', 6.50, '', 'All branches, 2027 batch, minimum 6.5 CGPA, good communication skills.', 'Cognitive and Technical Assessment\nCoding Round\nCommunication Test\nHR Interview', 'https://www.accenture.com/in-en/careers', '2026-12-28', 'Ongoing', '2026-11-25 10:00:00'),
(5, 5, 'Analyst', 4.25, 'Work as a software analyst on Java and cloud projects. Two months training after joining.', 6.50, 'MCA, B.Tech CSE, B.Tech IT', 'MCA / B.Tech (CSE, IT) 2027 batch, minimum 6.5 CGPA, no backlog.', 'Game-based Aptitude\nTechnical Interview\nHR Interview', 'https://www.capgemini.com/careers', '2027-01-10', 'Ongoing', '2026-11-27 10:00:00'),
(6, 6, 'Programmer Analyst Trainee', 4.00, 'Join as a trainee and work on software development and maintenance.', 6.00, '', 'All branches, 2027 batch, minimum 6.0 CGPA.', 'Online Aptitude Test\nTechnical Interview\nHR Interview', 'https://careers.cognizant.com', '2027-01-05', 'Ongoing', '2026-11-28 10:00:00'),
(7, 8, 'Business Analyst', 6.50, 'Analyse business needs, prepare reports and work with clients in consulting projects.', 7.50, 'MBA, MCA', 'MBA / MCA 2027 batch, minimum 7.5 CGPA, strong analytical skills.', 'Aptitude Test\nGroup Discussion\nPartner Interview', 'https://www2.deloitte.com/in/en/careers.html', '2026-12-18', 'Ongoing', '2026-11-29 10:00:00'),
(8, 3, 'Project Engineer', 3.50, 'Work on application development and maintenance projects.', 6.00, '', 'All branches, 2026-27 batch, minimum 6.0 CGPA.', 'Online Test\nTechnical Interview\nHR Interview', 'https://careers.wipro.com', '2026-10-30', 'Completed', '2026-10-10 10:00:00'),
(9, 1, 'TCS Digital - Software Engineer', 7.00, 'Work on digital technologies like cloud, AI and full stack development.', 8.00, 'MCA, B.Tech CSE', 'MCA / B.Tech CSE, minimum 8.0 CGPA, strong coding skills.', 'Advanced Coding Test\nTechnical Interview\nHR Interview', 'https://www.tcs.com/careers', '2026-11-15', 'Completed', '2026-10-25 10:00:00'),
(10, 9, 'Graduate Engineer Trainee', 4.20, 'Work on hardware, networking and embedded projects.', 6.00, 'B.Tech ECE, B.Tech EEE', 'B.Tech (ECE, EEE) 2027 batch, minimum 6.0 CGPA.', 'Online Aptitude Test\nTechnical Interview\nHR Interview', 'https://www.hcltech.com/careers', '2026-12-24', 'Ongoing', '2026-11-30 10:00:00');

-- applications (all rounds: applied, cleared, rejected, selected)
INSERT INTO applications (drive_id, student_id, status, applied_on) VALUES
(1, 2, 'HR Interview Ongoing', '2026-11-19'),
(1, 3, 'Technical Round Cleared', '2026-11-19'),
(1, 4, 'Rejected in Aptitude Round', '2026-11-20'),
(1, 5, 'HR Interview Ongoing', '2026-11-19'),
(1, 6, 'Aptitude Round Cleared', '2026-11-20'),
(1, 9, 'Rejected in Technical Round', '2026-11-21'),
(1, 14, 'Selected', '2026-11-19'),
(1, 15, 'Applied', '2026-11-22'),
(1, 17, 'Aptitude Round Cleared', '2026-11-21'),
(1, 19, 'Technical Round Cleared', '2026-11-20'),
(2, 2, 'Aptitude Round Cleared', '2026-11-21'),
(2, 5, 'Aptitude Round Cleared', '2026-11-21'),
(2, 8, 'Technical Round Cleared', '2026-11-21'),
(2, 10, 'Applied', '2026-11-23'),
(2, 12, 'Applied', '2026-11-24'),
(2, 16, 'Rejected in Aptitude Round', '2026-11-22'),
(2, 21, 'Applied', '2026-11-25'),
(2, 18, 'Applied', '2026-11-25'),
(3, 2, 'Applied', '2026-11-24'),
(3, 3, 'Applied', '2026-11-23'),
(3, 8, 'Applied', '2026-11-23'),
(3, 14, 'Applied', '2026-11-24'),
(3, 19, 'Applied', '2026-11-25'),
(4, 5, 'Applied', '2026-11-26'),
(4, 6, 'Applied', '2026-11-26'),
(4, 11, 'Applied', '2026-11-27'),
(4, 20, 'Applied', '2026-11-27'),
(5, 3, 'Applied', '2026-11-28'),
(5, 16, 'Applied', '2026-11-28'),
(6, 7, 'Applied', '2026-11-29'),
(6, 10, 'Applied', '2026-11-29'),
(7, 12, 'Applied', '2026-11-30'),
(7, 14, 'Applied', '2026-11-30'),
(7, 20, 'Applied', '2026-11-30'),
(8, 2, 'Rejected in Technical Round', '2026-10-15'),
(8, 3, 'Selected', '2026-10-15'),
(8, 6, 'Selected', '2026-10-16'),
(8, 11, 'Rejected in Aptitude Round', '2026-10-16'),
(8, 17, 'Rejected in HR Round', '2026-10-17'),
(8, 18, 'Selected', '2026-10-17'),
(8, 21, 'Rejected in Technical Round', '2026-10-18'),
(9, 3, 'Rejected in Technical Round', '2026-10-28'),
(9, 5, 'Selected', '2026-10-27'),
(9, 8, 'Selected', '2026-10-27'),
(9, 14, 'Rejected in HR Round', '2026-10-28'),
(10, 6, 'Applied', '2026-12-01'),
(10, 15, 'Applied', '2026-12-01'),
(10, 21, 'Aptitude Round Cleared', '2026-12-01');

-- announcements (2 general, 4 drive-wise)
INSERT INTO announcements (id, drive_id, title, message, target, branch, sent_to, created_at) VALUES
(1, NULL, 'Resume Writing Workshop', 'Resume writing workshop for all final year students on 3 Dec 2026, 11 AM in the Main Auditorium. Bring a printed copy of your current resume.', 'all', '', 'All students', '2026-11-26 09:30:00'),
(2, NULL, 'MCA Placement Orientation', 'Placement orientation for MCA students on 2 Dec 2026, 2 PM in Room 204. Attendance is compulsory.', 'branch', 'MCA', 'MCA branch', '2026-11-27 11:00:00'),
(3, 1, 'TCS Aptitude Result Declared', 'The TCS aptitude test result is out. Please check your status on this drive page.', 'drive', '', 'All applicants of this drive', '2026-11-28 16:00:00'),
(4, 1, 'TCS HR Interview Schedule', 'HR interview on 5 Dec 2026, 10 AM in the Seminar Hall. Bring two copies of your resume and your college ID card.', 'status', '', 'Applicants with status: HR Interview Ongoing', '2026-11-30 12:00:00'),
(5, 2, 'Infosys Technical Interview', 'Your Infosys technical interview is on 4 Dec 2026, 9:30 AM (online). The link will be shared by email.', 'students', '', '3 selected student(s)', '2026-11-30 15:00:00'),
(6, 7, 'Deloitte Pre-placement Talk', 'Deloitte pre-placement talk for MBA students on 3 Dec 2026, 3 PM in Conference Room 1.', 'branch', 'MBA', 'MBA branch', '2026-12-01 09:00:00');

-- who receives the targeted announcements
INSERT INTO announcement_students (announcement_id, student_id) SELECT 3, student_id FROM applications WHERE drive_id = 1;
INSERT INTO announcement_students (announcement_id, student_id) SELECT 4, student_id FROM applications WHERE drive_id = 1 AND status = 'HR Interview Ongoing';
INSERT INTO announcement_students (announcement_id, student_id) VALUES (5, 2), (5, 5), (5, 8);
