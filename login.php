<?php
session_start();
require_once "config.php";
require_once "functions.php";
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $email    = trim($_POST['email']);
        $password = $_POST['password'];
        $conn = get_connection();
        $ps = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $ps->bind_param("s", $email);
        $ps->execute();
        $user = $ps->get_result()->fetch_assoc();
        $conn->close();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['id']    = $user['id'];
            $_SESSION['name']  = $user['name'];
            $_SESSION['role']  = $user['role'];
            $_SESSION['photo'] = $user['photo'];
            if ($user['role'] == "admin") {
                header("location:admin_dashboard.php");
            } else {
                header("location:student_dashboard.php");
            }
            exit();
        } else {
            $msg = "Wrong email or password.";
        }
    } catch (mysqli_sql_exception $se) {
        $msg = "DB Error: " . $se->getMessage();
    }
}
$page_title = "Sign In";
$back = "index.php";
include_once "header.php";
?>

<main>
    <div class="container">
        <div class="card form-box">
            <h2 class="page-title">Sign In</h2>
            <?php if ($msg != "") { ?>
                <div class="msg error"><?php echo $msg; ?></div>
            <?php } ?>
            <form action="login.php" method="post" class="check-form" novalidate>
                <label>Email</label>
                <input type="email" name="email" class="input" data-rule="email" required>
                <label>Password</label>
                <input type="password" name="password" class="input" required>
                <input type="submit" class="btn" value="Sign In">
                <p class="muted">New student? <a href="register.php">Create an account</a></p>
            </form>
        </div>
    </div>
</main>

<?php include_once "footer.php"; ?>
