<?php
function get_cart_items(): array
{
    global $pdo;
    $cart = $_SESSION['cart'] ?? [];
    if (!$cart) return [];
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();
    $items = [];
    foreach ($products as $product) {
        $id = (int)$product['id'];
        $meta = $_SESSION['cart_meta'][$id] ?? ['size' => '', 'color' => ''];
        $qty = min((int)$cart[$id], (int)$product['stock']);
        if ($qty <= 0) continue;
        $product['cart_quantity'] = $qty;
        $product['cart_size'] = $meta['size'] ?? '';
        $product['cart_color'] = $meta['color'] ?? '';
        $product['line_total'] = $qty * (float)$product['price'];
        $items[] = $product;
    }
    return $items;
}

function cart_subtotal(array $items): float
{
    return array_reduce($items, fn($sum, $item) => $sum + (float)$item['line_total'], 0.0);
}
