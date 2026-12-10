<?php
require_once __DIR__ . '/../include/functions.php';
header('Content-Type: text/plain');
readfile(LOG_FILE);
