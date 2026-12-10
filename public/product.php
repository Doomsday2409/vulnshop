<?php
require_once __DIR__ . '/include/functions.php';

$me = current_user();
$id = $_GET['id'] ?? '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $author = $me['username'] ?? ($_POST['author'] ?? 'anonimo');
    $body   = $_POST['body'] ?? '';
    db()->query("INSERT INTO comments (product_id, user_id, author, body) VALUES (
        " . (int)$id . ",
        " . (int)($me['id'] ?? 0) . ",
        '" . db()->real_escape_string($author) . "',
        '" . db()->real_escape_string($body) . "'
    )");
    header('Location: /product.php?id=' . urlencode((string)$id));
    exit;
}

$res = db()->query("SELECT * FROM products WHERE id = $id LIMIT 1");
if (!$res) die('<pre>SQL error: ' . db()->error . '</pre>');
$p = $res->fetch_assoc();
if (!$p) { http_response_code(404); die('Producto no encontrado'); }

$page_title = $p['name'];
require __DIR__ . '/include/header.php';
?>
<h1><?= $p['name'] ?></h1>
<p class="muted"><?= $p['description'] ?></p>
<p class="price"><?= $p['price'] ?> EUR &middot; stock: <?= $p['stock'] ?></p>
<a class="btn" href="/cart.php?add=<?= (int)$p['id'] ?>">Anadir al carrito</a>

<h2>Comentarios</h2>
<?php
$cr = db()->query("SELECT * FROM comments WHERE product_id = " . (int)$p['id'] . " ORDER BY id DESC");
while ($c = $cr->fetch_assoc()) {
    echo '<div class="comment"><b>' . $c['author'] . '</b><br>' . $c['body'] . '</div>';
}
?>
<form method="post" class="stack">
  <input type="text" name="author" placeholder="Tu nombre" value="<?= $me['username'] ?? '' ?>">
  <textarea name="body" rows="3" placeholder="Escribe un comentario..."></textarea>
  <button>Publicar</button>
</form>
<?php require __DIR__ . '/include/footer.php'; ?>
