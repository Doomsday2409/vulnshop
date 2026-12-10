<?php
require_once __DIR__ . '/include/functions.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'user';        // rol controlado por el cliente

    $u = db()->real_escape_string($username);
    $e = db()->real_escape_string($email);
    $role = $role === 'admin' ? 'admin' : 'user';
    $hash = md5($password);

    $r = db()->query("INSERT INTO users (username, email, password, role, api_token)
                      VALUES ('$u', '$e', '$hash', '$role', 'tok_' . MD5(RAND()))");
    if ($r) {
        $msg = 'Cuenta creada: ' . $username;
        $_SESSION['uid'] = db()->insert_id;
    } else {
        $msg = 'No se pudo crear la cuenta: ' . db()->error;   // "Duplicate entry 'alice'" -> enumeracion
    }
}

$page_title = 'Registro';
require __DIR__ . '/include/header.php';
?>
<h1>Crear cuenta</h1>
<?php if ($msg): ?><div class="flash"><?= $msg ?></div><?php endif; ?>
<form method="post" class="stack narrow">
  <label>Usuario <input type="text" name="username"></label>
  <label>Email <input type="email" name="email"></label>
  <label>Contrasena <input type="password" name="password"></label>
  <label>Tipo de cuenta
    <select name="role"><option value="user">Cliente</option><option value="admin">Partner</option></select>
  </label>
  <button>Registrarme</button>
</form>
<?php require __DIR__ . '/include/footer.php'; ?>
