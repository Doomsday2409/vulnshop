<?php
require_once __DIR__ . '/../include/functions.php';
header('Content-Type: text/plain');

$url = $_GET['url'] ?? 'http://127.0.0.1:8080/';
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_TIMEOUT        => 5,
]);
$body = curl_exec($ch);
if ($body === false) echo 'curl error: ' . curl_error($ch);
else echo $body;
