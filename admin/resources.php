<?php
// admin/resources.php
require_once __DIR__ . '/../config/init.php';
if(!isAdmin()){ header('Location: index.php'); exit; }

// Delete resource if requested
if(isset($_GET['delete'])){
    $del = (int)$_GET['delete'];
    if($del > 0){
        $d = $mysqli->prepare("DELETE FROM resources WHERE id = ?");
        $d->bind_param('i', $del);
        $d->execute();
        header('Location: resources.php');
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';

$res = $mysqli->query("SELECT * FROM resources ORDER BY id DESC");
$resources = $res->fetch_all(MYSQLI_ASSOC);
?>
<div class="container py-5">
  <h2>Manage Resources (URL links)</h2>
  <a href="add_resource.php" class="btn btn-success mb-3">Add Resource</a>
  <table class="table">
    <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Format</th><th>Link</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach($resources as $r): ?>
      <tr>
        <td><?= (int)$r['id'] ?></td>
        <td><?= esc($r['title']) ?></td>
        <td><?= esc($r['category']) ?></td>
        <td><?= esc($r['format']) ?></td>
        <td><a href="<?= esc($r['file_url']) ?>" target="_blank">Open</a></td>
        <td>
          <a href="edit_resource.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
          <a href="resources.php?delete=<?= (int)$r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this resource?')">Delete</a>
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
