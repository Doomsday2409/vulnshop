<?php
require_once __DIR__ . '/include/functions.php';

$me = current_user();
$id = (int)($_GET['id'] ?? ($me['id'] ?? 0));

if (($_GET['admin'] ?? '') === '1') {
    setcookie('is_admin', '1', time() + 604800, '/');
    flash('Vista de administrador (beta) activada');
    header('Location: /profile.php?id=' . $id);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = db()->real_escape_string($_POST['email'] ?? '');
    $bio   = db()->real_escape_string($_POST['bio'] ?? '');
    db()->query("UPDATE users SET email = '$email', bio = '$bio' WHERE id = $id");
    flash('Perfil actualizado');
    header('Location: /profile.php?id=' . $id);
    exit;
}

$res = db()->query("SELECT * FROM users WHERE id = $id");
$row = $res ? $res->fetch_assoc() : null;
if (!$row) { http_response_code(404); die('Usuario no encontrado'); }

$page_title = 'Perfil';
require __DIR__ . '/include/header.php';
?>
<h1>Perfil: <?= $row['username'] ?></h1>
<p class="muted">Rol: <?= $row['role'] ?> &middot; Saldo: <?= $row['balance'] ?> EUR &middot; ID <?= $row['id'] ?></p>
<?php if (!empty($row['bio'])): ?><div class="comment"><?= $row['bio'] ?></div><?php endif; ?>
<p>Email: <?= $row['email'] ?></p>
<p>Token API: <code><?= $row['api_token'] ?></code></p>
<?php if (isset($_COOKIE['is_admin'])): ?>
  <p class="muted">cookie is_admin = <?= $_COOKIE['is_admin'] ?></p>
<?php endif; ?>
<h2>Editar</h2>
<form method="post" class="stack narrow">
  <label>Email <input type="text" name="email" value="<?= $row['email'] ?>"></label>
  <label>Bio <textarea name="bio" rows="3"><?= $row['bio'] ?></textarea></label>
  <button>Guardar</button>
</form>
<?php require __DIR__ . '/include/footer.php'; ?>
