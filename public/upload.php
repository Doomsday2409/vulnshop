<?php
require_once __DIR__ . '/include/functions.php';
$out = '';

if (!empty($_FILES['file']['name'])) {
    $name = basename($_FILES['file']['name']);
    if (move_uploaded_file($_FILES['file']['tmp_name'], UPLOAD_DIR . $name)) {
        $out = 'Subido: <a href="/uploads/' . $name . '">/uploads/' . $name . '</a>';
    } else {
        $out = 'Error al subir: ' . UPLOAD_DIR . $name;
    }
}

$page_title = 'Subir archivo';
require __DIR__ . '/include/header.php';
?>
<h1>Subir archivo</h1>
<?php if ($out): ?><div class="flash"><?= $out ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="stack narrow">
  <input type="file" name="file">
  <button>Subir</button>
</form>
<p class="muted"><a href="/uploads/">Ver archivos subidos</a></p>
<?php require __DIR__ . '/include/footer.php'; ?>
