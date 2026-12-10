<?php
$url = $_GET['url'] ?? '/index.php';
header('Location: ' . $url);
