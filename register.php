<?php
session_start();
require_once "config.php";
require_once "functions.php";
$msg = "";
$error = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = trim($_POST['name']);
    $mobile   = trim($_POST['mobile']);
    $email    = trim($_POST['email']);
    $branch   = $_POST['branch'];
    $cgpa     = $_POST['cgpa'];
    $password = $_POST['password'];

    if (!preg_match('/^[6-9][0-9]{9}$/', $mobile)) {
        $msg = "Mobile number must be 10 digits.";
        $error = true;
    } else if (!preg_match('/^[a-zA-Z0-9._]+@gmail\.com$/', $email)) {
        $msg = "Please enter a valid Gmail ID.";
        $error = true;
    } else if (!in_array($branch, $BRANCHES)) {
        $msg = "Please select your branch.";
        $error = true;
    } else if (strlen($password) < 5) {
        $msg = "Password must have at least 5 characters.";
        $error = true;
    } else if ($cgpa < 0 || $cgpa > 10) {
        $msg = "CGPA must be between 0 and 10.";
        $error = true;
    } else {
        try {
            $conn = get_connection();
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ps = $conn->prepare("INSERT INTO users(name, email, mobile, password, role, branch, cgpa) VALUES(?,?,?,?,'student',?,?)");
            $ps->bind_param("sssssd", $name, $email, $mobile, $hash, $branch, $cgpa);
            $ps->execute();
            $conn->close();
            $msg = "Account created. You can sign in now.";
        } catch (mysqli_sql_exception $se) {
            $error = true;
            if ($se->getCode() == 1062) {
                $msg = "This email is already registered.";
            } else {
                $msg = "DB Error: " . $se->getMessage();
            }
        }
    }
}
$page_title = "Sign Up";
$back = "index.php";
include_once "header.php";
?>

<main>
    <div class="container">
        <div class="card form-box">
            <h2 class="page-title">Student Sign Up</h2>
            <?php if ($msg != "") { ?>
                <div class="msg <?php echo $error ? 'error' : 'success'; ?>"><?php echo $msg; ?></div>
            <?php } ?>
            <form action="register.php" method="post" class="check-form" novalidate>
                <label>Full Name</label>
                <input type="text" name="name" class="input" required>

                <label>Mobile No.</label>
                <input type="text" name="mobile" class="input" maxlength="10" data-rule="mobile" required>

                <label>Gmail ID</label>
                <input type="email" name="email" class="input" placeholder="example@gmail.com" data-rule="gmail" required>

                <div class="row-2">
                    <div>
                        <label>Branch</label>
                        <select name="branch" class="input" required>
                            <option value="">Select</option>
                            <?php foreach ($BRANCHES as $b) { ?>
                                <option><?php echo $b; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div>
                        <label>CGPA</label>
                        <input type="number" name="cgpa" step="0.01" min="0" max="10" class="input" data-rule="cgpa" required>
                    </div>
                </div>

                <label>Password</label>
                <input type="password" name="password" class="input" minlength="5" data-rule="password" required>

                <input type="submit" class="btn" value="Create Account">
                <p class="muted">Already registered? <a href="login.php">Sign in</a></p>
            </form>
        </div>
    </div>
</main>

<?php include_once "footer.php"; ?>
