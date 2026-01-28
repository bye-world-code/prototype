<?php
require_once __DIR__ . '/../config/config.php';

function requireLogin(): void
{
    if (empty($_SESSION['user'])) {
        header('Location: /auth/login.php');
        exit;
    }
}

function requireRole(array $roles): void
{
    requireLogin();
    $user = $_SESSION['user'];
    if (!in_array($user['role'], $roles, true)) {
        header('Location: /access_denied.php');
        exit;
    }
}
?>
