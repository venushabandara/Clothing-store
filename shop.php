<?php
require 'config.php';
$page_title = 'Shop | VenuB Store';
$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$sort = $_GET['sort'] ?? 'newest';
$where = [];$params = [];
if ($search !== '') { $where[] = '(name LIKE ? OR description LIKE ?)'; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($category !== '') { $where[] = 'category = ?'; $params[] = $category; }
$order = match($sort) { 'price_asc' => 'price ASC', 'price_desc' => 'price DESC', 'name' => 'name ASC', default => 'created_at DESC' };
$sql = 'SELECT * FROM products' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY $order";
$stmt = $pdo->prepare($sql);$stmt->execute($params);$products = $stmt->fetchAll();
$categories = $pdo->query('SELECT DISTINCT category FROM products ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
include 'includes/header.php';
?>
<section class="section">
    <div class="section-title"><h2>Shop</h2><p class="muted"><?= count($products) ?> products found</p></div>
    <form class="filters" method="get">
        <input class="input" name="search" value="<?= e($search) ?>" placeholder="Search products...">
        <select name="category"><option value="">All Categories</option><?php foreach ($categories as $cat): ?><option <?= $category===$cat?'selected':'' ?> value="<?= e($cat) ?>"><?= e($cat) ?></option><?php endforeach; ?></select>
        <select name="sort"><option value="newest">Newest</option><option value="price_asc" <?= $sort==='price_asc'?'selected':'' ?>>Price low to high</option><option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Price high to low</option><option value="name" <?= $sort==='name'?'selected':'' ?>>Name</option></select>
        <button class="btn" type="submit">Filter</button>
    </form>
    <?php if (!$products): ?><div class="empty">No products matched your search.</div><?php else: ?>
    <div class="grid"><?php foreach ($products as $product): include 'includes/product_card.php'; endforeach; ?></div>
    <?php endif; ?>
</section>
<?php include 'includes/footer.php'; ?>
