<?php
require_once __DIR__ . '/../config/init.php';

if($_SERVER['REQUEST_METHOD']==='POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // admin stored in users table with role=admin
    $stmt = $mysqli->prepare("SELECT id, password, full_name FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
    // NOTE: here we are using email as admin username. You could create separate admin table if preferred.
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if($res && password_verify($password, $res['password'])) {
        $_SESSION['user_id'] = $res['id'];
        $_SESSION['user_role'] = 'admin';
        $_SESSION['user_name'] = $res['full_name'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Invalid admin credentials.";
    }
}
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container py-5">
  <h2>Admin Login</h2>
  <?php if(isset($error)): ?><div class="alert alert-danger"><?= esc($error) ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><input class="form-control" name="username" placeholder="Admin email" required></div>
    <div class="mb-3"><input class="form-control" name="password" type="password" required></div>
    <button class="btn btn-primary" type="submit">Login</button>
  </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
