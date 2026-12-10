<?php
require_once __DIR__ . '/include/functions.php';
session_destroy();
setcookie('remember', '', time() - 3600, '/');
header('Location: /index.php');
