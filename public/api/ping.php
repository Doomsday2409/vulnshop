<?php
require_once __DIR__ . '/../include/functions.php';
header('Content-Type: text/plain');

$host = $_GET['host'] ?? '127.0.0.1';
$cmd  = 'ping -c 1 -W 1 ' . $host . ' 2>&1';
echo "cmd: $cmd\n\n";
echo shell_exec($cmd);
