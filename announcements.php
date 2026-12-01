<?php
session_start();
require_once "admin_check.php";
require_once "config.php";
require_once "functions.php";
$msg = "";
$error = false;
$students = [];
$list = [];

try {
    $conn = get_connection();

    // send a general announcement (not linked to any drive)
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $title   = trim($_POST['title']);
        $message = trim($_POST['message']);
        $target  = $_POST['target'];
        $branch  = "";
        $picked  = isset($_POST['to_students']) ? $_POST['to_students'] : [];

        if ($target == "all") {
            $sent_to = "All students";
        } else if ($target == "branch") {
            $branch = $_POST['branch'];
            $sent_to = $branch . " branch";
        } else {
            $sent_to = count($picked) . " selected student(s)";
        }

        if ($target == "students" && count($picked) == 0) {
            $msg = "Select the students who should get this announcement.";
            $error = true;
        } else {
            $ps = $conn->prepare("INSERT INTO announcements(drive_id, title, message, target, branch, sent_to) VALUES(NULL,?,?,?,?,?)");
            $ps->bind_param("sssss", $title, $message, $target, $branch, $sent_to);
            $ps->execute();
            $aid = $conn->insert_id;
            if ($target == "students") {
                $ps = $conn->prepare("INSERT INTO announcement_students(announcement_id, student_id) VALUES(?,?)");
                foreach ($picked as $st) {
                    $ps->bind_param("ii", $aid, $st);
                    $ps->execute();
                }
            }
            $msg = "Announcement sent to " . $sent_to . ".";
        }
    }

    // delete
    if (isset($_GET['delete'])) {
        $nid = $_GET['delete'];
        $ps = $conn->prepare("DELETE FROM announcements WHERE id = ?");
        $ps->bind_param("i", $nid);
        $ps->execute();
        $msg = "Announcement deleted.";
    }

    $rs = $conn->query("SELECT id, name, branch FROM users WHERE role = 'student' ORDER BY name");
    while ($row = $rs->fetch_assoc()) {
        $students[] = $row;
    }

    // all announcements (general + drive wise)
    $rs = $conn->query("SELECT an.*, c.name AS company, d.job_role
                        FROM announcements an
                        LEFT JOIN drives d ON an.drive_id = d.id
                        LEFT JOIN companies c ON d.company_id = c.id
                        ORDER BY an.created_at DESC, an.id DESC");
    while ($row = $rs->fetch_assoc()) {
        $list[] = $row;
    }
    $conn->close();
} catch (mysqli_sql_exception $se) {
    $msg = "DB Error: " . $se->getMessage();
    $error = true;
}
$page_title = "Announcements";
$back = "admin_dashboard.php";
include_once "header.php";
?>

<main>
    <div class="container">
        <h2 class="page-title">Announcements</h2>
        <?php if ($msg != "") { ?>
            <div class="msg <?php echo $error ? 'error' : 'success'; ?>"><?php echo $msg; ?></div>
        <?php } ?>

        <div class="detail-grid">
            <div>
                <h3>Sent Announcements (<?php echo count($list); ?>)</h3>
                <?php if (count($list) == 0) { ?><p class="muted">Nothing sent yet.</p><?php } ?>
                <?php foreach ($list as $n) { ?>
                    <div class="notice">
                        <b><?php echo e($n['title']); ?></b>
                        <small> - to <?php echo e($n['sent_to']); ?>
                            <?php if ($n['company']) echo " (" . e($n['company'] . " - " . $n['job_role']) . ")"; ?></small>
                        <div><?php echo nl2br(e($n['message'])); ?></div>
                        <small><?php echo date("d M Y, h:i A", strtotime($n['created_at'])); ?></small>
                        &nbsp;<a href="announcements.php?delete=<?php echo $n['id']; ?>" onclick="return confirm('Delete this announcement?');">Delete</a>
                    </div>
                <?php } ?>
            </div>

            <div>
                <div class="card">
                    <h3>New Announcement</h3>
                    <p class="muted">For a drive-wise notice open the drive and use the box at the bottom.</p>
                    <form action="announcements.php" method="post">
                        <label>Title</label>
                        <input type="text" name="title" class="input" required>
                        <label>Message</label>
                        <textarea name="message" rows="4" class="input" required></textarea>
                        <label>Send To</label>
                        <select name="target" id="target" class="input">
                            <option value="all">All students</option>
                            <option value="branch">One branch</option>
                            <option value="students">Selected students</option>
                        </select>
                        <div id="branchBox">
                            <label>Branch</label>
                            <select name="branch" class="input">
                                <?php foreach ($BRANCHES as $b) { ?>
                                    <option><?php echo $b; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div id="studentBox">
                            <label>Students <span class="muted">(hold Ctrl to pick many)</span></label>
                            <select name="to_students[]" class="input" multiple size="5">
                                <?php foreach ($students as $s) { ?>
                                    <option value="<?php echo $s['id']; ?>"><?php echo e($s['name']) . " (" . e($s['branch']) . ")"; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <input type="submit" class="btn btn-orange" value="Send Announcement">
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include_once "footer.php"; ?>
