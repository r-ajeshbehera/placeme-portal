<?php
if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("location:login.php");
    exit();
}
?>
