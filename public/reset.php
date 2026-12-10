<?php
require_once __DIR__ . '/include/functions.php';
$action = $_GET['action'] ?? '';

if ($action === 'send' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $r = db()->query("SELECT * FROM users WHERE email = '$email'");
    if ($r && ($row = $r->fetch_assoc())) {
        $code = (string)random_int(1000, 9999);
        db()->query("UPDATE users SET reset_code = '$code' WHERE id = " . (int)$row['id']);
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        log_event('reset enviado a ' . $row['email'] . ' via https://' . $host);
        echo 'Si el correo existe recibiras un enlace. (demo: revisa /logs/app.log)';
    } else {
        echo 'Si el correo existe recibiras un enlace.';
    }
    exit;
}

if ($action === 'verify') {
    $email = $_GET['email'] ?? '';
    $code  = $_GET['code']  ?? '';
    $r = db()->query("SELECT * FROM users WHERE email = '$email' AND reset_code = '$code'");
    if ($r && ($row = $r->fetch_assoc())) {
        $_SESSION['uid'] = $row['id'];
        echo 'Sesion iniciada como ' . htmlspecialchars($row['username']);
    } else {
        echo 'Codigo incorrecto';
    }
    exit;
}

$page_title = 'Recuperar contrasena';
require __DIR__ . '/include/header.php';
?>
<h1>Recuperar contrasena</h1>
<form method="post" action="/reset.php?action=send" class="stack narrow">
  <label>Email <input type="email" name="email"></label>
  <button>Enviar codigo</button>
</form>
<?php require __DIR__ . '/include/footer.php'; ?>
