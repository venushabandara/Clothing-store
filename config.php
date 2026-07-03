<?php
// Database configuration for XAMPP/MySQL.
// 1) Create a database named `clothing_store`
// 2) Import database.sql
// 3) Edit these values if your MySQL username/password differs.

declare(strict_types=1);

session_start();

const DB_HOST = 'localhost';
const DB_NAME = 'clothing_store';
const DB_USER = 'root';
const DB_PASS = '';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed. Check config.php and import database.sql. Error: ' . htmlspecialchars($e->getMessage()));
}

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function current_user(): ?array
{
    global $pdo;
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT id, name, email, is_admin, address, phone FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}

function require_login(): void
{
    if (!current_user()) {
        $_SESSION['flash'] = 'Please log in first.';
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void
{
    $user = current_user();
    if (!$user || (int)$user['is_admin'] !== 1) {
        http_response_code(403);
        die('Access denied. Admin only.');
    }
}

function flash(): ?string
{
    if (!empty($_SESSION['flash'])) {
        $msg = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $msg;
    }
    return null;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        die('Invalid CSRF token. Refresh the page and try again.');
    }
}

function money(float|int|string $amount): string
{
    return 'Rs.' . number_format((float)$amount, 2);
}

function cart_count(): int
{
    return array_sum($_SESSION['cart'] ?? []);
}
