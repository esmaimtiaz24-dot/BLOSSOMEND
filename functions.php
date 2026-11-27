<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';

function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function money(float|string $amount): string { return 'Rs. ' . number_format((float)$amount, 0); }
function url(string $path = ''): string { return BASE_URL . ($path !== '' ? '/' . ltrim($path, '/') : ''); }
function redirect(string $path): never { header('Location: ' . url($path)); exit; }
function csrf_token(): string {
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
}
function verify_csrf(): void {
    $posted = (string)($_POST['_csrf'] ?? '');
    if (!$posted || !hash_equals((string)($_SESSION['_csrf'] ?? ''), $posted)) {
        http_response_code(419); exit('Your session expired. Go back and refresh the page.');
    }
}
function flash(string $type, string $message): void { $_SESSION['_flash'] = ['type'=>$type, 'message'=>$message]; }
function get_flash(): ?array { $v = $_SESSION['_flash'] ?? null; unset($_SESSION['_flash']); return $v; }
function cart_count(): int {
    $count = 0;
    foreach (($_SESSION['cart'] ?? []) as $sizes) foreach ($sizes as $qty) $count += (int)$qty;
    return $count;
}
function cart_items(): array {
    $cart = $_SESSION['cart'] ?? [];
    if (!$cart) return [];
    $ids = array_values(array_unique(array_map('intval', array_keys($cart))));
    if (!$ids) return [];
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare("SELECT * FROM products WHERE id IN ($marks)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();
    $items = [];
    foreach ($products as $p) {
        foreach (($cart[$p['id']] ?? []) as $size => $qty) {
            $qty = max(0, (int)$qty);
            if (!$qty) continue;
            $price = $size === 'Large' ? (float)$p['large_price'] : (float)$p['medium_price'];
            $items[] = ['product'=>$p, 'size'=>$size === 'Large' ? 'Large' : 'Medium', 'qty'=>$qty, 'price'=>$price, 'subtotal'=>$price*$qty];
        }
    }
    return $items;
}
function cart_total(): float { return array_sum(array_column(cart_items(), 'subtotal')); }
function require_admin(): void { if (empty($_SESSION['admin_id'])) { flash('warning', 'Please sign in to access the admin panel.'); redirect('admin/login.php'); } }
function image_url(string $path): string { return url($path); }
function wa_link(string $message = ''): string { return 'https://wa.me/' . WHATSAPP_NUMBER . ($message ? '?text=' . rawurlencode($message) : ''); }
