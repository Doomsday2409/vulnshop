<?php
require_once __DIR__ . '/include/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /cart.php'); exit; }

$me     = current_user();
$pids   = $_POST['pid']   ?? [];
$prices = $_POST['price'] ?? [];
$qtys   = $_POST['qty']   ?? [];
$note   = $_POST['note']  ?? '';

$total = 0.0;
$lines = [];
foreach ($pids as $i => $pid) {
    $qty   = (int)($qtys[$i]   ?? 0);
    $price = (float)($prices[$i] ?? 0);
    $total += $price * $qty;
    $lines[] = [(int)$pid, $qty, $price];
}

if (($_POST['coupon'] ?? '') === 'VULN10') {
    $total -= 10;
}

db()->query("INSERT INTO orders (user_id, total, note) VALUES (
    " . (int)($me['id'] ?? 0) . ", $total, '" . db()->real_escape_string($note) . "')");
$order_id = db()->insert_id;

foreach ($lines as [$pid, $qty, $price]) {
    db()->query("INSERT INTO order_items (order_id, product_id, qty, price)
                 VALUES ($order_id, $pid, $qty, $price)");
    db()->query("UPDATE products SET stock = stock - $qty WHERE id = $pid");
}

unset($_SESSION['cart']);
$page_title = 'Pedido';
require __DIR__ . '/include/header.php';
?>
<h1>Pedido #<?= $order_id ?> confirmado</h1>
<p class="price">Total: <?= number_format($total, 2) ?> EUR</p>
<?php if ($note !== ''): ?><div class="comment"><?= $note ?></div><?php endif; ?>
<p><a href="/index.php">Volver</a></p>
<?php require __DIR__ . '/include/footer.php'; ?>
