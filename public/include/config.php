<?php
// Ojo: este archivo vive dentro del docroot (a propósito).
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('session.cookie_httponly', '0');

define('APP_NAME',   'VulnShop');
define('DB_HOST',    '127.0.0.1');
define('DB_NAME',    'vulnshop');
define('DB_USER',    'vulnshop');
define('DB_PASS',    'vulnshop');
define('APP_SECRET', 'k3y-sup3r-s3cr3ta-2026');
define('AES_KEY',    '0123456789abcdef');

define('LOG_FILE',   dirname(__DIR__) . '/logs/app.log');
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');
