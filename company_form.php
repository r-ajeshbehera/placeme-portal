<?php
session_start();
require_once "admin_check.php";
require_once "config.php";
require_once "functions.php";
$msg = "";
$id = isset($_GET['id']) ? $_GET['id'] : "";
$name = $website = $location = $about = "";

try {
    $conn = get_connection();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id       = $_POST['id'];
        $name     = trim($_POST['name']);
        $website  = trim($_POST['website']);
        $location = trim($_POST['location']);
        $about    = trim($_POST['about']);
        if ($id == "") {
            $ps = $conn->prepare("INSERT INTO companies(name, website, location, about) VALUES(?,?,?,?)");
            $ps->bind_param("ssss", $name, $website, $location, $about);
        } else {
            $ps = $conn->prepare("UPDATE companies SET name=?, website=?, location=?, about=? WHERE id=?");
            $ps->bind_param("ssssi", $name, $website, $location, $about, $id);
        }
        $ps->execute();
        $conn->close();
        header("location:companies.php");
        exit();
    }
    if ($id != "") {
        $ps = $conn->prepare("SELECT * FROM companies WHERE id = ?");
        $ps->bind_param("i", $id);
        $ps->execute();
        $c = $ps->get_result()->fetch_assoc();
        if (!$c) {
            header("location:companies.php");
            exit();
        }
        $name = $c['name']; $website = $c['website']; $location = $c['location']; $about = $c['about'];
    }
    $conn->close();
} catch (mysqli_sql_exception $se) {
    $msg = "DB Error: " . $se->getMessage();
}
$page_title = "Company";
$back = "companies.php";
include_once "header.php";
?>

<main>
    <div class="container">
        <div class="card form-box">
            <h2 class="page-title"><?php echo $id == "" ? "Add Company" : "Edit Company"; ?></h2>
            <?php if ($msg != "") { ?><div class="msg error"><?php echo $msg; ?></div><?php } ?>
            <form action="company_form.php" method="post" class="check-form" novalidate>
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <label>Company Name</label>
                <input type="text" name="name" class="input" value="<?php echo e($name); ?>" required>
                <label>Website Link</label>
                <input type="url" name="website" class="input" data-rule="url" value="<?php echo e($website); ?>" placeholder="https://">
                <label>Location</label>
                <input type="text" name="location" class="input" value="<?php echo e($location); ?>">
                <label>About Company</label>
                <textarea name="about" rows="4" class="input"><?php echo e($about); ?></textarea>
                <input type="submit" class="btn" value="Save Company">
                <a href="companies.php" class="btn btn-outline">Cancel</a>
            </form>
        </div>
    </div>
</main>

<?php include_once "footer.php"; ?>
