<?php
require_once 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $mysqli->prepare("SELECT * FROM jobs WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();

if(!$job) {
    echo "<div class='container py-5'><h3>Job not found.</h3></div>";
    require_once 'includes/footer.php';
    exit;
}

// handle application POST
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    // file upload
    if(isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/assets/uploads/resumes/';
        if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $filename = time() . '_' . basename($_FILES['resume']['name']);
        $target = $uploadDir . $filename;
        if(move_uploaded_file($_FILES['resume']['tmp_name'], $target)) {
            $pathForDB = 'assets/uploads/resumes/' . $filename;
            $ins = $mysqli->prepare("INSERT INTO applications (job_id, user_name, user_email, resume_path) VALUES (?, ?, ?, ?)");
            $ins->bind_param('isss', $id, $name, $email, $pathForDB);
            $ins->execute();
            // increment applicants
            $upd = $mysqli->prepare("UPDATE jobs SET applicants = applicants + 1 WHERE id = ?");
            $upd->bind_param('i', $id);
            $upd->execute();
            $success = "Application submitted. We'll reach out to you.";
        } else {
            $error = "Failed to upload resume.";
        }
    } else {
        $error = "Please upload a resume file.";
    }
}
?>
<div class="container py-5 job-details">
  <h2 id="job-title"><?= esc($job['title']) ?></h2>
  <h5 class="text-muted"><?= esc($job['company']) ?></h5>
  <p><strong>Location:</strong> <?= esc($job['location']) ?></p>
  <p><strong>Package:</strong> <?= esc($job['salary']) ?></p>
  <p><strong>Description:</strong> <?= nl2br(esc($job['description'])) ?></p>

  <?php if(isset($success)): ?>
    <div class="alert alert-success"><?= esc($success) ?></div>
  <?php elseif(isset($error)): ?>
    <div class="alert alert-danger"><?= esc($error) ?></div>
  <?php endif; ?>

  <h4>Apply for this role</h4>
  <form method="post" enctype="multipart/form-data">
    <div class="mb-3"><input class="form-control" name="name" placeholder="Full name" required></div>
    <div class="mb-3"><input class="form-control" name="email" type="email" placeholder="Email" required></div>
    <div class="mb-3"><input class="form-control" name="resume" type="file" accept=".pdf,.doc,.docx" required></div>
    <button class="btn btn-primary" type="submit">Submit Application</button>
  </form>
</div>
<?php require_once 'includes/footer.php'; ?>
