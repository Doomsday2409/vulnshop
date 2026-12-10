<?php
require_once __DIR__ . '/include/functions.php';

$file = $_GET['file'] ?? 'README.txt';
$file = str_replace('../', '', $file);

header('Content-Type: application/octet-stream');
readfile(__DIR__ . '/uploads/' . $file);
