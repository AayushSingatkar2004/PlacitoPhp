<?php
// setup/setup_admin.php
echo "<h3>Admin creation utility</h3>";
require_once __DIR__ . '/../config/db.php';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $email = trim($_POST['email']);
    $name = trim($_POST['name']) ?: 'Admin';
    $pass = $_POST['password'];
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $mysqli->prepare("INSERT INTO users (full_name,email,password,role) VALUES (?,?,?,'admin')");
    $stmt->bind_param('sss', $name, $email, $hash);
    if($stmt->execute()) echo "Admin created. <a href='../admin/index.php'>Go to admin login</a>";
    else echo "Error: ". $stmt->error;
    exit;
}
?>
<form method="post">
  <div><label>Admin email: <input name="email" required></label></div>
  <div><label>Admin name: <input name="name"></label></div>
  <div><label>Password: <input name="password" type="password" required></label></div>
  <div><button type="submit">Create Admin</button></div>
</form>
