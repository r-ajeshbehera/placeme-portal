<?php
session_start();
require_once "student_check.php";
require_once "config.php";
require_once "functions.php";

$sid = $_SESSION['id'];
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$msg = "";
$error = false;
$notices = [];
$my_app = null;

try {
    $conn = get_connection();

    $ps = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $ps->bind_param("i", $sid);
    $ps->execute();
    $me = $ps->get_result()->fetch_assoc();

    $ps = $conn->prepare("SELECT d.*, c.name AS company, c.website, c.location, c.about
                          FROM drives d JOIN companies c ON d.company_id = c.id WHERE d.id = ?");
    $ps->bind_param("i", $id);
    $ps->execute();
    $drive = $ps->get_result()->fetch_assoc();
    if (!$drive) {
        header("location:student_dashboard.php");
        exit();
    }
    $eligible = is_eligible($me['cgpa'], $me['branch'], $drive);

    // my application (if applied)
    $ps = $conn->prepare("SELECT * FROM applications WHERE drive_id = ? AND student_id = ?");
    $ps->bind_param("ii", $id, $sid);
    $ps->execute();
    $my_app = $ps->get_result()->fetch_assoc();

    // apply button pressed
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if ($my_app) {
            $msg = "You have already applied for this drive.";
            $error = true;
        } else if (!$eligible) {
            $msg = "You are not eligible for this drive.";
            $error = true;
        } else if ($drive['status'] != "Ongoing" || date("Y-m-d") > $drive['last_date']) {
            $msg = "This drive is closed.";
            $error = true;
        } else {
            $today = date("Y-m-d");
            $ps = $conn->prepare("INSERT INTO applications(drive_id, student_id, status, applied_on) VALUES(?,?,'Applied',?)");
            $ps->bind_param("iis", $id, $sid, $today);
            $ps->execute();
            $msg = "You have applied for this drive.";
        }
    }

    // read again after applying
    $ps = $conn->prepare("SELECT * FROM applications WHERE drive_id = ? AND student_id = ?");
    $ps->bind_param("ii", $id, $sid);
    $ps->execute();
    $my_app = $ps->get_result()->fetch_assoc();

    $notices = get_announcements($conn, $sid, $me['branch'], $id);
    $conn->close();
} catch (mysqli_sql_exception $se) {
    $msg = "DB Error: " . $se->getMessage();
    $error = true;
}

// how many stages are done for the status (aptitude, technical, hr)
$progress = [
    "Applied"                     => [0, "current"],
    "Aptitude Round Cleared"      => [1, "current"],
    "Rejected in Aptitude Round"  => [0, "fail"],
    "Technical Round Cleared"     => [2, "current"],
    "Rejected in Technical Round" => [1, "fail"],
    "HR Interview Ongoing"        => [2, "current"],
    "Selected"                    => [3, ""],
    "Rejected in HR Round"        => [2, "fail"]
];
$stages = array_filter(array_map('trim', explode("\n", $drive['stages'])));

$page_title = $drive['company'];
$back = "student_dashboard.php";
include_once "header.php";
?>

<main>
    <div class="container">
        <?php if ($msg != "") { ?>
            <div class="msg <?php echo $error ? 'error' : 'success'; ?>"><?php echo $msg; ?></div>
        <?php } ?>

        <div class="detail-grid">
            <div>
                <div class="card">
                    <h1 style="margin:0"><?php echo e($drive['company']); ?></h1>
                    <p class="muted" style="margin:4px 0 0"><?php echo e($drive['location']); ?></p>
                    <div class="info-row">
                        <div><span>Role</span><b><?php echo e($drive['job_role']); ?></b></div>
                        <div><span>Package</span><b><?php echo $drive['package_lpa']; ?> LPA</b></div>
                        <div><span>Last Date</span><b><?php echo date("d M Y", strtotime($drive['last_date'])); ?></b></div>
                        <div><span>Drive Status</span><b><?php echo $drive['status']; ?></b></div>
                    </div>
                </div>

                <div class="card">
                    <h3>About the Job</h3>
                    <p><?php echo nl2br(e($drive['description'])); ?></p>
                    <h3>Eligibility</h3>
                    <p><?php echo nl2br(e($drive['eligibility'])); ?></p>
                    <p class="muted">Minimum CGPA: <?php echo $drive['min_cgpa']; ?> &nbsp;|&nbsp;
                       Branches: <?php echo $drive['branches'] == "" ? "All" : e($drive['branches']); ?></p>
                    <h3>Company Links</h3>
                    <p>
                        <?php if ($drive['website'] != "") { ?>
                            <a href="<?php echo e($drive['website']); ?>" target="_blank">Company Website</a>
                        <?php } ?>
                        <?php if ($drive['apply_link'] != "") { ?>
                            &nbsp;|&nbsp; <a href="<?php echo e($drive['apply_link']); ?>" target="_blank">Official Apply Link</a>
                        <?php } ?>
                    </p>
                </div>
            </div>

            <div>
                <div class="card">
                    <h3 style="margin-top:0">Your Application</h3>
                    <?php if ($eligible) { ?>
                        <p><span class="badge green">Eligible</span></p>
                    <?php } else { ?>
                        <p><span class="badge red">Not Eligible</span></p>
                        <p class="muted">Your CGPA is <?php echo $me['cgpa']; ?> and branch is <?php echo e($me['branch']); ?>.</p>
                    <?php } ?>

                    <?php if ($my_app) { ?>
                        <p>Applied on <?php echo date("d M Y", strtotime($my_app['applied_on'])); ?></p>
                        <p>Current Status:<br>
                           <span class="badge <?php echo status_class($my_app['status']); ?>"><?php echo e($my_app['status']); ?></span></p>
                    <?php } else if ($eligible && $drive['status'] == "Ongoing" && date("Y-m-d") <= $drive['last_date']) { ?>
                        <form action="drive_view.php?id=<?php echo $id; ?>" method="post">
                            <input type="submit" class="btn" value="Apply Now">
                        </form>
                    <?php } else if ($drive['status'] != "Ongoing" || date("Y-m-d") > $drive['last_date']) { ?>
                        <p class="muted">This drive is closed for applications.</p>
                    <?php } ?>
                </div>

                <div class="card">
                    <h3 style="margin-top:0">Drive Stages</h3>
                    <ul class="stage-list">
                        <?php
                        $done = 0; $state = "";
                        if ($my_app && isset($progress[$my_app['status']])) {
                            list($done, $state) = $progress[$my_app['status']];
                        }
                        $i = 0;
                        foreach ($stages as $s) {
                            $cls = "";
                            if ($my_app) {
                                if ($i < $done) $cls = "done";
                                else if ($i == $done) $cls = $state;
                            }
                            echo '<li class="' . $cls . '">' . e($s) . '</li>';
                            $i++;
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>Announcements for this Drive</h2>
            <?php if (count($notices) == 0) { ?>
                <p class="muted">No announcement for this drive yet.</p>
            <?php } ?>
            <?php foreach ($notices as $n) { ?>
                <div class="notice">
                    <b><?php echo e($n['title']); ?></b>
                    <div><?php echo nl2br(e($n['message'])); ?></div>
                    <small><?php echo date("d M Y, h:i A", strtotime($n['created_at'])); ?></small>
                </div>
            <?php } ?>
        </div>
    </div>
</main>

<?php include_once "footer.php"; ?>
