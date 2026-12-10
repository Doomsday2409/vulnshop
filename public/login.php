<?php
require_once __DIR__ . '/include/functions.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '" . md5($password) . "'";
    $res = db()->query($sql);
    if (!$res) $error = 'SQL error: ' . db()->error;

    $row = $res ? $res->fetch_assoc() : null;
    log_event('login attempt user=' . $username . ' ok=' . ($row ? 1 : 0));

    if ($row) {
        $_SESSION['uid'] = $row['id'];
        if (!empty($_POST['remember'])) {
            setcookie('remember', base64_encode($row['username'] . ':' . $row['role']), time() + 2592000, '/');
        }
        $next = $_POST['next'] ?? '/index.php';
        header('Location: ' . $next);
        exit;
    }
    $error = 'Credenciales invalidas para "' . $username . '"';
}

$page_title = 'Entrar';
require __DIR__ . '/include/header.php';
?>
<h1>Entrar</h1>
<?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
<form method="post" class="stack narrow">
  <input type="hidden" name="next" value="<?= $_GET['next'] ?? '/index.php' ?>">
  <label>Usuario <input type="text" name="username"></label>
  <label>Contrasena <input type="password" name="password"></label>
  <label class="row"><input type="checkbox" name="remember" value="1"> Recordarme</label>
  <button>Entrar</button>
</form>
<p class="muted">Demo: admin / admin123 &middot; alice / alice123 &middot; <a href="/reset.php">Olvide mi contrasena</a></p>
<?php require __DIR__ . '/include/footer.php'; ?>
