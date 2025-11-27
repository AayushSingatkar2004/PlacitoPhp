<?php
require_once __DIR__ . '/../config/init.php';
if(!isAdmin()) {
    header('Location: index.php'); exit;
}
require_once __DIR__ . '/../includes/header.php';

// simple stats
$jobsCount = $mysqli->query("SELECT COUNT(*) AS c FROM jobs")->fetch_assoc()['c'];
$usersCount = $mysqli->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'];
$appCount = $mysqli->query("SELECT COUNT(*) AS c FROM applications")->fetch_assoc()['c'];
?>
<div class="container py-5">
  <h2>Admin Dashboard</h2>
  <div class="row mt-3">
    <div class="col-md-4"><div class="card p-3">Jobs: <?= $jobsCount ?></div></div>
    <div class="col-md-4"><div class="card p-3">Users: <?= $usersCount ?></div></div>
    <div class="col-md-4"><div class="card p-3">Applications: <?= $appCount ?></div></div>
  </div>
  <hr>
  <a href="jobs.php" class="btn btn-outline-primary">Manage Jobs</a>
  <a href="courses.php" class="btn btn-outline-primary">Manage Courses</a>
  <a href="resources.php" class="btn btn-outline-primary">Manage Resources</a>
  <a href="users.php" class="btn btn-outline-secondary">Manage Users</a>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
