<?php
// admin/edit_job.php
require_once __DIR__ . '/../config/init.php';
if(!isAdmin()){ header('Location: index.php'); exit; }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id <= 0){ header('Location: jobs.php'); exit; }

// Handle POST update
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $salary = trim($_POST['salary'] ?? '');
    $job_type = trim($_POST['job_type'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');

    $upd = $mysqli->prepare("UPDATE jobs SET title=?, company=?, location=?, salary=?, job_type=?, category=?, description=? WHERE id=?");
    $upd->bind_param('sssssssi', $title, $company, $location, $salary, $job_type, $category, $description, $id);
    if($upd->execute()){
        header('Location: jobs.php');
        exit;
    } else {
        $error = "Update failed: " . $upd->error;
    }
}

// Fetch existing job
$stmt = $mysqli->prepare("SELECT * FROM jobs WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();
if(!$job){ header('Location: jobs.php'); exit; }

require_once __DIR__ . '/../includes/header.php';
?>
<div class="container py-5">
  <h2>Edit Job</h2>
  <?php if(!empty($error)): ?><div class="alert alert-danger"><?= esc($error) ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-2"><input name="title" class="form-control" placeholder="Title" required value="<?= esc($job['title']) ?>"></div>
    <div class="mb-2"><input name="company" class="form-control" placeholder="Company" value="<?= esc($job['company']) ?>"></div>
    <div class="mb-2"><input name="location" class="form-control" placeholder="Location" value="<?= esc($job['location']) ?>"></div>
    <div class="mb-2"><input name="salary" class="form-control" placeholder="Salary" value="<?= esc($job['salary']) ?>"></div>
    <div class="mb-2"><input name="job_type" class="form-control" placeholder="Job Type" value="<?= esc($job['job_type']) ?>"></div>
    <div class="mb-2"><input name="category" class="form-control" placeholder="Category" value="<?= esc($job['category']) ?>"></div>
    <div class="mb-2"><textarea name="description" class="form-control" placeholder="Description"><?= esc($job['description']) ?></textarea></div>
    <button class="btn btn-primary">Save Changes</button>
    <a href="jobs.php" class="btn btn-secondary ms-2">Cancel</a>
  </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
