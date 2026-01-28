<?php
require_once __DIR__ . '/config/config.php';
$title = 'Welcome | ' . APP_NAME;
include __DIR__ . '/views/partials/header.php';
?>
<div class="content">
    <section class="hero card">
        <h2>Blood on Click</h2>
        <p>A unified platform for blood seekers, donors, and blood banks to coordinate life-saving donations quickly.</p>
        <div class="inline-actions">
            <a class="btn btn-primary" href="/auth/register.php">Get Started</a>
            <a class="btn btn-outline" href="/auth/login.php">Login</a>
        </div>
    </section>
    <div class="grid grid-2">
        <div class="card">
            <h3>Donor Impact</h3>
            <p>Search nearby blood banks, respond to requests, and track notifications in one dashboard.</p>
        </div>
        <div class="card">
            <h3>Seeker Support</h3>
            <p>Find donors or blood banks quickly, send requests, and monitor approval status in real time.</p>
        </div>
    </div>
</div>
<?php include __DIR__ . '/views/partials/footer.php'; ?>
