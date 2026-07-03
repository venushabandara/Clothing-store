<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');$email = trim($_POST['email'] ?? '');$password = $_POST['password'] ?? ''; $confirm = $_POST['confirm'] ?? '';
    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6 || $password !== $confirm) {
        $_SESSION['flash'] = 'Please enter valid details. Password must be 6+ characters and match confirmation.';
    } else {
        try { $stmt = $pdo->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');$stmt->execute([$name,$email,password_hash($password, PASSWORD_DEFAULT)]);$_SESSION['user_id'] = $pdo->lastInsertId();$_SESSION['flash'] = 'Account created. Welcome!';header('Location: profile.php');exit; }
        catch (PDOException $e) { $_SESSION['flash'] = 'Email already exists.'; }
    }
}
$page_title = 'Register | VenuB Store';include 'includes/header.php';
?>
<section class="auth"><h1>Create Account</h1><form method="post" class="form-grid"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><label>Name<input class="input" name="name" required></label><label>Email<input class="input" type="email" name="email" required></label><label>Password<input class="input" type="password" name="password" minlength="6" required></label><label>Confirm Password<input class="input" type="password" name="confirm" minlength="6" required></label><button class="btn" type="submit">Register</button></form><p class="muted">Already have an account? <a href="login.php">Login</a></p></section>
<?php include 'includes/footer.php'; ?>
