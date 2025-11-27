<?php
// admin/courses.php
require_once __DIR__ . '/../config/init.php';
if(!isAdmin()){ header('Location: index.php'); exit; }

// Delete course if requested
if(isset($_GET['delete'])){
    $delId = (int)$_GET['delete'];
    if($delId > 0){
        $d = $mysqli->prepare("DELETE FROM courses WHERE id = ?");
        $d->bind_param('i', $delId);
        $d->execute();
        header('Location: courses.php');
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';

$res = $mysqli->query("SELECT * FROM courses ORDER BY id DESC");
$courses = $res->fetch_all(MYSQLI_ASSOC);
?>
<div class="container py-5">
  <h2>Manage Courses</h2>
  <a href="add_course.php" class="btn btn-success mb-3">Add Course</a>
  <table class="table">
    <thead><tr><th>#</th><th>Title</th><th>Instructor</th><th>Mode</th><th>Price</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach($courses as $c): ?>
      <tr>
        <td><?= (int)$c['id'] ?></td>
        <td><?= esc($c['title']) ?></td>
        <td><?= esc($c['instructor']) ?></td>
        <td><?= esc($c['mode']) ?></td>
        <td>₹<?= number_format($c['price']) ?></td>
        <td>
          <a href="edit_course.php?id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
          <a href="courses.php?delete=<?= (int)$c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this course?')">Delete</a>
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
