<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');$password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');$stmt->execute([$email]);$user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) { $_SESSION['user_id'] = $user['id']; $_SESSION['flash'] = 'Logged in successfully.'; header('Location: profile.php'); exit; }
    $_SESSION['flash'] = 'Invalid email or password.';
}
$page_title = 'Login | VenuB Store';include 'includes/header.php';
?>
<section class="auth"><h1>Login</h1><form method="post" class="form-grid"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><label>Email<input class="input" type="email" name="email" required></label><label>Password<input class="input" type="password" name="password" required></label><button class="btn" type="submit">Login</button></form><p class="muted">Admin demo: admin@example.com / password</p><p class="muted">New customer? <a href="register.php">Register</a></p></section>
<?php include 'includes/footer.php'; ?>
