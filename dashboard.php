<?php
require_once __DIR__ . '/functions.php';
require_login();

$user = current_user();

include __DIR__ . '/partials/header.php';
?>
<section class="card">
    <h2>Welcome, <?= e($user['full_name'] ?? 'Donor') ?></h2>
    <p class="helper-text">Use the actions below to manage donors or search for blood availability.</p>

    <div class="grid grid-2">
        <div class="card">
            <h3>Search for Donors</h3>
            <p class="helper-text">Find donors by blood group and city instantly.</p>
            <a href="search.php" class="btn-link">Open Search</a>
        </div>
        <?php if (($user['role'] ?? '') === 'admin'): ?>
            <div class="card">
                <h3>Admin Tools</h3>
                <p class="helper-text">Add, update, or remove donor records.</p>
                <div class="inline-actions">
                    <a href="admin_add.php" class="btn-link">Add Donor</a>
                    <a href="admin_view.php" class="btn-link">Manage Donors</a>
                </div>
            </div>
        <?php else: ?>
            <div class="card">
                <h3>Update Your Profile</h3>
                <p class="helper-text">Reach out to admin to update your donor information.</p>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
