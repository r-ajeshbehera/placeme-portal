<?php
// $page_title and $back (link for the back button) can be set before including this file
$logged = isset($_SESSION['id']);
$role = $logged ? $_SESSION['role'] : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlaceMe<?php if (isset($page_title)) echo " - " . $page_title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
    <div class="container">
        <?php if (!$logged) { ?>
            <a href="index.php" class="brand"><img src="images/logo.svg" alt="logo"> PlaceMe</a>
            <div class="nav-links">
                <a href="index.php#about">About</a>
                <a href="login.php">Sign In</a>
                <a href="register.php" class="btn">Sign Up</a>
            </div>
        <?php } else { ?>
            <a href="<?php echo $role == 'admin' ? 'admin_dashboard.php' : 'student_dashboard.php'; ?>" class="brand">
                <img src="images/logo.svg" alt="logo"> PlaceMe
                <span class="welcome">Welcome, <?php echo e($_SESSION['name']); ?></span>
            </a>
            <div class="dropdown" id="profileDrop">
                <button class="dropdown-btn" type="button">
                    <?php echo avatar($_SESSION['name'], $_SESSION['photo']); ?>
                    <?php echo e($_SESSION['name']); ?> &#9662;
                </button>
                <div class="dropdown-menu">
                    <?php if ($role == "student") { ?>
                        <a href="student_dashboard.php">Dashboard</a>
                        <a href="profile.php">My Profile</a>
                    <?php } else { ?>
                        <a href="admin_dashboard.php">Dashboard</a>
                        <a href="students.php">Students</a>
                        <a href="companies.php">Companies</a>
                        <a href="announcements.php">Announcements</a>
                    <?php } ?>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
        <?php } ?>
    </div>
</nav>
<?php if (isset($back)) { ?>
<div class="container backbar">
    <a href="<?php echo $back; ?>" class="back-btn">&larr; Back</a>
</div>
<?php } ?>
