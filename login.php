<?php
require_once __DIR__ . '/../includes/functions.php';
if (!empty($_SESSION['admin_id'])) redirect('admin/dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(); $email = trim((string)($_POST['email'] ?? '')); $password = (string)($_POST['password'] ?? '');
    $stmt = db()->prepare('SELECT id,name,email,password_hash FROM admins WHERE email=? LIMIT 1'); $stmt->execute([$email]); $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true); $_SESSION['admin_id'] = (int)$admin['id']; $_SESSION['admin_name'] = $admin['name']; redirect('admin/dashboard.php');
    }
    $error = 'Email or password is incorrect.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login | Bloomendstich</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><link href="<?= url('assets/css/style.css') ?>" rel="stylesheet"></head><body class="login-page"><div class="login-orb orb-one"></div><div class="login-orb orb-two"></div><main class="login-card"><a href="<?= url('index.php') ?>" class="brand login-brand"><span class="brand-mark">✿</span><span>bloomendstich<span class="brand-dot">.</span><small>ADMIN STUDIO</small></span></a><div class="login-heading"><span class="eyebrow">WELCOME BACK</span><h1>Your little <em>studio.</em></h1><p>Sign in to manage products, prices and orders.</p></div><?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><label class="form-label">Email address</label><input class="form-control mb-3" type="email" name="email" required autocomplete="username" placeholder="admin@bloomendstich.com"><label class="form-label">Password</label><input class="form-control mb-4" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password"><button class="btn btn-plum w-100" type="submit">Sign in to admin <i class="bi bi-arrow-right ms-2"></i></button></form><a class="back-store" href="<?= url('index.php') ?>"><i class="bi bi-arrow-left"></i> Back to the shop</a></main></body></html>
