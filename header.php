<?php
$pageTitle = $pageTitle ?? 'Handmade with Heart';
$activePage = $activePage ?? '';
$notice = get_flash();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#fbf6f1">
  <meta name="description" content="Bloomendstich — colourful handmade crochet bags, flowers, accessories and thoughtful gifts.">
  <title><?= e($pageTitle) ?> | Bloomendstich</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<div class="top-ribbon"><span>✿ Handmade with heart</span><span class="ribbon-center">A little colour. A lot of love.</span><a href="tel:+923432326522">Call us: 0343 232 6522</a></div>
<nav class="navbar navbar-expand-lg main-nav sticky-top">
  <div class="container"><a class="navbar-brand brand" href="<?= url('index.php') ?>"><span class="brand-mark">✿</span><span>bloomendstich<span class="brand-dot">.</span><small>HANDMADE WITH HEART</small></span></a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainMenu"><ul class="navbar-nav mx-auto">
      <li class="nav-item"><a class="nav-link <?= $activePage==='home'?'active':'' ?>" href="<?= url('index.php') ?>">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= url('index.php#shop') ?>">Shop</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= url('index.php#collections') ?>">Collections</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= url('index.php#story') ?>">Our story</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= url('index.php#contact') ?>">Contact</a></li>
    </ul><div class="nav-actions"><a class="phone-link" href="tel:+923432326522"><i class="bi bi-telephone"></i> 0343 232 6522</a><a class="bag-link" href="<?= url('cart.php') ?>"><i class="bi bi-bag-heart"></i><span>Bag</span><b><?= cart_count() ?></b></a></div></div>
  </div>
</nav>
<?php if ($notice): ?><div class="container mt-3"><div class="alert alert-<?= e($notice['type']) ?> alert-dismissible fade show" role="alert"><?= e($notice['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div></div><?php endif; ?>
