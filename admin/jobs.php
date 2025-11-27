<?php
require_once __DIR__ . '/../config/init.php';
if(!isAdmin()) { header('Location: index.php'); exit; }

// delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $d = $mysqli->prepare("DELETE FROM jobs WHERE id = ?");
    $d->bind_param('i',$id);
    $d->execute();
    header('Location: jobs.php');
    exit;
}
require_once __DIR__ . '/../includes/header.php';
$rows = $mysqli->query("SELECT * FROM jobs ORDER BY posted_time DESC")->fetch_all(MYSQLI_ASSOC);
?>
<div class="container py-5">
  <h2>Manage Jobs</h2>
  <a class="btn btn-success mb-3" href="add_job.php">Add Job</a>
  <table class="table">
    <thead><tr><th>#</th><th>Title</th><th>Company</th><th>Location</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach($rows as $r): ?>
      <tr>
        <td><?= (int)$r['id'] ?></td>
        <td><?= esc($r['title']) ?></td>
        <td><?= esc($r['company']) ?></td>
        <td><?= esc($r['location']) ?></td>
        <td>
          <a href="edit_job.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
          <a href="jobs.php?delete=<?= (int)$r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <div>
      <a class="btn btn-sm btn-primary" href="dashboard.php">Go Back</a>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
