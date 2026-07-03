<?php
require 'config.php';require 'includes/cart_helpers.php';require_login();
$user = current_user();$items = get_cart_items();
if (!$items) { $_SESSION['flash'] = 'Your cart is empty.'; header('Location: cart.php'); exit; }
$subtotal = cart_subtotal($items);$shipping = 5;$tax = $subtotal * 0.05;$total = $subtotal + $shipping + $tax;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');$email = trim($_POST['email'] ?? '');$phone = trim($_POST['phone'] ?? '');$address = trim($_POST['address'] ?? '');
    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$phone || !$address) {
        $_SESSION['flash'] = 'Please complete all checkout fields correctly.'; header('Location: checkout.php'); exit;
    }
    try {
        $pdo->beginTransaction();
        foreach ($items as $item) {
            $stmt = $pdo->prepare('SELECT stock FROM products WHERE id = ? FOR UPDATE');$stmt->execute([$item['id']]);$stock = (int)$stmt->fetchColumn();
            if ($stock < (int)$item['cart_quantity']) throw new Exception($item['name'] . ' does not have enough stock.');
        }
        $stmt = $pdo->prepare('INSERT INTO orders (user_id,total_price,shipping_price,tax_price,shipping_name,shipping_email,shipping_phone,shipping_address,payment_method,status) VALUES (?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute([$user['id'],$total,$shipping,$tax,$name,$email,$phone,$address,'Fake Payment','Paid']);
        $orderId = (int)$pdo->lastInsertId();
        foreach ($items as $item) {
            $stmt = $pdo->prepare('INSERT INTO order_items (order_id,product_id,product_name,size,color,quantity,price) VALUES (?,?,?,?,?,?,?)');
            $stmt->execute([$orderId,$item['id'],$item['name'],$item['cart_size'],$item['cart_color'],$item['cart_quantity'],$item['price']]);
            $stmt = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');$stmt->execute([$item['cart_quantity'],$item['id']]);
        }
        $pdo->commit();unset($_SESSION['cart'], $_SESSION['cart_meta']);$_SESSION['flash'] = 'Payment successful. Order #' . $orderId . ' created.';header('Location: profile.php');exit;
    } catch (Exception $e) { $pdo->rollBack(); $_SESSION['flash'] = $e->getMessage(); header('Location: checkout.php'); exit; }
}
$page_title = 'Checkout | VenuB Store';include 'includes/header.php';
?>
<section class="section two-col">
    <form method="post" class="card product-body form-grid">
        <h2>Shipping & Fake Payment</h2><p class="muted">Learning mode: clicking Pay Now creates a paid order without a real gateway.</p>
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <label>Name<input class="input" name="name" value="<?= e($user['name']) ?>" required></label>
        <label>Email<input class="input" type="email" name="email" value="<?= e($user['email']) ?>" required></label>
        <label>Phone<input class="input" name="phone" value="<?= e($user['phone']) ?>" required></label>
        <label>Shipping Address<textarea name="address" required><?= e($user['address']) ?></textarea></label>
        <button class="btn" type="submit">Pay Now</button>
    </form>
    <aside class="summary"><h3>Order Summary</h3><?php foreach ($items as $item): ?><div class="summary-row"><span><?= e($item['name']) ?> × <?= (int)$item['cart_quantity'] ?></span><strong><?= money($item['line_total']) ?></strong></div><?php endforeach; ?><div class="summary-row"><span>Shipping</span><strong><?= money($shipping) ?></strong></div><div class="summary-row"><span>Tax</span><strong><?= money($tax) ?></strong></div><div class="summary-row total"><span>Total</span><span><?= money($total) ?></span></div></aside>
</section>
<?php include 'includes/footer.php'; ?>
