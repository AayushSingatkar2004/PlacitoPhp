<?php
require_once 'includes/header.php';
$stmt = $mysqli->prepare("SELECT * FROM courses ORDER BY id DESC");
$stmt->execute();
$courses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<div class="container py-5">
  <h1>Our Courses</h1>
  <div class="row g-4">
    <?php foreach($courses as $course): ?>
      <div class="col-md-6">
        <div class="course-card p-3">
          <div class="d-flex justify-content-between">
            <span class="badge bg-info text-dark"><?= esc($course['mode']) ?></span>
            <span class="badge bg-<?= ($course['tag']=='Most Popular'?'primary':'secondary') ?>"><?= esc($course['tag']) ?></span>
          </div>
          <h5><?= esc($course['title']) ?></h5>
          <p class="mb-1">By <?= esc($course['instructor']) ?> • <?= esc($course['duration']) ?></p>
          <p>₹<?= number_format($course['price']) ?> <small class="text-decoration-line-through"><?= number_format($course['discount']) ?></small></p>
          <button class="btn btn-join">Enroll Now 🚀</button>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
