<?php
// admin/users.php
require_once __DIR__ . '/../config/init.php';
if(!isAdmin()){ header('Location: index.php'); exit; }

// Delete user if requested (do not allow deleting yourself)
if(isset($_GET['delete'])){
    $delId = (int)$_GET['delete'];
    if($delId > 0 && $delId !== (int)$_SESSION['user_id']){
        $d = $mysqli->prepare("DELETE FROM users WHERE id = ?");
        $d->bind_param('i', $delId);
        $d->execute();
    }
    header('Location: users.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';

$res = $mysqli->query("SELECT id, full_name, email, role, created_at FROM users ORDER BY created_at DESC");
$users = $res->fetch_all(MYSQLI_ASSOC);
?>
<div class="container py-5">
  <h2>Manage Users</h2>
  <table class="table">
    <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach($users as $u): ?>
      <tr>
        <td><?= (int)$u['id'] ?></td>
        <td><?= esc($u['full_name']) ?></td>
        <td><?= esc($u['email']) ?></td>
        <td><?= esc($u['role']) ?></td>
        <td><?= esc($u['created_at']) ?></td>
        <td>
          <?php if((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
            <a href="users.php?delete=<?= (int)$u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
          <?php else: ?>
            <span class="text-muted">—</span>
          <?php endif; ?>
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
