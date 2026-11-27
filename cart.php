<?php
require_once __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string)($_POST['action'] ?? '');
    $id = (int)($_POST['product_id'] ?? 0);
    $size = (($_POST['size'] ?? 'Medium') === 'Large') ? 'Large' : 'Medium';
    if ($action === 'add') {
        $stmt = db()->prepare("SELECT id,name,stock,status FROM products WHERE id=?"); $stmt->execute([$id]); $p = $stmt->fetch();
        if (!$p || $p['status'] !== 'active') { flash('danger', 'This product is not currently available.'); }
        elseif ((int)$p['stock'] < 1) { flash('warning', 'Sorry, this piece is currently out of stock.'); }
        else {
            $_SESSION['cart'][$id][$size] = min((int)$p['stock'], (int)($_SESSION['cart'][$id][$size] ?? 0) + 1);
            flash('success', $p['name'] . ' added to your bag.');
        }
    } elseif ($action === 'update') {
        $qty = max(0, min(99, (int)($_POST['quantity'] ?? 1)));
        if ($qty === 0) unset($_SESSION['cart'][$id][$size]);
        else $_SESSION['cart'][$id][$size] = $qty;
        if (empty($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
        flash('success', 'Your bag has been updated.');
    } elseif ($action === 'remove') {
        unset($_SESSION['cart'][$id][$size]); if (empty($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
        flash('success', 'Item removed from your bag.');
    }
    redirect('cart.php');
}
$pageTitle = 'Your Shopping Bag';
$items = cart_items(); $total = cart_total();
include __DIR__ . '/includes/header.php';
?>
<main class="inner-page"><div class="container"><div class="inner-heading"><span class="eyebrow">A FEW LOVELY THINGS</span><h1>Your shopping <em>bag.</em></h1><p>Every little treasure is made with care.</p></div>
<?php if (!$items): ?><div class="empty-cart"><div class="empty-bag-icon"><i class="bi bi-bag-heart"></i></div><h2>Your bag is waiting for a little joy.</h2><p>Take a look around and add something handmade to your day.</p><a href="<?= url('index.php#shop') ?>" class="btn btn-plum">Explore the collection <i class="bi bi-arrow-right ms-2"></i></a></div><?php else: ?>
<div class="row g-4 align-items-start"><div class="col-lg-8"><div class="cart-list"><?php foreach ($items as $item): $p=$item['product']; ?><div class="cart-item"><img src="<?= image_url($p['image']) ?>" alt="<?= e($p['name']) ?>"><div class="cart-item-main"><span class="product-category"><?= e($p['category']) ?></span><h3><?= e($p['name']) ?></h3><div class="cart-meta">Size: <strong><?= e($item['size']) ?></strong> <span>·</span> <?= money($item['price']) ?></div><form method="post" class="cart-update"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="update"><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="size" value="<?= e($item['size']) ?>"><label>Qty <input type="number" name="quantity" min="0" max="99" value="<?= (int)$item['qty'] ?>"></label><button type="submit" class="link-button">Update</button></form></div><div class="cart-item-end"><strong><?= money($item['subtotal']) ?></strong><form method="post"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>"><input type="hidden" name="size" value="<?= e($item['size']) ?>"><button class="remove-button" type="submit" aria-label="Remove item"><i class="bi bi-trash3"></i> Remove</button></form></div></div><?php endforeach; ?></div><a class="continue-link" href="<?= url('index.php#shop') ?>"><i class="bi bi-arrow-left"></i> Continue shopping</a></div><div class="col-lg-4"><aside class="summary-card"><span class="eyebrow">YOUR LITTLE CHECKOUT</span><h3>Order summary</h3><div class="summary-line"><span>Items (<?= cart_count() ?>)</span><strong><?= money($total) ?></strong></div><div class="summary-line"><span>Delivery</span><span>Confirmed after order</span></div><hr><div class="summary-total"><span>Total</span><strong><?= money($total) ?></strong></div><p>Delivery charges will be confirmed with you before dispatch.</p><a class="btn btn-plum w-100" href="<?= url('checkout.php') ?>">Continue to checkout <i class="bi bi-arrow-right ms-2"></i></a><div class="secure-note"><i class="bi bi-heart-fill"></i> Packed with love, just for you.</div></aside></div></div><?php endif; ?></div></main>
<?php include __DIR__ . '/includes/footer.php'; ?>
