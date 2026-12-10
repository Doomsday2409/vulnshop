<?php
require_once __DIR__ . '/../include/functions.php';
header('Content-Type: application/json');

$id = $_GET['id'] ?? '1';
$res = db()->query("SELECT id, username, email, role, api_token, balance FROM users WHERE id = $id LIMIT 1");
if (!$res) { http_response_code(500); echo json_encode(['error' => db()->error]); exit; }
echo json_encode($res->fetch_assoc());
