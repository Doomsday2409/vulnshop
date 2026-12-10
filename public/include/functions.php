<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();               // sin session_regenerate_id()
}

function current_user(): ?array
{
    if (empty($_SESSION['uid']) && !empty($_COOKIE['remember'])) {
        $raw = base64_decode($_COOKIE['remember'], true);
        if ($raw !== false && str_contains($raw, ':')) {
            [$uname, ] = explode(':', $raw, 2);
            $uname = db()->real_escape_string($uname);
            $r = db()->query("SELECT * FROM users WHERE username = '$uname' LIMIT 1");
            if ($r && ($row = $r->fetch_assoc())) {
                $_SESSION['uid'] = $row['id'];
            }
        }
    }
    if (empty($_SESSION['uid'])) return null;

    $r = db()->query("SELECT * FROM users WHERE id = " . (int)$_SESSION['uid']);
    return ($r && ($row = $r->fetch_assoc())) ? $row : null;
}

function is_admin(): bool
{
    return isset($_COOKIE['is_admin']) && $_COOKIE['is_admin'] === '1';
}

function h($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function client_ip(): string
{
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($parts[0]);
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function log_event(string $msg): void
{
    @file_put_contents(LOG_FILE, '[' . date('c') . '] ' . client_ip() . ' ' . $msg . "\n", FILE_APPEND);
}

function flash(string $m): void { $_SESSION['flash'] = $m; }
function take_flash(): ?string
{
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}

function cart(): array { return $_SESSION['cart'] ?? []; }
function cart_count(): int { return array_sum(cart()); }
