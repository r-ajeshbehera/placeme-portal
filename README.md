# PlaceMe - Campus Placement Portal

A web-based placement portal for a university, made as the mini project for **Web Application Development (CS6002)**, MCA 3rd Semester, Silicon University, Bhubaneswar (2026-27).

Students can see every placement drive, check if they are eligible, apply in one click and follow their result round by round. The placement cell (admin) can post companies and drives, move many students to the next round at once, export applicant lists to Excel and send targeted announcements.

![Student dashboard](screenshots/05_student_dash.png)

## Features

**Student**
- Sign up with full name, mobile, Gmail ID, branch, CGPA and password (with form validation)
- Dashboard with 4 clickable boxes - All, Eligible, Applied and Rejected drives
- Drive page with job description, eligibility, selection stages, company website and apply link
- Automatic eligibility check (minimum CGPA and allowed branches) before applying
- Round-wise status tracking (Applied, Aptitude, Technical, HR, Selected / Rejected)
- Notice board and drive-wise announcements
- Profile with photo, resume (PDF), year of passing, 10th, 12th, graduation and address

**Admin (Placement Cell)**
- Dashboard with Students, Companies, Ongoing and Completed drive counts
- Add / edit / delete companies and drives (a new company can be added from the drive form)
- Manage drive: bulk status update, add registered students, export applicants to Excel (CSV)
- Announcements to all students, one branch, selected students, all applicants of a drive or applicants in one round

## Tech Stack

| Layer | Technology |
|---|---|
| Front end | HTML5, CSS3, JavaScript |
| Back end | PHP 8 (sessions, file upload, CSV export) |
| Database | MySQL / MariaDB with mysqli prepared statements |
| Server | XAMPP (Apache + MySQL) |

Security: passwords stored with `password_hash()`, all queries use prepared statements, output escaped with `htmlspecialchars()`, role check on every page.

## Run Locally

1. Install XAMPP and start **Apache** and **MySQL**.
2. Copy this folder into `C:\xampp\htdocs\`.
3. Open `http://localhost/phpmyadmin` -> **Import** -> choose `placeme_portal.sql` -> **Go**.
4. Open `http://localhost/placeme-portal/`.

| Role | Email | Password |
|---|---|---|
| Admin | admin@placeme.com | admin123 |
| Student | rajesh@gmail.com | 12345 |

Demo data: 20 students, 9 companies, 10 drives, 48 applications in every round and 6 announcements. Import `demo_data.sql` any time to reset the data.

## Project Structure

```
index.php, register.php, login.php, logout.php      landing page and authentication
student_dashboard.php, drive_view.php, profile.php  student pages
admin_dashboard.php, companies.php, company_form.php,
drive_form.php, drive_manage.php, students.php,
announcements.php, export.php                       admin pages
config.php, functions.php, header.php, footer.php   common files
student_check.php, admin_check.php                  session and role check
style.css, script.js                                design and client-side scripts
placeme_portal.sql, demo_data.sql, update_v2.sql    database
docs/                                               project report, presentation, diagrams
screenshots/                                        screenshots of every page
```

## Database

Six tables: `users`, `companies`, `drives`, `applications`, `announcements`, `announcement_students`.

![Database design](docs/dbdesign.png)

## Screenshots

| Landing page | Admin dashboard |
|---|---|
| ![](screenshots/01_home.png) | ![](screenshots/13_admin_dash.png) |
| **Drive details and status** | **Manage drive** |
| ![](screenshots/09_drive_status.png) | ![](screenshots/18_manage_applicants.png) |

## Team

| Name | Role |
|---|---|
| Rajesh Behera | Back end (PHP) and team lead |
| Anshuman Sahoo | Front end (HTML, CSS, JavaScript) |
| Rakesh Kumar Nayak | Database design (MySQL) |

Faculty: Surajit Das, Silicon University
