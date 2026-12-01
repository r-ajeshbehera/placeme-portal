<?php
session_start();
require_once "student_check.php";
require_once "config.php";
require_once "functions.php";

$sid = $_SESSION['id'];
$show = isset($_GET['show']) ? $_GET['show'] : "all";
$drives = [];
$count = ["all" => 0, "eligible" => 0, "applied" => 0, "rejected" => 0];
$notices = [];

try {
    $conn = get_connection();

    // logged in student
    $ps = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $ps->bind_param("i", $sid);
    $ps->execute();
    $me = $ps->get_result()->fetch_assoc();

    // all drives with this student's application status (if any)
    $sql = "SELECT d.*, c.name AS company, a.status AS my_status
            FROM drives d
            JOIN companies c ON d.company_id = c.id
            LEFT JOIN applications a ON a.drive_id = d.id AND a.student_id = ?
            ORDER BY d.created_at DESC, d.id DESC";
    $ps = $conn->prepare($sql);
    $ps->bind_param("i", $sid);
    $ps->execute();
    $rs = $ps->get_result();

    while ($d = $rs->fetch_assoc()) {
        $d['eligible'] = is_eligible($me['cgpa'], $me['branch'], $d);
        $ongoing = ($d['status'] == "Ongoing");
        $applied = ($d['my_status'] != null);
        $rejected = $applied && strpos($d['my_status'], "Rejected") !== false;

        if ($ongoing) $count['all']++;
        if ($ongoing && $d['eligible']) $count['eligible']++;
        if ($applied) $count['applied']++;
        if ($rejected) $count['rejected']++;

        // which drives go in the list below the boxes
        if (($show == "all" && $ongoing) ||
            ($show == "eligible" && $ongoing && $d['eligible']) ||
            ($show == "applied" && $applied) ||
            ($show == "rejected" && $rejected)) {
            $drives[] = $d;
        }
    }

    $notices = get_announcements($conn, $sid, $me['branch']);
    $conn->close();
} catch (mysqli_sql_exception $se) {
    echo "DB Error: " . $se->getMessage();
}

$titles = ["all" => "New Drives", "eligible" => "Drives You Are Eligible For",
           "applied" => "Drives You Applied", "rejected" => "Rejected Drives"];
$page_title = "Dashboard";
if ($show != "all") {
    $back = "student_dashboard.php";
}
include_once "header.php";
?>

<main>
    <div class="container">
        <?php if ($me['photo'] == "" || $me['resume'] == "" || $me['passing_year'] == "") { ?>
            <div class="msg error">Your profile is not complete. Please <a href="profile.php">update your photo, resume and education details</a>.</div>
        <?php } ?>

        <div class="stats">
            <a href="student_dashboard.php?show=all" class="stat <?php if ($show == 'all') echo 'active'; ?>">
                <div class="muted">All Drives</div>
                <div class="num"><?php echo $count['all']; ?></div>
            </a>
            <a href="student_dashboard.php?show=eligible" class="stat green <?php if ($show == 'eligible') echo 'active'; ?>">
                <div class="muted">Eligible Drives</div>
                <div class="num"><?php echo $count['eligible']; ?></div>
            </a>
            <a href="student_dashboard.php?show=applied" class="stat orange <?php if ($show == 'applied') echo 'active'; ?>">
                <div class="muted">Applied Drives</div>
                <div class="num"><?php echo $count['applied']; ?></div>
            </a>
            <a href="student_dashboard.php?show=rejected" class="stat red <?php if ($show == 'rejected') echo 'active'; ?>">
                <div class="muted">Rejected Drives</div>
                <div class="num"><?php echo $count['rejected']; ?></div>
            </a>
        </div>

        <div class="section">
            <h2><?php echo $titles[$show]; ?></h2>
            <?php if (count($drives) == 0) { ?>
                <p class="muted">Nothing to show here.</p>
            <?php } else { ?>
            <table>
                <tr>
                    <th>Company</th>
                    <th>Role</th>
                    <th>Package</th>
                    <th>Last Date</th>
                    <th>Eligibility</th>
                    <th>My Status</th>
                    <th></th>
                </tr>
                <?php foreach ($drives as $d) { ?>
                <tr>
                    <td><b><?php echo e($d['company']); ?></b></td>
                    <td><?php echo e($d['job_role']); ?></td>
                    <td><?php echo $d['package_lpa']; ?> LPA</td>
                    <td><?php echo date("d M Y", strtotime($d['last_date'])); ?></td>
                    <td>
                        <?php if ($d['eligible']) { ?>
                            <span class="badge green">Eligible</span>
                        <?php } else { ?>
                            <span class="badge red">Not Eligible</span>
                        <?php } ?>
                    </td>
                    <td>
                        <?php if ($d['my_status']) { ?>
                            <span class="badge <?php echo status_class($d['my_status']); ?>"><?php echo e($d['my_status']); ?></span>
                        <?php } else { echo "-"; } ?>
                    </td>
                    <td><a href="drive_view.php?id=<?php echo $d['id']; ?>" class="btn btn-small">View &amp; Apply</a></td>
                </tr>
                <?php } ?>
            </table>
            <?php } ?>
        </div>

        <div class="section">
            <h2>Notice Board</h2>
            <?php if (count($notices) == 0) { ?>
                <p class="muted">No announcements yet.</p>
            <?php } ?>
            <?php foreach (array_slice($notices, 0, 5) as $n) { ?>
                <div class="notice">
                    <b><?php echo e($n['title']); ?></b>
                    <?php if ($n['company']) { ?> <small>(<?php echo e($n['company'] . " - " . $n['job_role']); ?>)</small><?php } ?>
                    <div><?php echo nl2br(e($n['message'])); ?></div>
                    <small><?php echo date("d M Y, h:i A", strtotime($n['created_at'])); ?></small>
                </div>
            <?php } ?>
        </div>
    </div>
</main>

<?php include_once "footer.php"; ?>
