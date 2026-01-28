<?php
session_start();

define('APP_NAME', 'Blood on Click');
define('BASE_URL', '/');

define('DB_HOST', 'localhost');
define('DB_NAME', 'blood_on_click');
define('DB_USER', 'root');
define('DB_PASS', '');

define('CSRF_TOKEN_KEY', '_csrf_token');

define('ROLE_ADMIN', 'admin');
define('ROLE_DONOR', 'donor');
define('ROLE_SEEKER', 'seeker');
define('ROLE_BANK', 'bloodbank');

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function getFlash(string $key): ?string
{
    if (!empty($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}
?>
