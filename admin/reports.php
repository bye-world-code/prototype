<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/auth.php';

requireRole([ROLE_ADMIN]);
$title = 'Reports | ' . APP_NAME;
include __DIR__ . '/../views/partials/header.php';
?>
<?php include __DIR__ . '/../views/partials/sidebar_admin.php'; ?>
<div class="content">
    <div class="card">
        <h2>Reports</h2>
        <p>This is a placeholder for analytics and reporting dashboards (donations, requests, stock trends).</p>
    </div>
</div>
<?php include __DIR__ . '/../views/partials/footer.php'; ?>
