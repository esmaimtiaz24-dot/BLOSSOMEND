<?php
require_once __DIR__ . '/includes/functions.php';
$items = cart_items();
if (!$items) { flash('warning', 'Your bag is empty.'); redirect('cart.php'); }
$errors = []; $success = false; $orderNumber = ''; $whatsappMessage = '';
$values = ['customer_name'=>'','phone'=>'','email'=>'','city'=>'','address'=>'','payment_method'=>'Cash on Delivery','notes'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($values as $key => $default) $values[$key] = trim((string)($_POST[$key] ?? $default));
    if ($values['customer_name'] === '' || strlen($values['customer_name']) < 2) $errors[] = 'Please enter your full name.';
    $digits = preg_replace('/\D+/', '', $values['phone']);
    if (strlen((string)$digits) < 10 || strlen((string)$digits) > 15) $errors[] = 'Please enter a valid phone number.';
    if ($values['email'] !== '' && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if ($values['city'] === '') $errors[] = 'Please enter your city.';
    if ($values['address'] === '') $errors[] = 'Please enter your complete delivery address.';
    $allowedPayments = ['Cash on Delivery','Easypaisa','JazzCash'];
    if (!in_array($values['payment_method'], $allowedPayments, true)) $values['payment_method'] = 'Cash on Delivery';
    if (!$errors) {
        try {
            $pdo = db(); $pdo->beginTransaction();
            $freshItems = cart_items(); $total = 0.0;
            foreach ($freshItems as $it) {
                if ($it['product']['status'] !== 'active' || (int)$it['product']['stock'] < $it['qty']) throw new RuntimeException('One of your selected products is no longer available in the requested quantity. Please update your bag.');
                $total += $it['subtotal'];
            }
            $orderNumber = 'BLOOM-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
            $stmt = $pdo->prepare('INSERT INTO orders (order_number, customer_name, phone, email, city, address, notes, payment_method, total_amount, status) VALUES (?,?,?,?,?,?,?,?,?,?)');
            $stmt->execute([$orderNumber,$values['customer_name'],$values['phone'],$values['email'] ?: null,$values['city'],$values['address'],$values['notes'] ?: null,$values['payment_method'],$total,'Pending']);
            $orderId = (int)$pdo->lastInsertId();
            $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, size, quantity, unit_price, subtotal) VALUES (?,?,?,?,?,?,?)');
            $stockStmt = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');
            foreach ($freshItems as $it) {
                $p = $it['product'];
                $itemStmt->execute([$orderId,$p['id'],$p['name'],$it['size'],$it['qty'],$it['price'],$it['subtotal']]);
                $stockStmt->execute([$it['qty'],$p['id'],$it['qty']]);
                if ($stockStmt->rowCount() !== 1) throw new RuntimeException('Stock changed while placing your order. Please try again.');
            }
            $pdo->commit();
            $lines = ["Hello Bloomendstich! I have placed an order.", "Order: $orderNumber", 'Name: '.$values['customer_name'], 'Phone: '.$values['phone'], 'City: '.$values['city'], 'Address: '.$values['address'], 'Payment: '.$values['payment_method'], 'Items:'];
            foreach ($freshItems as $it) $lines[] = $it['product']['name'].' ('.$it['size'].') x '.$it['qty'].' = '.money($it['subtotal']);
            $lines[] = 'Total: '.money($total);
            $whatsappMessage = implode("\n", $lines);
            $_SESSION['last_order'] = ['number'=>$orderNumber,'total'=>$total,'message'=>$whatsappMessage];
            unset($_SESSION['cart']); $success = true;
        } catch (Throwable $ex) {
            if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
            $errors[] = $ex instanceof RuntimeException ? $ex->getMessage() : 'We could not place your order. Please check your database connection and try again.';
        }
    }
}
$pageTitle = $success ? 'Order Placed' : 'Checkout';
include __DIR__ . '/includes/header.php';
?>
<main class="inner-page"><div class="container"><div class="inner-heading"><span class="eyebrow">ALMOST YOURS</span><h1><?= $success ? 'Thank you for your ' : 'A lovely little ' ?><em><?= $success ? 'order.' : 'checkout.' ?></em></h1><p><?= $success ? 'Your handmade treasures are one step closer.' : 'Add your delivery details and we will take care of the rest.' ?></p></div>
<?php if ($success): $last=$_SESSION['last_order']; ?><div class="order-success"><div class="success-icon"><i class="bi bi-check2-heart"></i></div><h2>Your order is in!</h2><p>Order reference <strong><?= e($last['number']) ?></strong></p><div class="success-total">Order total <strong><?= money((float)$last['total']) ?></strong></div><p class="text-muted">Send your order details to our WhatsApp so we can confirm availability, delivery and payment.</p><a class="btn btn-whatsapp btn-lg" href="<?= e(wa_link($last['message'])) ?>" target="_blank"><i class="bi bi-whatsapp me-2"></i> Send order on WhatsApp</a><div class="mt-3"><a href="<?= url('index.php') ?>" class="text-cta">Back to Bloomendstich <i class="bi bi-arrow-right"></i></a></div></div>
<?php else: ?><div class="row g-4"><div class="col-lg-7"><div class="checkout-card"><h2>Delivery details</h2><?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?><form method="post" novalidate><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><div class="row g-3"><div class="col-12"><label class="form-label">Full name *</label><input class="form-control" name="customer_name" required value="<?= e($values['customer_name']) ?>" placeholder="Your name"></div><div class="col-md-6"><label class="form-label">Phone number *</label><input class="form-control" name="phone" required value="<?= e($values['phone']) ?>" placeholder="03XX XXXXXXX"></div><div class="col-md-6"><label class="form-label">Email (optional)</label><input class="form-control" type="email" name="email" value="<?= e($values['email']) ?>" placeholder="you@example.com"></div><div class="col-md-6"><label class="form-label">City *</label><input class="form-control" name="city" required value="<?= e($values['city']) ?>" placeholder="Your city"></div><div class="col-12"><label class="form-label">Complete delivery address *</label><textarea class="form-control" rows="3" name="address" required placeholder="House, street, area... "><?= e($values['address']) ?></textarea></div><div class="col-12"><label class="form-label">Payment method</label><select class="form-select" name="payment_method"><option <?= $values['payment_method']==='Cash on Delivery'?'selected':'' ?>>Cash on Delivery</option><option <?= $values['payment_method']==='Easypaisa'?'selected':'' ?>>Easypaisa</option><option <?= $values['payment_method']==='JazzCash'?'selected':'' ?>>JazzCash</option></select><div class="form-text">For Easypaisa or JazzCash, payment details will be confirmed by our team on WhatsApp.</div></div><div class="col-12"><label class="form-label">Order notes (optional)</label><textarea class="form-control" rows="2" name="notes" placeholder="Colour preference or delivery instructions..."><?= e($values['notes']) ?></textarea></div><div class="col-12"><button class="btn btn-plum btn-lg w-100" type="submit">Place my order <i class="bi bi-heart ms-2"></i></button></div></div></form></div></div><div class="col-lg-5"><aside class="summary-card checkout-summary"><span class="eyebrow">YOUR LITTLE TREASURES</span><h3>Order summary</h3><?php foreach ($items as $it): ?><div class="checkout-line"><img src="<?= image_url($it['product']['image']) ?>" alt=""><div><strong><?= e($it['product']['name']) ?></strong><small><?= e($it['size']) ?> · Qty <?= (int)$it['qty'] ?></small></div><b><?= money($it['subtotal']) ?></b></div><?php endforeach; ?><hr><div class="summary-total"><span>Total</span><strong><?= money(cart_total()) ?></strong></div><p>Delivery charges are confirmed after we receive your order.</p></aside></div></div><?php endif; ?></div></main>
<?php include __DIR__ . '/includes/footer.php'; ?>
