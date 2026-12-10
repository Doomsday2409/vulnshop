<?php
require_once __DIR__ . '/../include/functions.php';

$type = $_GET['type'] ?? 'users';
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="export-' . $type . '.csv"');

if ($type === 'users') {
    $res = db()->query("SELECT id, username, email, role, password, api_token FROM users");
    while ($r = $res->fetch_assoc()) {
        echo implode(';', $r) . "\n";
    }
} elseif ($type === 'orders') {
    $res = db()->query("SELECT id, user_id, total, note FROM orders");
    while ($r = $res->fetch_assoc()) {
        echo implode(';', $r) . "\n";
    }
}
