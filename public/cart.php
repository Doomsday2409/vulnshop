<?php
require_once __DIR__ . '/include/functions.php';

if (isset($_GET['add'])) {
    $pid = (int)$_GET['add'];
    $qty = (int)($_GET['qty'] ?? 1);
    $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + $qty;
    header('Location: /cart.php');
    exit;
}
if (isset($_GET['clear'])) { unset($_SESSION['cart']); header('Location: /cart.php'); exit; }

$items = [];
foreach (cart() as $pid => $qty) {
    $r = db()->query("SELECT * FROM products WHERE id = " . (int)$pid);
    if ($r && ($p = $r->fetch_assoc())) { $p['qty'] = $qty; $items[] = $p; }
}

$page_title = 'Carrito';
require __DIR__ . '/include/header.php';
?>
<h1>Carrito</h1>
<?php if (!$items): ?>
  <p class="muted">Vacio. <a href="/index.php">Ir al catalogo</a></p>
<?php else: ?>
<form method="post" action="/checkout.php" class="stack">
  <table class="tbl">
    <tr><th>Producto</th><th>Precio</th><th>Cant.</th><th>Subtotal</th></tr>
    <?php foreach ($items as $i => $it): ?>
    <tr>
      <td><?= $it['name'] ?>
        <input type="hidden" name="pid[]" value="<?= (int)$it['id'] ?>">
      </td>
      <td><input class="mini" type="text" name="price[]" value="<?= $it['price'] ?>"></td>
      <td><input class="mini" type="text" name="qty[]" value="<?= (int)$it['qty'] ?>"></td>
      <td><?= number_format($it['price'] * $it['qty'], 2) ?> EUR</td>
    </tr>
    <?php endforeach; ?>
  </table>
  <label>Cupon <input type="text" name="coupon" placeholder="Codigo"></label>
  <label>Nota <input type="text" name="note" placeholder="Instrucciones de entrega"></label>
  <button>Pagar</button>
</form>
<p><a href="/cart.php?clear=1">Vaciar</a></p>
<?php endif; ?>
<?php require __DIR__ . '/include/footer.php'; ?>
