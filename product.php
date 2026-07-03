<?php
require 'config.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');$stmt->execute([$id]);$product = $stmt->fetch();
if (!$product) { http_response_code(404); die('Product not found.'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $qty = max(1, (int)($_POST['quantity'] ?? 1));
    $size = trim($_POST['size'] ?? '');
    $color = trim($_POST['color'] ?? '');
    if ((int)$product['stock'] <= 0) {
        $_SESSION['flash'] = 'This product is out of stock.';
    } else {
        $qty = min($qty, (int)$product['stock']);
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
        if ($_SESSION['cart'][$id] > (int)$product['stock']) $_SESSION['cart'][$id] = (int)$product['stock'];
        $_SESSION['cart_meta'][$id] = ['size' => $size, 'color' => $color];
        $_SESSION['flash'] = 'Product added to cart.';
    }
    header('Location: cart.php');exit;
}
$page_title = $product['name'] . ' | VenuB Store';
$sizes = array_map('trim', explode(',', $product['sizes']));
$colors = array_map('trim', explode(',', $product['colors']));
include 'includes/header.php';
?>
<section class="section product-detail">
    <div class="detail-img"><img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>"></div>
    <div class="detail-panel">
        <span class="pill"><?= e($product['category']) ?></span>
        <h1><?= e($product['name']) ?></h1>
        <div class="price"><?= money($product['price']) ?></div>
        <p class="muted"><?= e($product['description']) ?></p>
        <p><strong>Stock:</strong> <?= (int)$product['stock'] > 0 ? (int)$product['stock'] : 'Out of Stock' ?></p>
        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <label>Size<select name="size" required><?php foreach ($sizes as $size): ?><option value="<?= e($size) ?>"><?= e($size) ?></option><?php endforeach; ?></select></label>
            <label>Color<select name="color" required><?php foreach ($colors as $color): ?><option value="<?= e($color) ?>"><?= e($color) ?></option><?php endforeach; ?></select></label>
            <label>Quantity<input class="input" type="number" name="quantity" value="1" min="1" max="<?= (int)$product['stock'] ?>"></label>
            <button class="btn" type="submit" <?= (int)$product['stock'] <= 0 ? 'disabled' : '' ?>><?= (int)$product['stock'] > 0 ? 'Add to Cart' : 'Out of Stock' ?></button>
        </form>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
