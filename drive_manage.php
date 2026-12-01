<?php
session_start();
require_once "admin_check.php";
require_once "config.php";
require_once "functions.php";

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$filter = isset($_GET['status']) ? $_GET['status'] : "";
$msg = "";
$error = false;
$applicants = [];
$others = [];
$notices = [];

try {
    $conn = get_connection();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $action = $_POST['action'];

        // 1. change status of many students at once
        if ($action == "status") {
            if (!isset($_POST['app_ids'])) {
                $msg = "Please tick at least one student.";
                $error = true;
            } else if (!in_array($_POST['new_status'], $STATUSES)) {
                $msg = "Please choose a valid status.";
                $error = true;
            } else {
                $new_status = $_POST['new_status'];
                $ps = $conn->prepare("UPDATE applications SET status = ? WHERE id = ? AND drive_id = ?");
                foreach ($_POST['app_ids'] as $app_id) {
                    $ps->bind_param("sii", $new_status, $app_id, $id);
                    $ps->execute();
                }
                $msg = count($_POST['app_ids']) . " student(s) moved to \"" . $new_status . "\".";
            }
        }

        // 2. add registered students to this drive
        if ($action == "assign") {
            if (!isset($_POST['student_ids'])) {
                $msg = "Please select students to add.";
                $error = true;
            } else {
                $today = date("Y-m-d");
                $ps = $conn->prepare("INSERT IGNORE INTO applications(drive_id, student_id, status, applied_on) VALUES(?,?,'Applied',?)");
                foreach ($_POST['student_ids'] as $st) {
                    $ps->bind_param("iis", $id, $st, $today);
                    $ps->execute();
                }
                $msg = count($_POST['student_ids']) . " student(s) added to this drive.";
            }
        }

        // 3. send announcement for this drive
        if ($action == "announce") {
            $title   = trim($_POST['title']);
            $message = trim($_POST['message']);
            $target  = $_POST['target'];
            $branch  = "";
            $to_ids  = [];   // students who get it (for drive / status / students)

            if ($target == "drive") {
                // every student who applied to this drive
                $ps = $conn->prepare("SELECT student_id FROM applications WHERE drive_id = ?");
                $ps->bind_param("i", $id);
                $ps->execute();
                $rs = $ps->get_result();
                while ($r = $rs->fetch_assoc()) {
                    $to_ids[] = $r['student_id'];
                }
                $sent_to = "All applicants of this drive";
            } else if ($target == "status") {
                // applicants who are in one round
                $st = $_POST['status_to'];
                $ps = $conn->prepare("SELECT student_id FROM applications WHERE drive_id = ? AND status = ?");
                $ps->bind_param("is", $id, $st);
                $ps->execute();
                $rs = $ps->get_result();
                while ($r = $rs->fetch_assoc()) {
                    $to_ids[] = $r['student_id'];
                }
                $sent_to = "Applicants with status: " . $st;
            } else if ($target == "students") {
                $to_ids = isset($_POST['to_students']) ? $_POST['to_students'] : [];
                $sent_to = count($to_ids) . " selected student(s)";
            } else if ($target == "branch") {
                $branch = $_POST['branch'];
                $sent_to = $branch . " branch";
            } else {
                $sent_to = "All students";
            }

            if (($target == "drive" || $target == "status" || $target == "students") && count($to_ids) == 0) {
                $msg = "No student matches this choice, announcement not sent.";
                $error = true;
            } else {
                $ps = $conn->prepare("INSERT INTO announcements(drive_id, title, message, target, branch, sent_to) VALUES(?,?,?,?,?,?)");
                $ps->bind_param("isssss", $id, $title, $message, $target, $branch, $sent_to);
                $ps->execute();
                $aid = $conn->insert_id;
                $ps = $conn->prepare("INSERT INTO announcement_students(announcement_id, student_id) VALUES(?,?)");
                foreach ($to_ids as $st_id) {
                    $ps->bind_param("ii", $aid, $st_id);
                    $ps->execute();
                }
                $msg = "Announcement sent to " . $sent_to . ".";
            }
        }
    }

    // delete announcement
    if (isset($_GET['del_notice'])) {
        $nid = $_GET['del_notice'];
        $ps = $conn->prepare("DELETE FROM announcements WHERE id = ? AND drive_id = ?");
        $ps->bind_param("ii", $nid, $id);
        $ps->execute();
        $msg = "Announcement deleted.";
    }

    $ps = $conn->prepare("SELECT d.*, c.name AS company FROM drives d JOIN companies c ON d.company_id = c.id WHERE d.id = ?");
    $ps->bind_param("i", $id);
    $ps->execute();
    $drive = $ps->get_result()->fetch_assoc();
    if (!$drive) {
        header("location:admin_dashboard.php");
        exit();
    }

    // applicants of this drive
    $sql = "SELECT a.id AS app_id, a.status, a.applied_on, u.*
            FROM applications a JOIN users u ON a.student_id = u.id
            WHERE a.drive_id = ?";
    if ($filter != "") {
        $sql .= " AND a.status = ?";
    }
    $sql .= " ORDER BY u.name";
    $ps = $conn->prepare($sql);
    if ($filter != "") {
        $ps->bind_param("is", $id, $filter);
    } else {
        $ps->bind_param("i", $id);
    }
    $ps->execute();
    $rs = $ps->get_result();
    while ($row = $rs->fetch_assoc()) {
        $applicants[] = $row;
    }

    // registered students who have not applied yet
    $ps = $conn->prepare("SELECT * FROM users WHERE role = 'student' AND id NOT IN
                          (SELECT student_id FROM applications WHERE drive_id = ?) ORDER BY name");
    $ps->bind_param("i", $id);
    $ps->execute();
    $rs = $ps->get_result();
    while ($row = $rs->fetch_assoc()) {
        $row['eligible'] = is_eligible($row['cgpa'], $row['branch'], $drive);
        $others[] = $row;
    }

    // announcements of this drive
    $ps = $conn->prepare("SELECT * FROM announcements WHERE drive_id = ? ORDER BY created_at DESC, id DESC");
    $ps->bind_param("i", $id);
    $ps->execute();
    $rs = $ps->get_result();
    while ($row = $rs->fetch_assoc()) {
        $notices[] = $row;
    }
    $conn->close();
} catch (mysqli_sql_exception $se) {
    $msg = "DB Error: " . $se->getMessage();
    $error = true;
}
$page_title = "Manage Drive";
$back = "admin_dashboard.php";
include_once "header.php";
?>

<main>
    <div class="container">
        <div class="card">
            <div class="section-head">
                <div>
                    <h2 style="margin:0"><?php echo e($drive['company']); ?> - <?php echo e($drive['job_role']); ?></h2>
                    <p class="muted" style="margin:5px 0 0"><?php echo $drive['package_lpa']; ?> LPA &nbsp;|&nbsp; Min CGPA <?php echo $drive['min_cgpa']; ?>
                       &nbsp;|&nbsp; Last date <?php echo date("d M Y", strtotime($drive['last_date'])); ?>
                       &nbsp;|&nbsp; <?php echo $drive['status']; ?></p>
                </div>
                <a href="drive_form.php?id=<?php echo $id; ?>" class="btn btn-outline">Edit Drive</a>
            </div>
        </div>

        <?php if ($msg != "") { ?>
            <div class="msg <?php echo $error ? 'error' : 'success'; ?>"><?php echo $msg; ?></div>
        <?php } ?>

        <!-- applicants -->
        <div class="section-head">
            <h2>Applicants (<?php echo count($applicants); ?>)</h2>
            <form action="drive_manage.php" method="get">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <select name="status" class="input" style="width:auto; display:inline-block; margin:0" onchange="this.form.submit()">
                    <option value="">All status</option>
                    <?php foreach ($STATUSES as $s) { ?>
                        <option <?php if ($s == $filter) echo "selected"; ?>><?php echo $s; ?></option>
                    <?php } ?>
                </select>
                <a href="export.php?drive=<?php echo $id; ?>&status=<?php echo urlencode($filter); ?>" class="btn btn-green">Export to Excel (CSV)</a>
            </form>
        </div>

        <form action="drive_manage.php?id=<?php echo $id; ?>" method="post">
            <input type="hidden" name="action" value="status">
            <table>
                <tr>
                    <th><input type="checkbox" id="checkAll"></th>
                    <th>Name</th>
                    <th>Branch</th>
                    <th>CGPA</th>
                    <th>Mobile</th>
                    <th>Resume</th>
                    <th>Applied On</th>
                    <th>Status</th>
                </tr>
                <?php if (count($applicants) == 0) { ?>
                    <tr><td colspan="8" class="muted">No students here.</td></tr>
                <?php } ?>
                <?php foreach ($applicants as $a) { ?>
                <tr>
                    <td><input type="checkbox" class="pick" name="app_ids[]" value="<?php echo $a['app_id']; ?>"></td>
                    <td><b><?php echo e($a['name']); ?></b><br><small class="muted"><?php echo e($a['email']); ?></small></td>
                    <td><?php echo e($a['branch']); ?></td>
                    <td><?php echo $a['cgpa']; ?></td>
                    <td><?php echo e($a['mobile']); ?></td>
                    <td>
                        <?php if ($a['resume'] != "") { ?>
                            <a href="uploads/resumes/<?php echo e($a['resume']); ?>" target="_blank">View</a>
                        <?php } else { echo "-"; } ?>
                    </td>
                    <td><?php echo date("d M Y", strtotime($a['applied_on'])); ?></td>
                    <td><span class="badge <?php echo status_class($a['status']); ?>"><?php echo e($a['status']); ?></span></td>
                </tr>
                <?php } ?>
            </table>
            <p>
                Move ticked students to:
                <select name="new_status" class="input" style="width:auto; display:inline-block; margin:0 8px">
                    <?php foreach ($STATUSES as $s) { ?>
                        <option><?php echo $s; ?></option>
                    <?php } ?>
                </select>
                <input type="submit" class="btn" value="Update Status">
            </p>
        </form>

        <div class="row-2 section">
            <!-- add registered students -->
            <div class="card">
                <h3 style="margin-top:0">Add Registered Students</h3>
                <p class="muted">Hold Ctrl to select more than one student.</p>
                <form action="drive_manage.php?id=<?php echo $id; ?>" method="post">
                    <input type="hidden" name="action" value="assign">
                    <select name="student_ids[]" class="input" multiple size="6">
                        <?php foreach ($others as $o) { ?>
                            <option value="<?php echo $o['id']; ?>">
                                <?php echo e($o['name']) . " (" . e($o['branch']) . ", " . $o['cgpa'] . ")" . ($o['eligible'] ? "" : " - not eligible"); ?>
                            </option>
                        <?php } ?>
                    </select>
                    <input type="submit" class="btn" value="Add to Drive">
                </form>
            </div>

            <!-- announcement -->
            <div class="card">
                <h3 style="margin-top:0">Drive Announcement</h3>
                <p class="muted">Send an update to the students of this drive.</p>
                <form action="drive_manage.php?id=<?php echo $id; ?>" method="post">
                    <input type="hidden" name="action" value="announce">
                    <label>Title</label>
                    <input type="text" name="title" class="input" required>
                    <label>Message</label>
                    <textarea name="message" rows="3" class="input" required></textarea>
                    <label>Send To</label>
                    <select name="target" id="target" class="input">
                        <option value="drive">All applicants of this drive</option>
                        <option value="status">Applicants in one round / status</option>
                        <option value="students">Selected applicants</option>
                        <option value="branch">One branch (all students)</option>
                        <option value="all">All students</option>
                    </select>
                    <div id="statusBox">
                        <label>Status</label>
                        <select name="status_to" class="input">
                            <?php foreach ($STATUSES as $s) { ?>
                                <option><?php echo $s; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div id="branchBox">
                        <label>Branch</label>
                        <select name="branch" class="input">
                            <?php foreach ($BRANCHES as $b) { ?>
                                <option><?php echo $b; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div id="studentBox">
                        <label>Applicants <span class="muted">(hold Ctrl to pick many)</span></label>
                        <select name="to_students[]" class="input" multiple size="4">
                            <?php foreach ($applicants as $a) { ?>
                                <option value="<?php echo $a['id']; ?>"><?php echo e($a['name']) . " - " . e($a['status']); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <input type="submit" class="btn btn-orange" value="Send to Students">
                </form>
            </div>
        </div>

        <div class="section">
            <h2>Announcements of this Drive</h2>
            <?php if (count($notices) == 0) { ?><p class="muted">No announcement sent yet.</p><?php } ?>
            <?php foreach ($notices as $n) { ?>
                <div class="notice">
                    <b><?php echo e($n['title']); ?></b>
                    <small> - to <?php echo e($n['sent_to']); ?></small>
                    <div><?php echo nl2br(e($n['message'])); ?></div>
                    <small><?php echo date("d M Y, h:i A", strtotime($n['created_at'])); ?></small>
                    &nbsp;<a href="drive_manage.php?id=<?php echo $id; ?>&del_notice=<?php echo $n['id']; ?>" onclick="return confirm('Delete this announcement?');">Delete</a>
                </div>
            <?php } ?>
        </div>
    </div>
</main>

<?php include_once "footer.php"; ?>
