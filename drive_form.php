<?php
session_start();
require_once "admin_check.php";
require_once "config.php";
require_once "functions.php";
$msg = "";
$id = isset($_GET['id']) ? $_GET['id'] : "";
$d = ["company_id" => "", "job_role" => "", "package_lpa" => "", "description" => "", "min_cgpa" => "",
      "branches" => "", "eligibility" => "", "stages" => "Aptitude Test\nTechnical Interview\nHR Interview",
      "apply_link" => "", "last_date" => "", "status" => "Ongoing"];
$companies = [];

try {
    $conn = get_connection();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id         = $_POST['id'];
        $company_id = $_POST['company_id'];

        // admin chose "new company" in the dropdown
        if ($company_id == "new" && trim($_POST['new_name']) == "") {
            throw new mysqli_sql_exception("Please enter the new company name.");
        }
        if ($company_id == "new") {
            $cname = trim($_POST['new_name']);
            $cweb  = trim($_POST['new_website']);
            $ps = $conn->prepare("INSERT INTO companies(name, website) VALUES(?,?)");
            $ps->bind_param("ss", $cname, $cweb);
            $ps->execute();
            $company_id = $conn->insert_id;
        }

        $job_role    = trim($_POST['job_role']);
        $package     = $_POST['package_lpa'];
        $description = trim($_POST['description']);
        $min_cgpa    = $_POST['min_cgpa'];
        $branches    = isset($_POST['branches']) ? implode(", ", $_POST['branches']) : "";
        $eligibility = trim($_POST['eligibility']);
        $stages      = trim($_POST['stages']);
        $apply_link  = trim($_POST['apply_link']);
        $last_date   = $_POST['last_date'];
        $status      = $_POST['status'];

        if ($id == "") {
            $ps = $conn->prepare("INSERT INTO drives(company_id, job_role, package_lpa, description, min_cgpa, branches,
                                  eligibility, stages, apply_link, last_date, status) VALUES(?,?,?,?,?,?,?,?,?,?,?)");
            $ps->bind_param("isdsdssssss", $company_id, $job_role, $package, $description, $min_cgpa, $branches,
                            $eligibility, $stages, $apply_link, $last_date, $status);
        } else {
            $ps = $conn->prepare("UPDATE drives SET company_id=?, job_role=?, package_lpa=?, description=?, min_cgpa=?,
                                  branches=?, eligibility=?, stages=?, apply_link=?, last_date=?, status=? WHERE id=?");
            $ps->bind_param("isdsdssssssi", $company_id, $job_role, $package, $description, $min_cgpa, $branches,
                            $eligibility, $stages, $apply_link, $last_date, $status, $id);
        }
        $ps->execute();
        $conn->close();
        header("location:admin_dashboard.php");
        exit();
    }

    if ($id != "") {
        $ps = $conn->prepare("SELECT * FROM drives WHERE id = ?");
        $ps->bind_param("i", $id);
        $ps->execute();
        $d = $ps->get_result()->fetch_assoc();
        if (!$d) {
            header("location:admin_dashboard.php");
            exit();
        }
    }
    $rs = $conn->query("SELECT id, name FROM companies ORDER BY name");
    while ($c = $rs->fetch_assoc()) {
        $companies[] = $c;
    }
    $conn->close();
} catch (mysqli_sql_exception $se) {
    $msg = "DB Error: " . $se->getMessage();
}
$chosen = array_map('trim', explode(",", $d['branches']));
$page_title = "Drive";
$back = $id == "" ? "admin_dashboard.php" : "drive_manage.php?id=" . $id;
include_once "header.php";
?>

<main>
    <div class="container">
        <div class="card form-box wide">
            <h2 class="page-title"><?php echo $id == "" ? "Add Drive" : "Edit Drive"; ?></h2>
            <?php if ($msg != "") { ?><div class="msg error"><?php echo $msg; ?></div><?php } ?>
            <form action="drive_form.php" method="post" class="check-form" novalidate>
                <input type="hidden" name="id" value="<?php echo $id; ?>">

                <label>Company</label>
                <select name="company_id" id="company_id" class="input" required>
                    <option value="">Select company</option>
                    <?php foreach ($companies as $c) { ?>
                        <option value="<?php echo $c['id']; ?>" <?php if ($c['id'] == $d['company_id']) echo "selected"; ?>><?php echo e($c['name']); ?></option>
                    <?php } ?>
                    <option value="new">+ New company</option>
                </select>
                <div id="newCompany" class="row-2">
                    <div>
                        <label>New Company Name</label>
                        <input type="text" name="new_name" class="input">
                    </div>
                    <div>
                        <label>Company Website</label>
                        <input type="url" name="new_website" class="input" placeholder="https://">
                    </div>
                </div>

                <div class="row-2">
                    <div>
                        <label>Job Role</label>
                        <input type="text" name="job_role" class="input" value="<?php echo e($d['job_role']); ?>" required>
                    </div>
                    <div>
                        <label>Package (LPA)</label>
                        <input type="number" name="package_lpa" step="0.01" min="0" class="input" value="<?php echo $d['package_lpa']; ?>" required>
                    </div>
                </div>

                <label>Job Description</label>
                <textarea name="description" rows="4" class="input"><?php echo e($d['description']); ?></textarea>

                <div class="row-2">
                    <div>
                        <label>Minimum CGPA</label>
                        <input type="number" name="min_cgpa" step="0.01" min="0" max="10" class="input" value="<?php echo $d['min_cgpa']; ?>" required>
                    </div>
                    <div>
                        <label>Last Date to Apply</label>
                        <input type="date" name="last_date" class="input" value="<?php echo $d['last_date']; ?>" required>
                    </div>
                </div>

                <label>Allowed Branches <span class="muted">(leave all unticked for every branch)</span></label>
                <p style="margin-top:0">
                    <?php foreach ($BRANCHES as $b) { ?>
                        <span style="margin-right:14px; white-space:nowrap">
                            <input type="checkbox" name="branches[]" value="<?php echo $b; ?>" <?php if (in_array($b, $chosen)) echo "checked"; ?>> <?php echo $b; ?>
                        </span>
                    <?php } ?>
                </p>

                <label>Eligibility (shown to students)</label>
                <textarea name="eligibility" rows="2" class="input"><?php echo e($d['eligibility']); ?></textarea>

                <label>Drive Stages <span class="muted">(one stage per line)</span></label>
                <textarea name="stages" rows="3" class="input"><?php echo e($d['stages']); ?></textarea>

                <div class="row-2">
                    <div>
                        <label>Apply / Careers Link</label>
                        <input type="url" name="apply_link" class="input" value="<?php echo e($d['apply_link']); ?>" placeholder="https://">
                    </div>
                    <div>
                        <label>Drive Status</label>
                        <select name="status" class="input">
                            <option <?php if ($d['status'] == "Ongoing") echo "selected"; ?>>Ongoing</option>
                            <option <?php if ($d['status'] == "Completed") echo "selected"; ?>>Completed</option>
                        </select>
                    </div>
                </div>

                <input type="submit" class="btn" value="<?php echo $id == "" ? "Add Drive" : "Update Drive"; ?>">
                <a href="admin_dashboard.php" class="btn btn-outline">Cancel</a>
            </form>
        </div>
    </div>
</main>

<?php include_once "footer.php"; ?>
