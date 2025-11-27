<?php
require_once __DIR__ . '/../config/init.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT id, password, role, full_name FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param('s',$email);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if($res && password_verify($pass, $res['password'])) {
        $_SESSION['user_id'] = $res['id'];
        $_SESSION['user_role'] = $res['role'];
        $_SESSION['user_name'] = $res['full_name'];
        header('Location: /placito/index.php');
        exit;
    } else {
        $error = "Invalid credentials.";
    }
}
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container py-5">
  <h2>Login</h2>
  <?php if(isset($_GET['registered'])): ?>
    <div class="alert alert-success">Registration complete. Please log in.</div>
  <?php endif; ?>
  <?php if(isset($error)): ?><div class="alert alert-danger"><?= esc($error) ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><input class="form-control" name="email" type="email" placeholder="Email" required></div>
    <div class="mb-3"><input class="form-control" name="password" type="password" placeholder="Password" required></div>
    <button class="btn btn-primary" type="submit">Login</button>
  </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
