<article class="card product-card">
    <a class="product-img" href="product.php?id=<?= (int)$product['id'] ?>">
        <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>">
    </a>
    <div class="product-body">
        <span class="pill"><?= e($product['category']) ?></span>
        <a class="product-title" href="product.php?id=<?= (int)$product['id'] ?>"><?= e($product['name']) ?></a>
        <div class="price"><?= money($product['price']) ?></div>
        <p class="muted">Stock: <?= (int)$product['stock'] ?></p>
        <a class="btn small" href="product.php?id=<?= (int)$product['id'] ?>">View Details</a>
    </div>
</article>
