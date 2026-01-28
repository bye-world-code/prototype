<?php
require_once __DIR__ . '/../../config/config.php';
$user = currentUser();
$title = $title ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">
        <span class="logo">🩸</span>
        <div>
            <h1><?php echo e(APP_NAME); ?></h1>
            <p>Donate | Connect | Save Lives</p>
        </div>
    </div>
    <nav class="topnav">
        <a href="/index.php">Home</a>
        <?php if ($user): ?>
            <span class="user-pill"><?php echo e($user['name']); ?> (<?php echo e($user['role']); ?>)</span>
            <a href="/auth/logout.php" class="btn btn-outline">Logout</a>
        <?php else: ?>
            <a href="/auth/login.php">Login</a>
            <a href="/auth/register.php" class="btn btn-primary">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main class="app-shell">
