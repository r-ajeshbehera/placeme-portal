<?php
session_start();
require_once "admin_check.php";
require_once "config.php";
require_once "functions.php";
$rows = [];

try {
    $conn = get_connection();
    $rs = $conn->query("SELECT u.*, (SELECT COUNT(*) FROM applications a WHERE a.student_id = u.id) AS applied
                        FROM users u WHERE role = 'student' ORDER BY u.name");
    while ($row = $rs->fetch_assoc()) {
        $rows[] = $row;
    }
    $conn->close();
} catch (mysqli_sql_exception $se) {
    echo "DB Error: " . $se->getMessage();
}
$page_title = "Students";
$back = "admin_dashboard.php";
include_once "header.php";
?>

<main>
    <div class="container">
        <h2 class="page-title">Registered Students (<?php echo count($rows); ?>)</h2>
        <table>
            <tr>
                <th></th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Branch</th>
                <th>CGPA</th>
                <th>Passing Year</th>
                <th>Applied</th>
                <th>Resume</th>
            </tr>
            <?php foreach ($rows as $s) { ?>
            <tr>
                <td><?php echo avatar($s['name'], $s['photo']); ?></td>
                <td><b><?php echo e($s['name']); ?></b></td>
                <td><?php echo e($s['email']); ?></td>
                <td><?php echo e($s['mobile']); ?></td>
                <td><?php echo e($s['branch']); ?></td>
                <td><?php echo $s['cgpa']; ?></td>
                <td><?php echo $s['passing_year'] ? $s['passing_year'] : "-"; ?></td>
                <td><?php echo $s['applied']; ?></td>
                <td>
                    <?php if ($s['resume'] != "") { ?>
                        <a href="uploads/resumes/<?php echo e($s['resume']); ?>" target="_blank">View</a>
                    <?php } else { echo "-"; } ?>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</main>

<?php include_once "footer.php"; ?>
