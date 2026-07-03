<?php
require 'config.php';require_login();$user = current_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');$phone = trim($_POST['phone'] ?? '');$address = trim($_POST['address'] ?? '');
    if ($name) { $stmt = $pdo->prepare('UPDATE users SET name=?, phone=?, address=? WHERE id=?');$stmt->execute([$name,$phone,$address,$user['id']]);$_SESSION['flash']='Profile updated.';header('Location: profile.php');exit; }
}
$stmt=$pdo->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC');$stmt->execute([$user['id']]);$orders=$stmt->fetchAll();
$page_title='Profile | VenuB Store';include 'includes/header.php';
?>
<section class="section">
    <div class="section-title"><h2>My Profile</h2><p class="muted">Welcome, <?= e($user['name']) ?></p></div>
    <div class="two-col">
        <form method="post" class="card product-body form-grid"><h3>Edit Profile</h3><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><label>Name<input class="input" name="name" value="<?= e($user['name']) ?>" required></label><label>Email<input class="input" value="<?= e($user['email']) ?>" disabled></label><label>Phone<input class="input" name="phone" value="<?= e($user['phone']) ?>"></label><label>Address<textarea name="address"><?= e($user['address']) ?></textarea></label><button class="btn">Save Profile</button></form>
        <div class="summary"><h3>Account</h3><p><strong>Email:</strong> <?= e($user['email']) ?></p><p><strong>Role:</strong> <?= (int)$user['is_admin'] === 1 ? 'Admin' : 'Customer' ?></p><?php if ((int)$user['is_admin'] === 1): ?><a class="btn full" href="admin/index.php">Open Admin Panel</a><?php endif; ?></div>
    </div>
</section>
<section class="section"><div class="section-title"><h2>My Orders</h2></div><?php if (!$orders): ?><div class="empty">No orders yet.</div><?php else: ?><table class="table"><thead><tr><th>Order</th><th>Date</th><th>Status</th><th>Total</th></tr></thead><tbody><?php foreach($orders as $order): ?><tr><td>#<?= (int)$order['id'] ?></td><td><?= e($order['created_at']) ?></td><td><span class="pill"><?= e($order['status']) ?></span></td><td><?= money($order['total_price']) ?></td></tr><?php endforeach; ?></tbody></table><?php endif; ?></section>
<?php include 'includes/footer.php'; ?>
