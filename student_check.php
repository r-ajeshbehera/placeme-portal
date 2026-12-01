<?php
if (!isset($_SESSION['id']) || $_SESSION['role'] != "student") {
    header("location:login.php");
    exit();
}
?>
