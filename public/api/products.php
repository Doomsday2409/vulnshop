<?php
require_once __DIR__ . '/../include/functions.php';
header('Content-Type: application/json');

$sort = $_GET['sort'] ?? 'id';
$res = db()->query("SELECT id, name, price, stock FROM products ORDER BY $sort LIMIT 50");
if (!$res) {
    http_response_code(500);
    echo json_encode(['error' => db()->error]);
    exit;
}
$rows = [];
while ($r = $res->fetch_assoc()) $rows[] = $r;
echo json_encode($rows);
