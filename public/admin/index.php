<?php
require_once __DIR__ . '/../include/functions.php';
if (!is_admin()) { http_response_code(403); die('403 - Acceso restringido'); }

$page_title = 'Panel';
require __DIR__ . '/../include/header.php';
?>
<h1>Panel de administracion</h1>
<ul class="list">
  <li><a href="/admin/users.php">Usuarios</a></li>
  <li><a href="/admin/export.php?type=users">Exportar usuarios (CSV)</a></li>
  <li><a href="/admin/backup.php">Ver backups</a></li>
  <li><a href="/admin/logs.php">Logs</a></li>
</ul>
<?php require __DIR__ . '/../include/footer.php'; ?>
