<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

include("../config/db.php");

// Get course ID
if (!isset($_GET['id'])) {
    die("Course ID missing.");
}
$id = intval($_GET['id']);

// Fetch existing course
$query = "SELECT * FROM courses WHERE id = $id";
$result = mysqli_query($conn, $query);
$course = mysqli_fetch_assoc($result);

if (!$course) {
    die("Course not found.");
}

// Update course on form submit
if (isset($_POST['update_course'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $instructor = mysqli_real_escape_string($conn, $_POST['instructor']);
    $price = floatval($_POST['price']);
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url']);

    $update = "UPDATE courses SET 
                title = '$title', 
                description = '$description',
                instructor = '$instructor',
                price = '$price',
                image_url = '$image_url'
               WHERE id = $id";

    if (mysqli_query($conn, $update)) {
        header("Location: courses.php?msg=updated");
        exit;
    } else {
        echo "Error updating course.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body>
<?php include("header.php"); ?>

<div class="container mt-4">
    <h2>Edit Course</h2>

    <form method="POST">
        
        <label class="form-label">Course Title</label>
        <input type="text" name="title" class="form-control" required value="<?= $course['title']; ?>">

        <label class="form-label mt-3">Description</label>
        <textarea name="description" class="form-control" required><?= $course['description']; ?></textarea>

        <label class="form-label mt-3">Instructor Name</label>
        <input type="text" name="instructor" class="form-control" required value="<?= $course['instructor']; ?>">

        <label class="form-label mt-3">Price (₹)</label>
        <input type="number" step="0.01" name="price" class="form-control" required value="<?= $course['price']; ?>">

        <label class="form-label mt-3">Image URL</label>
        <input type="text" name="image_url" class="form-control" value="<?= $course['image_url']; ?>">

        <button name="update_course" class="btn btn-primary mt-4">Update Course</button>
        <a href="courses.php" class="btn btn-secondary mt-4">Cancel</a>

    </form>
</div>

</body>
</html>
