<?php
session_start();
require_once "admin_check.php";
require_once "config.php";
require_once "functions.php";

$show = isset($_GET['show']) ? $_GET['show'] : "all";
$msg = "";
$drives = [];

try {
    $conn = get_connection();

    // mark drive completed / ongoing
    if (isset($_GET['toggle'])) {
        $tid = $_GET['toggle'];
        $ps = $conn->prepare("UPDATE drives SET status = IF(status = 'Ongoing', 'Completed', 'Ongoing') WHERE id = ?");
        $ps->bind_param("i", $tid);
        $ps->execute();
        $msg = "Drive status changed.";
    }

    // delete drive
    if (isset($_GET['delete'])) {
        $did = $_GET['delete'];
        $ps = $conn->prepare("DELETE FROM drives WHERE id = ?");
        $ps->bind_param("i", $did);
        $ps->execute();
        $msg = "Drive deleted.";
    }

    $students  = $conn->query("SELECT COUNT(*) AS c FROM users WHERE role = 'student'")->fetch_assoc()['c'];
    $companies = $conn->query("SELECT COUNT(*) AS c FROM companies")->fetch_assoc()['c'];
    $ongoing   = $conn->query("SELECT COUNT(*) AS c FROM drives WHERE status = 'Ongoing'")->fetch_assoc()['c'];
    $completed = $conn->query("SELECT COUNT(*) AS c FROM drives WHERE status = 'Completed'")->fetch_assoc()['c'];
    $notices   = $conn->query("SELECT COUNT(*) AS c FROM announcements")->fetch_assoc()['c'];

    $sql = "SELECT d.*, c.name AS company,
            (SELECT COUNT(*) FROM applications a WHERE a.drive_id = d.id) AS applicants
            FROM drives d JOIN companies c ON d.company_id = c.id";
    if ($show == "ongoing")   $sql .= " WHERE d.status = 'Ongoing'";
    if ($show == "completed") $sql .= " WHERE d.status = 'Completed'";
    $sql .= " ORDER BY d.status DESC, d.last_date";
    $rs = $conn->query($sql);
    while ($row = $rs->fetch_assoc()) {
        $drives[] = $row;
    }
    $conn->close();
} catch (mysqli_sql_exception $se) {
    $msg = "DB Error: " . $se->getMessage();
}
$page_title = "Admin Dashboard";
if ($show != "all") {
    $back = "admin_dashboard.php";
}
include_once "header.php";
?>

<main>
    <div class="container">
        <?php if ($msg != "") { ?><div class="msg success"><?php echo $msg; ?></div><?php } ?>

        <div class="stats">
            <a href="students.php" class="stat">
                <div class="muted">Total Students</div>
                <div class="num"><?php echo $students; ?></div>
            </a>
            <a href="companies.php" class="stat orange">
                <div class="muted">Companies</div>
                <div class="num"><?php echo $companies; ?></div>
            </a>
            <a href="admin_dashboard.php?show=ongoing" class="stat green <?php if ($show == 'ongoing') echo 'active'; ?>">
                <div class="muted">Ongoing Drives</div>
                <div class="num"><?php echo $ongoing; ?></div>
            </a>
            <a href="admin_dashboard.php?show=completed" class="stat red <?php if ($show == 'completed') echo 'active'; ?>">
                <div class="muted">Completed Drives</div>
                <div class="num"><?php echo $completed; ?></div>
            </a>
        </div>

        <div class="section">
            <div class="three-box">
                <div class="card">
                    <h3>Add Company</h3>
                    <p class="muted">Add a new company with its website and location.</p>
                    <a href="company_form.php" class="btn">+ Add Company</a>
                </div>
                <div class="card">
                    <h3>Add Drive</h3>
                    <p class="muted">Post a new drive with role, package, eligibility and stages.</p>
                    <a href="drive_form.php" class="btn">+ Add Drive</a>
                </div>
                <div class="card">
                    <h3>Announcement</h3>
                    <p class="muted">Send a notice to all students, one branch or selected students.
                       (<?php echo $notices; ?> sent so far)</p>
                    <a href="announcements.php" class="btn btn-orange">+ Send Announcement</a>
                </div>
            </div>
        </div>

        <div class="section">
            <div class="section-head">
                <h2><?php echo $show == "ongoing" ? "Ongoing Drives" : ($show == "completed" ? "Completed Drives" : "All Drives"); ?></h2>
                <?php if ($show != "all") { ?><a href="admin_dashboard.php">Show all</a><?php } ?>
            </div>
            <table>
                <tr>
                    <th>Company</th>
                    <th>Role</th>
                    <th>Package</th>
                    <th>Last Date</th>
                    <th>Applicants</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($drives as $d) { ?>
                <tr>
                    <td><b><?php echo e($d['company']); ?></b></td>
                    <td><?php echo e($d['job_role']); ?></td>
                    <td><?php echo $d['package_lpa']; ?> LPA</td>
                    <td><?php echo date("d M Y", strtotime($d['last_date'])); ?></td>
                    <td><?php echo $d['applicants']; ?></td>
                    <td><span class="badge <?php echo $d['status'] == 'Ongoing' ? 'green' : 'grey'; ?>"><?php echo $d['status']; ?></span></td>
                    <td>
                        <a href="drive_manage.php?id=<?php echo $d['id']; ?>" class="btn btn-small">Manage</a>
                        <a href="drive_form.php?id=<?php echo $d['id']; ?>" class="btn btn-small btn-outline">Edit</a>
                        <a href="admin_dashboard.php?toggle=<?php echo $d['id']; ?>" class="btn btn-small btn-outline">
                            <?php echo $d['status'] == 'Ongoing' ? 'Mark Completed' : 'Reopen'; ?></a>
                        <a href="admin_dashboard.php?delete=<?php echo $d['id']; ?>" class="btn btn-small btn-red"
                           onclick="return confirm('Delete this drive?');">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</main>

<?php include_once "footer.php"; ?>
