<?php
// branches used in register, profile and drive form
$BRANCHES = ["MCA", "BCA", "B.Tech CSE", "B.Tech IT", "B.Tech ECE", "B.Tech EEE", "MBA"];

// status of a student in a drive (order = order of the rounds)
$STATUSES = [
    "Applied",
    "Aptitude Round Cleared",
    "Rejected in Aptitude Round",
    "Technical Round Cleared",
    "Rejected in Technical Round",
    "HR Interview Ongoing",
    "Selected",
    "Rejected in HR Round"
];

// short way to print safe text
function e($text){
    return htmlspecialchars((string)$text);
}

// student is eligible if cgpa is enough and branch is allowed
function is_eligible($cgpa, $branch, $drive){
    if ($cgpa < $drive['min_cgpa']) {
        return false;
    }
    if (trim($drive['branches']) == "") {
        return true;
    }
    $allowed = array_map('trim', explode(",", $drive['branches']));
    return in_array($branch, $allowed);
}

// colour class for a status
function status_class($status){
    if (strpos($status, "Rejected") !== false) return "red";
    if ($status == "Selected") return "green";
    if ($status == "Applied") return "grey";
    return "blue";
}

// first letter of the name, used when there is no photo
function avatar($name, $photo, $size = "small"){
    if ($photo != "") {
        return '<img src="uploads/photos/' . e($photo) . '" class="avatar ' . $size . '" alt="photo">';
    }
    return '<span class="avatar ' . $size . ' letter">' . strtoupper(substr($name, 0, 1)) . '</span>';
}

// announcements a student is allowed to see
// (for all students, for his branch, or sent to him - selected students,
//  applicants of a drive or applicants with one status)
function get_announcements($conn, $student_id, $branch, $drive_id = 0){
    $sql = "SELECT an.*, c.name AS company, d.job_role
            FROM announcements an
            LEFT JOIN drives d ON an.drive_id = d.id
            LEFT JOIN companies c ON d.company_id = c.id
            WHERE (an.target = 'all'
                   OR (an.target = 'branch' AND an.branch = ?)
                   OR (an.target NOT IN ('all', 'branch') AND an.id IN
                        (SELECT announcement_id FROM announcement_students WHERE student_id = ?)))";
    if ($drive_id > 0) {
        $sql .= " AND an.drive_id = ?";
    }
    $sql .= " ORDER BY an.created_at DESC, an.id DESC";
    $ps = $conn->prepare($sql);
    if ($drive_id > 0) {
        $ps->bind_param("sii", $branch, $student_id, $drive_id);
    } else {
        $ps->bind_param("si", $branch, $student_id);
    }
    $ps->execute();
    $rs = $ps->get_result();
    $list = [];
    while ($row = $rs->fetch_assoc()) {
        $list[] = $row;
    }
    return $list;
}
?>
