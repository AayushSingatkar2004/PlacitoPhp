<?php
require_once 'includes/header.php';
$stmt = $mysqli->prepare("SELECT * FROM resources ORDER BY id DESC");
$stmt->execute();
$resources = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<div class="container py-5">
  <h1>Resources</h1>
  <div class="row g-4">
    <?php foreach($resources as $r): ?>
      <div class="col-md-4" data-aos="fade-up">
        <div class="card p-3">
          <div class="d-flex justify-content-between">
            <span class="badge bg-secondary"><?= esc($r['category']) ?></span>
            <span><?= esc($r['format']) ?></span>
          </div>
          <h5><?= esc($r['title']) ?></h5>
          <p class="mb-1">⭐ <?= esc($r['rating']) ?> • <?= esc($r['time_info']) ?></p>
          <?php if($r['file_url']): ?>
            <a class="btn btn-join" href="<?= esc($r['file_url']) ?>" download>Download</a>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
