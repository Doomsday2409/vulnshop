<?php
require_once __DIR__ . '/include/functions.php';

$page = $_GET['page'] ?? 'home';
$page_title = 'VulnShop - Inicio';
require __DIR__ . '/include/header.php';

if ($page !== 'home') {
    include($page);
    require __DIR__ . '/include/footer.php';
    exit;
}

$res = db()->query("SELECT * FROM products ORDER BY id");
?>
<h1>Catalogo</h1>
<div id="live-results"></div>
<div class="grid">
<?php while ($p = $res->fetch_assoc()): ?>
  <div class="card">
    <div class="thumb" style="background:<?= $p['image_color'] ?>"><?= substr($p['name'], 0, 1) ?></div>
    <h3><a href="/product.php?id=<?= $p['id'] ?>"><?= $p['name'] ?></a></h3>
    <p class="muted"><?= $p['description'] ?></p>
    <p class="price"><?= number_format((float)$p['price'], 2) ?> EUR</p>
    <a class="btn" href="/cart.php?add=<?= $p['id'] ?>">Anadir</a>
  </div>
<?php endwhile; ?>
</div>
<?php require __DIR__ . '/include/footer.php'; ?>
