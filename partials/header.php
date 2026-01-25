<?php
require_once __DIR__ . '/../functions.php';
$user = current_user();
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="/assets/styles.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <h1><?= e(APP_NAME) ?></h1>
            <nav>
                <a href="dashboard.php">Dashboard</a>
                <a href="search.php">Search Donors</a>
                <?php if ($user && ($user['role'] ?? '') === 'admin'): ?>
                    <a href="admin_add.php">Add Donor</a>
                    <a href="admin_view.php">Manage Donors</a>
                <?php endif; ?>
                <?php if ($user): ?>
                    <a href="logout.php" class="btn-link">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-link">Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container">
        <?php if ($flash): ?>
            <div class="alert <?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>
