<?php
require 'config.php';
$page_title = 'VenuB Store | Online Clothing Store';
$stmt = $pdo->query('SELECT * FROM products WHERE featured = 1 ORDER BY created_at DESC LIMIT 8');
$featured = $stmt->fetchAll();
$cats = $pdo->query('SELECT category, COUNT(*) total FROM products GROUP BY category ORDER BY category')->fetchAll();
include 'includes/header.php';
?>
<section class="hero">
    <div class="hero-copy">
        <span class="pill">New season collection</span>
        <h1>Build your fit with confidence.</h1>
        <p>Shop hoodies, tees, denim, shoes, and accessories in a one place.</p>
        <div class="hero-actions">
            <a class="btn" href="shop.php">Shop Collection</a>
            <a class="btn secondary" href="register.php">Create Account</a>
        </div>
    </div>
    <div class="hero-card">
        <div>
            <span class="pill">Featured item</span>
            <h2>Black Hoodie</h2>
            <p>Premium fleece. Streetwear fit. Limited stock.</p>
        </div>
        <img src="assets/images/black-hoodie.svg" alt="Black Hoodie">
    </div>
</section>
<section class="section">
    <div class="section-title"><h2>Categories</h2><a href="shop.php">View all →</a></div>
    <div class="grid">
        <?php foreach ($cats as $cat): ?>
            <a class="card product-body" href="shop.php?category=<?= urlencode($cat['category']) ?>">
                <span class="pill"><?= e($cat['total']) ?> products</span>
                <h3><?= e($cat['category']) ?></h3>
                <p class="muted">Explore <?= e(strtolower($cat['category'])) ?>.</p>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<section class="section">
    <div class="section-title"><h2>Featured Products</h2><a href="shop.php">Shop all →</a></div>
    <div class="grid">
        <?php foreach ($featured as $product): include 'includes/product_card.php'; endforeach; ?>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
