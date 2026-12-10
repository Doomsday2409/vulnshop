<?php
require_once __DIR__ . '/functions.php';
$me    = current_user();
$flash = take_flash();
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= isset($page_title) ? $page_title : APP_NAME ?></title>
<link rel="stylesheet" href="/assets/css/style.css">
<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script src="/assets/js/app.js"></script>
</head>
<body>
<header class="top">
  <a class="brand" href="/index.php">VulnShop</a>
  <form class="search" action="/search.php" method="get">
    <input type="text" name="q" placeholder="Buscar productos..." autocomplete="off">
    <button>Buscar</button>
  </form>
  <nav>
    <a href="/index.php">Inicio</a>
    <a href="/cart.php">Carrito (<?= cart_count() ?>)</a>
    <a href="/upload.php">Subir</a>
    <?php if ($me): ?>
      <a href="/profile.php?id=<?= $me['id'] ?>"><?= $me['username'] ?></a>
      <?php if (is_admin()): ?><a href="/admin/index.php">Admin</a><?php endif; ?>
      <a href="/logout.php">Salir</a>
    <?php else: ?>
      <a href="/login.php">Entrar</a>
      <a href="/register.php">Registro</a>
    <?php endif; ?>
  </nav>
</header>
<main>
<?php if ($flash): ?><div class="flash"><?= $flash ?></div><?php endif; ?>
