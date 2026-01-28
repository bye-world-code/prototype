<?php
require_once __DIR__ . '/config/config.php';
$title = 'Access Denied | ' . APP_NAME;
include __DIR__ . '/views/partials/header.php';
?>
<div class="content">
    <div class="card">
        <h2>Access Denied</h2>
        <p>You do not have permission to access this page.</p>
        <a class="btn btn-primary" href="/dashboard.php">Back to Dashboard</a>
    </div>
</div>
<?php include __DIR__ . '/views/partials/footer.php'; ?>
