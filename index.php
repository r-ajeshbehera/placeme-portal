<?php
session_start();
require_once "functions.php";
$page_title = "Home";
include_once "header.php";
?>

<div class="container">
    <div class="hero">
        <div>
            <h1>Your campus placements, in one place.</h1>
            <p>PlaceMe is the placement portal of our university. Students can see every placement drive,
               check if they are eligible, apply in one click and follow their result round by round.
               The placement cell can post drives, update status and send announcements.</p>
            <p>
                <a href="register.php" class="btn">Sign Up as Student</a>
                <a href="login.php" class="btn btn-outline">Sign In</a>
            </p>
        </div>
        <div>
            <img src="images/hero.svg" alt="placement drives">
        </div>
    </div>

    <h2>How it works</h2>
    <div class="steps">
        <div class="card step">
            <div class="no">1</div>
            <h3>Register</h3>
            <p class="muted">Create your account with your name, branch and CGPA.</p>
        </div>
        <div class="card step">
            <div class="no">2</div>
            <h3>Complete Profile</h3>
            <p class="muted">Add your photo, resume and education details.</p>
        </div>
        <div class="card step">
            <div class="no">3</div>
            <h3>Apply to Drives</h3>
            <p class="muted">See drives you are eligible for and apply before the last date.</p>
        </div>
        <div class="card step">
            <div class="no">4</div>
            <h3>Track Status</h3>
            <p class="muted">Follow every round - aptitude, technical and HR - till selection.</p>
        </div>
    </div>
</div>

<div class="about" id="about">
    <div class="container">
        <h2>About PlaceMe</h2>
        <p>PlaceMe was made as a mini project for the Web Application Development course (MCA, Silicon University).
           Before this, drive details were shared in WhatsApp groups and Excel sheets, and students missed
           deadlines or did not know their result. PlaceMe keeps everything at one place: companies, drives,
           eligibility, applications, round-wise status and announcements from the placement cell.</p>
    </div>
</div>

<?php include_once "footer.php"; ?>
