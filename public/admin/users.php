<?php
require_once __DIR__ . '/../include/functions.php';

if (isset($_GET['delete'])) {
    db()->query("DELETE FROM users WHERE id = " . (int)$_GET['delete']);
}

$page_title = 'Usuarios';
require __DIR__ . '/../include/header.php';
$res = db()->query("SELECT * FROM users ORDER BY id");
?>
<h1>Usuarios</h1>
<table class="tbl">
<tr><th>ID</th><th>Usuario</th><th>Hash</th><th>Email</th><th>Rol</th><th>Token</th><th></th></tr>
<?php while ($u = $res->fetch_assoc()): ?>
<tr>
  <td><?= $u['id'] ?></td>
  <td><?= $u['username'] ?></td>
  <td><code><?= $u['password'] ?></code></td>
  <td><?= $u['email'] ?></td>
  <td><?= $u['role'] ?></td>
  <td><code><?= $u['api_token'] ?></code></td>
  <td><a href="/admin/users.php?delete=<?= $u['id'] ?>">borrar</a></td>
</tr>
<?php endwhile; ?>
</table>
<?php require __DIR__ . '/../include/footer.php'; ?>
