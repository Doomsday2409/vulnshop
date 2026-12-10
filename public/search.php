<?php
require_once __DIR__ . '/include/functions.php';

$q = $_GET['q'] ?? '';
$page_title = 'Buscar';
require __DIR__ . '/include/header.php';

echo "<h1>Resultados para: $q</h1>";
?>
<?php if ($q !== ''): ?>
  <?php
  $sql = "SELECT id, name, price FROM products
          WHERE name LIKE '%$q%' OR description LIKE '%$q%'";
  $res = db()->query($sql);
  if (!$res) {
      die('<pre>SQL error: ' . db()->error . '</pre>');
  }
  if ($res->num_rows === 0) echo '<p class="muted">Sin resultados.</p>';
  echo '<ul class="list">';
  while ($r = $res->fetch_assoc()) {
      echo '<li><a href="/product.php?id=' . $r['id'] . '">' . $r['name'] . '</a> - ' . $r['price'] . ' EUR</li>';
  }
  echo '</ul>';
  ?>
<?php endif; ?>
<?php require __DIR__ . '/include/footer.php'; ?>
