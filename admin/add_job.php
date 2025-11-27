<?php
require_once __DIR__ . '/../config/init.php';
if(!isAdmin()) { header('Location: index.php'); exit; }

if($_SERVER['REQUEST_METHOD']==='POST') {
    $title=$_POST['title']; $company=$_POST['company']; $location=$_POST['location'];
    $salary=$_POST['salary']; $job_type=$_POST['job_type']; $category=$_POST['category'];
    $description=$_POST['description'];
    $ins = $mysqli->prepare("INSERT INTO jobs (title, company, location, salary, job_type, category, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $ins->bind_param('sssssss',$title,$company,$location,$salary,$job_type,$category,$description);
    if($ins->execute()) header('Location: jobs.php');
    else $error = $ins->error;
}
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container py-5">
  <h2>Add Job</h2>
  <?php if(isset($error)): ?><div class="alert alert-danger"><?=esc($error)?></div><?php endif; ?>
  <form method="post">
    <div class="mb-2"><input name="title" class="form-control" placeholder="Title" required></div>
    <div class="mb-2"><input name="company" class="form-control" placeholder="Company" required></div>
    <div class="mb-2"><input name="location" class="form-control" placeholder="Location"></div>
    <div class="mb-2"><input name="salary" class="form-control" placeholder="Salary"></div>
    <div class="mb-2"><input name="job_type" class="form-control" placeholder="Job Type (Full-time/Internship/Remote)"></div>
    <div class="mb-2"><input name="category" class="form-control" placeholder="Category"></div>
    <div class="mb-2"><textarea name="description" class="form-control" placeholder="Description"></textarea></div>
    <button class="btn btn-primary">Add</button>
  </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
