<?php
require_once __DIR__ . '/../include/functions.php';
if (!is_admin()) { http_response_code(403); die('403'); }

$file = $_GET['file'] ?? '';
$base = __DIR__ . '/../backup/';

if ($file === '') {
    $files = array_diff(scandir($base), ['.', '..']);
    $page_title = 'Backups';
    require __DIR__ . '/../include/header.php';
    echo '<h1>Backups</h1><ul class="list">';
    foreach ($files as $f) echo '<li><a href="/admin/backup.php?file=' . urlencode($f) . '">' . $f . '</a></li>';
    echo '</ul>';
    require __DIR__ . '/../include/footer.php';
    exit;
}

$path = $base . str_replace('../', '', $file);
header('Content-Type: text/plain');
readfile($path);
