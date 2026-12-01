<?php
session_start();
require_once "admin_check.php";
require_once "config.php";

$id = isset($_GET['drive']) ? $_GET['drive'] : 0;
$filter = isset($_GET['status']) ? $_GET['status'] : "";

try {
    $conn = get_connection();
    $ps = $conn->prepare("SELECT d.job_role, c.name AS company FROM drives d JOIN companies c ON d.company_id = c.id WHERE d.id = ?");
    $ps->bind_param("i", $id);
    $ps->execute();
    $drive = $ps->get_result()->fetch_assoc();

    $sql = "SELECT u.name, u.email, u.mobile, u.branch, u.cgpa, u.passing_year, u.tenth, u.twelfth,
            u.graduation, u.address, a.applied_on, a.status
            FROM applications a JOIN users u ON a.student_id = u.id WHERE a.drive_id = ?";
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

    // send the file as CSV (opens in Excel)
    $file = str_replace(" ", "_", $drive['company'] . "_" . $drive['job_role']) . "_students.csv";
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=" . $file);

    $out = fopen("php://output", "w");
    fputcsv($out, ["Sl No", "Name", "Email", "Mobile", "Branch", "CGPA", "Year of Passing",
                   "10th", "12th", "Graduation", "Address", "Applied On", "Status"]);
    $i = 1;
    while ($row = $rs->fetch_assoc()) {
        fputcsv($out, array_merge([$i++], array_values($row)));
    }
    fclose($out);
    $conn->close();
} catch (mysqli_sql_exception $se) {
    echo "DB Error: " . $se->getMessage();
}
?>
