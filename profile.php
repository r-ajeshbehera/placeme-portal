<?php
session_start();
require_once "student_check.php";
require_once "config.php";
require_once "functions.php";

$sid = $_SESSION['id'];
$msg = "";
$error = false;

try {
    $conn = get_connection();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name         = trim($_POST['name']);
        $mobile       = trim($_POST['mobile']);
        $branch       = $_POST['branch'];
        $cgpa         = $_POST['cgpa'];
        $passing_year = $_POST['passing_year'];
        $tenth        = trim($_POST['tenth']);
        $twelfth      = trim($_POST['twelfth']);
        $graduation   = trim($_POST['graduation']);
        $address      = trim($_POST['address']);

        if (!preg_match('/^[6-9][0-9]{9}$/', $mobile) || $cgpa < 0 || $cgpa > 10) {
            $msg = "Check mobile number (10 digits) and CGPA (0 to 10).";
            $error = true;
        }
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$error) {
        $ps = $conn->prepare("UPDATE users SET name=?, mobile=?, branch=?, cgpa=?, passing_year=?,
                              tenth=?, twelfth=?, graduation=?, address=? WHERE id=?");
        $ps->bind_param("sssdissssi", $name, $mobile, $branch, $cgpa, $passing_year,
                        $tenth, $twelfth, $graduation, $address, $sid);
        $ps->execute();
        $_SESSION['name'] = $name;

        // photo upload (jpg / png only)
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ["jpg", "jpeg", "png"])) {
                $file = "student_" . $sid . "." . $ext;
                move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/photos/" . $file);
                $ps = $conn->prepare("UPDATE users SET photo=? WHERE id=?");
                $ps->bind_param("si", $file, $sid);
                $ps->execute();
                $_SESSION['photo'] = $file;
            } else {
                $msg = "Photo must be JPG or PNG. ";
                $error = true;
            }
        }

        // resume upload (pdf only)
        if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
            $ext = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));
            if ($ext == "pdf") {
                $file = "resume_" . $sid . ".pdf";
                move_uploaded_file($_FILES['resume']['tmp_name'], "uploads/resumes/" . $file);
                $ps = $conn->prepare("UPDATE users SET resume=? WHERE id=?");
                $ps->bind_param("si", $file, $sid);
                $ps->execute();
            } else {
                $msg .= "Resume must be a PDF file.";
                $error = true;
            }
        }

        if (!$error) {
            $msg = "Profile updated.";
        }
    }

    $ps = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $ps->bind_param("i", $sid);
    $ps->execute();
    $me = $ps->get_result()->fetch_assoc();
    $conn->close();
} catch (mysqli_sql_exception $se) {
    $msg = "DB Error: " . $se->getMessage();
    $error = true;
}
$page_title = "My Profile";
$back = "student_dashboard.php";
include_once "header.php";
?>

<main>
    <div class="container">
        <div class="card form-box wide">
            <div class="profile-top">
                <?php echo avatar($me['name'], $me['photo'], "big"); ?>
                <div>
                    <h2 style="margin:0"><?php echo e($me['name']); ?></h2>
                    <p class="muted" style="margin:4px 0"><?php echo e($me['email']); ?></p>
                    <p class="muted" style="margin:0"><?php echo e($me['branch']); ?> | CGPA <?php echo $me['cgpa']; ?></p>
                </div>
            </div>

            <?php if ($msg != "") { ?>
                <div class="msg <?php echo $error ? 'error' : 'success'; ?>"><?php echo $msg; ?></div>
            <?php } ?>

            <form action="profile.php" method="post" enctype="multipart/form-data" class="check-form" novalidate>
                <h3>Basic Details</h3>
                <div class="row-2">
                    <div>
                        <label>Full Name</label>
                        <input type="text" name="name" class="input" value="<?php echo e($me['name']); ?>" required>
                    </div>
                    <div>
                        <label>Mobile No.</label>
                        <input type="text" name="mobile" class="input" maxlength="10" value="<?php echo e($me['mobile']); ?>" data-rule="mobile" required>
                    </div>
                    <div>
                        <label>Branch</label>
                        <select name="branch" class="input">
                            <?php foreach ($BRANCHES as $b) { ?>
                                <option <?php if ($b == $me['branch']) echo "selected"; ?>><?php echo $b; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div>
                        <label>CGPA</label>
                        <input type="number" name="cgpa" step="0.01" min="0" max="10" class="input" value="<?php echo $me['cgpa']; ?>" required>
                    </div>
                    <div>
                        <label>Year of Passing</label>
                        <input type="number" name="passing_year" min="2020" max="2035" class="input" value="<?php echo $me['passing_year']; ?>" required>
                    </div>
                    <div>
                        <label>Current Address</label>
                        <input type="text" name="address" class="input" value="<?php echo e($me['address']); ?>">
                    </div>
                </div>

                <h3>Education Details</h3>
                <label>10th (Board, Year, %)</label>
                <input type="text" name="tenth" class="input" value="<?php echo e($me['tenth']); ?>" placeholder="BSE Odisha, 2020, 83%">
                <label>12th (Board, Year, %)</label>
                <input type="text" name="twelfth" class="input" value="<?php echo e($me['twelfth']); ?>" placeholder="CHSE Odisha, 2022, 73%">
                <label>Graduation (Degree, Year, CGPA / %)</label>
                <input type="text" name="graduation" class="input" value="<?php echo e($me['graduation']); ?>" placeholder="B.Sc. Computer Science, 2025, 7.6">

                <h3>Photo and Resume</h3>
                <div class="row-2">
                    <div>
                        <label>Profile Photo (JPG/PNG)</label>
                        <input type="file" name="photo" class="input" accept=".jpg,.jpeg,.png">
                    </div>
                    <div>
                        <label>Resume (PDF)</label>
                        <input type="file" name="resume" class="input" accept=".pdf">
                        <?php if ($me['resume'] != "") { ?>
                            <p style="margin-top:-8px"><a href="uploads/resumes/<?php echo e($me['resume']); ?>" target="_blank">View current resume</a></p>
                        <?php } ?>
                    </div>
                </div>

                <input type="submit" class="btn" value="Save Profile">
            </form>
        </div>
    </div>
</main>

<?php include_once "footer.php"; ?>
