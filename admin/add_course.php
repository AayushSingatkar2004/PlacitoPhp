<?php
// admin/add_course.php
require_once __DIR__ . '/../config/init.php';
if (!isAdmin()) { 
    header('Location: index.php'); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title      = trim($_POST['title'] ?? '');
    $mode       = trim($_POST['mode'] ?? '');
    $level      = trim($_POST['level'] ?? '');
    $instructor = trim($_POST['instructor'] ?? '');
    $duration   = trim($_POST['duration'] ?? '');
    $lessons    = (int)($_POST['lessons'] ?? 0);
    $students   = (int)($_POST['students'] ?? 0);
    $rating     = floatval($_POST['rating'] ?? 0);
    $price      = (int)($_POST['price'] ?? 0);
    $discount   = (int)($_POST['discount'] ?? 0);
    $tag        = trim($_POST['tag'] ?? '');

    // Prepare ONCE (correct)
    $stmt = $mysqli->prepare("
        INSERT INTO courses 
        (title, mode, level, instructor, duration, lessons, students, rating, price, discount, tag)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    // type string: s s s s s i i d i i s  (11 params)
    $stmt->bind_param(
        "sssssiidiis",
        $title,
        $mode,
        $level,
        $instructor,
        $duration,
        $lessons,
        $students,
        $rating,
        $price,
        $discount,
        $tag
    );

    if ($stmt->execute()) {
        header("Location: courses.php");
        exit;
    } else {
        $error = "Insert failed: " . $stmt->error;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">
  <h2>Add Course</h2>
  <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= esc($error) ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="mb-2"><input name="title" class="form-control" placeholder="Course title" required></div>
    <div class="mb-2"><input name="mode" class="form-control" placeholder="Mode (Online/Offline/Hybrid)"></div>
    <div class="mb-2"><input name="level" class="form-control" placeholder="Level"></div>
    <div class="mb-2"><input name="instructor" class="form-control" placeholder="Instructor"></div>
    <div class="mb-2"><input name="duration" class="form-control" placeholder="Duration (e.g. 6 weeks)"></div>
    <div class="mb-2"><input name="lessons" class="form-control" placeholder="Lessons (number)"></div>
    <div class="mb-2"><input name="students" class="form-control" placeholder="Students (number)"></div>
    <div class="mb-2"><input name="rating" class="form-control" placeholder="Rating (e.g. 4.7)"></div>
    <div class="mb-2"><input name="price" class="form-control" placeholder="Price"></div>
    <div class="mb-2"><input name="discount" class="form-control" placeholder="Discount"></div>
    <div class="mb-2"><input name="tag" class="form-control" placeholder="Tag (Most Popular, New, etc)"></div>

    <button class="btn btn-primary">Add Course</button>
    <a href="courses.php" class="btn btn-secondary ms-2">Cancel</a>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
