<?php
// admin/add_resource.php
require_once __DIR__ . '/../config/init.php';
if(!isAdmin()){ header('Location: index.php'); exit; }

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $downloads = (int)($_POST['downloads'] ?? 0);
    $rating = floatval($_POST['rating'] ?? 0);
    $time_info = trim($_POST['time_info'] ?? '');
    $format = trim($_POST['format'] ?? '');
    $file_url = trim($_POST['file_url'] ?? '');

    $ins = $mysqli->prepare("INSERT INTO resources (title, category, downloads, rating, time_info, format, file_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $ins->bind_param('siidsss', $title, $category, $downloads, $rating, $time_info, $format, $file_url);
    // Sometimes simpler to cast rating to string to avoid bind type mismatch:
    $rating_str = (string)$rating;
    $ins = $mysqli->prepare("INSERT INTO resources (title, category, downloads, rating, time_info, format, file_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $ins->bind_param('siissss', $title, $category, $downloads, $rating_str, $time_info, $format, $file_url);

    if($ins->execute()){
        header('Location: resources.php');
        exit;
    } else {
        $error = "Insert failed: " . $ins->error;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="container py-5">
  <h2>Add Resource (URL)</h2>
  <?php if(!empty($error)): ?><div class="alert alert-danger"><?= esc($error) ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-2"><input name="title" class="form-control" placeholder="Resource title" required></div>
    <div class="mb-2"><input name="category" class="form-control" placeholder="Category (Aptitude, Resume, etc)"></div>
    <div class="mb-2"><input name="downloads" class="form-control" placeholder="Downloads (number)"></div>
    <div class="mb-2"><input name="rating" class="form-control" placeholder="Rating (e.g. 4.7)"></div>
    <div class="mb-2"><input name="time_info" class="form-control" placeholder="Time info (e.g. 30 min)"></div>
    <div class="mb-2"><input name="format" class="form-control" placeholder="Format (PDF, Video, ZIP)"></div>
    <div class="mb-2"><input name="file_url" class="form-control" placeholder="Resource URL (https://...)"></div>
    <button class="btn btn-primary">Add Resource</button>
    <a href="resources.php" class="btn btn-secondary ms-2">Cancel</a>
  </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
