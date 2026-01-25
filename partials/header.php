<?php
$isLoggedIn = !empty($_SESSION['user_id']);
$isAdmin = ($_SESSION['role'] ?? '') === 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood on Click</title>
    <link rel="stylesheet" href="assets/style.css">
    <script defer src="assets/script.js"></script>
</head>
<body>
<header class="site-header">
    <div class="container nav">
        <div class="brand">Blood on Click</div>
        <nav>
            <a href="index.php">Home</a>
            <?php if ($isLoggedIn): ?>
                <a href="dashboard.php">Dashboard</a>
                <?php if ($isAdmin): ?>
                    <a href="admin_view.php">Admin</a>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            <?php else: ?>
                <a href="signup.php">Signup</a>
                <a href="login.php" class="btn btn-outline">Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
