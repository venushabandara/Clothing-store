<?php
require 'config.php';require 'includes/cart_helpers.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['product_id'] ?? 0);
    if ($action === 'update' && $id) {
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        $stmt = $pdo->prepare('SELECT stock FROM products WHERE id = ?');$stmt->execute([$id]);$stock = (int)$stmt->fetchColumn();
        $_SESSION['cart'][$id] = min($qty, $stock);
        $_SESSION['flash'] = 'Cart updated.';
    }
    if ($action === 'remove' && $id) {
        unset($_SESSION['cart'][$id], $_SESSION['cart_meta'][$id]);
        $_SESSION['flash'] = 'Item removed.';
    }
    if ($action === 'clear') {
        unset($_SESSION['cart'], $_SESSION['cart_meta']);
        $_SESSION['flash'] = 'Cart cleared.';
    }
    header('Location: cart.php');exit;
}
$items = get_cart_items();$subtotal = cart_subtotal($items);$shipping = $subtotal > 0 ? 5 : 0;$tax = $subtotal * 0.05;$total = $subtotal + $shipping + $tax;
$page_title = 'Cart | VenuB Store';include 'includes/header.php';
?>
<section class="section">
    <div class="section-title"><h2>Your Cart</h2><a href="shop.php">Continue shopping →</a></div>
    <?php if (!$items): ?><div class="empty"><h3>Your cart is empty</h3><p class="muted">Add products from the shop to begin checkout.</p><a class="btn" href="shop.php">Shop Now</a></div><?php else: ?>
    <div class="two-col">
        <div>
            <table class="table"><thead><tr><th>Product</th><th>Options</th><th>Price</th><th>Qty</th><th>Total</th><th></th></tr></thead><tbody>
                <?php foreach ($items as $item): ?><tr>
                    <td><img class="cart-img" src="<?= e($item['image']) ?>" alt=""><strong><?= e($item['name']) ?></strong></td>
                    <td><?= e($item['cart_size']) ?> / <?= e($item['cart_color']) ?></td><td><?= money($item['price']) ?></td>
                    <td><form method="post" style="display:flex;gap:8px"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="update"><input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>"><input class="input" style="width:82px" type="number" min="1" max="<?= (int)$item['stock'] ?>" name="quantity" value="<?= (int)$item['cart_quantity'] ?>"><button class="btn small">Save</button></form></td>
                    <td><?= money($item['line_total']) ?></td>
                    <td><form method="post"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>"><button class="btn danger small" data-confirm="Remove this item?">Remove</button></form></td>
                </tr><?php endforeach; ?>
            </tbody></table>
        </div>
        <aside class="summary"><h3>Order Summary</h3><div class="summary-row"><span>Subtotal</span><strong><?= money($subtotal) ?></strong></div><div class="summary-row"><span>Shipping</span><strong><?= money($shipping) ?></strong></div><div class="summary-row"><span>Tax 5%</span><strong><?= money($tax) ?></strong></div><div class="summary-row total"><span>Total</span><span><?= money($total) ?></span></div><a class="btn full" href="checkout.php">Checkout</a><form method="post" style="margin-top:10px"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="clear"><button class="btn secondary full" data-confirm="Clear cart?">Clear Cart</button></form></aside>
    </div><?php endif; ?>
</section>
<?php include 'includes/footer.php'; ?>
