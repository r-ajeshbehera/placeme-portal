<?php
session_start();
require_once "admin_check.php";
require_once "config.php";
require_once "functions.php";
$msg = "";
$rows = [];

try {
    $conn = get_connection();
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $ps = $conn->prepare("DELETE FROM companies WHERE id = ?");
        $ps->bind_param("i", $id);
        $ps->execute();
        $msg = "Company deleted.";
    }
    $rs = $conn->query("SELECT c.*, (SELECT COUNT(*) FROM drives d WHERE d.company_id = c.id) AS drives
                        FROM companies c ORDER BY c.name");
    while ($row = $rs->fetch_assoc()) {
        $rows[] = $row;
    }
    $conn->close();
} catch (mysqli_sql_exception $se) {
    $msg = "DB Error: " . $se->getMessage();
}
$page_title = "Companies";
$back = "admin_dashboard.php";
include_once "header.php";
?>

<main>
    <div class="container">
        <div class="section-head">
            <h2 class="page-title">Companies</h2>
            <a href="company_form.php" class="btn">+ Add Company</a>
        </div>
        <?php if ($msg != "") { ?><div class="msg success"><?php echo $msg; ?></div><?php } ?>
        <table>
            <tr>
                <th>#</th>
                <th>Company</th>
                <th>Location</th>
                <th>Website</th>
                <th>Drives</th>
                <th>Action</th>
            </tr>
            <?php $i = 1; foreach ($rows as $c) { ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><b><?php echo e($c['name']); ?></b></td>
                <td><?php echo e($c['location']); ?></td>
                <td><a href="<?php echo e($c['website']); ?>" target="_blank"><?php echo e($c['website']); ?></a></td>
                <td><?php echo $c['drives']; ?></td>
                <td>
                    <a href="company_form.php?id=<?php echo $c['id']; ?>" class="btn btn-small btn-outline">Edit</a>
                    <a href="companies.php?delete=<?php echo $c['id']; ?>" class="btn btn-small btn-red"
                       onclick="return confirm('Delete this company and all its drives?');">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</main>

<?php include_once "footer.php"; ?>
