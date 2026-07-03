<?php $user = current_user(); $base = $base_path ?? ''; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title ?? 'VenuB Store') ?></title>
    <link rel="stylesheet" href="<?= e($base) ?>assets/style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= e($base) ?>index.php">VenuB<span>Store</span></a>
    <button class="nav-toggle" aria-label="Toggle menu">☰</button>
    <nav class="nav">
        <a href="<?= e($base) ?>index.php">Home</a>
        <a href="<?= e($base) ?>shop.php">Shop</a>
        <a href="<?= e($base) ?>cart.php">Cart <span class="badge"><?= cart_count() ?></span></a>
        <?php if ($user): ?>
            <a href="<?= e($base) ?>profile.php">Profile</a>
            <?php if ((int)$user['is_admin'] === 1): ?><a href="<?= e($base) ?>admin/index.php">Admin</a><?php endif; ?>
            <a href="<?= e($base) ?>logout.php">Logout</a>
        <?php else: ?>
            <a href="<?= e($base) ?>login.php">Login</a>
            <a class="btn small" href="<?= e($base) ?>register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main>
<?php if ($msg = flash()): ?>
    <div class="flash"><?= e($msg) ?></div>
<?php endif; ?>
