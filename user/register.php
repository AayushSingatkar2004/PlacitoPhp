<?php
require_once __DIR__ . '/../config/init.php';

if($_SERVER['REQUEST_METHOD']==='POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    // check existing
    $check = $mysqli->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
    $check->bind_param('s',$email);
    $check->execute();
    if($check->get_result()->num_rows>0) {
        $error = "Email already registered.";
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $ins = $mysqli->prepare("INSERT INTO users (full_name,email,password,role) VALUES (?,?,?, 'user')");
        $ins->bind_param('sss', $name, $email, $hash);
        if($ins->execute()) {
            header('Location: /placito/user/login.php?registered=1');
            exit;
        } else {
            $error = "Registration failed.";
        }
    }
}
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container py-5">
  <h2>Register</h2>
  <?php if(isset($error)): ?><div class="alert alert-danger"><?= esc($error) ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><input class="form-control" name="name" required placeholder="Full name"></div>
    <div class="mb-3"><input class="form-control" name="email" type="email" required placeholder="Email"></div>
    <div class="mb-3"><input class="form-control" name="password" type="password" required placeholder="Password"></div>
    <button class="btn btn-primary" type="submit">Register</button>
  </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
