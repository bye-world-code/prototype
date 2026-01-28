<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/db.php';

requireRole([ROLE_SEEKER]);
$location = trim($_GET['location'] ?? '');
$banks = [];

if ($location !== '') {
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT u.user_id, u.name, u.location, b.bank_name, b.address, b.operating_hours FROM users u JOIN bloodbank_profile b ON u.user_id = b.bank_id WHERE u.role = :role AND u.location LIKE :location');
    $stmt->execute([
        ':role' => ROLE_BANK,
        ':location' => '%' . $location . '%',
    ]);
    $banks = $stmt->fetchAll();
}

$title = 'Search Blood Banks | ' . APP_NAME;
include __DIR__ . '/../views/partials/header.php';
?>
<?php include __DIR__ . '/../views/partials/sidebar_seeker.php'; ?>
<div class="content">
    <div class="card">
        <h2>Search Nearby Blood Banks</h2>
        <form method="get" class="grid grid-2">
            <div class="form-group">
                <label>City/Area</label>
                <input name="location" value="<?php echo e($location); ?>" placeholder="e.g., Downtown" required>
            </div>
            <div class="form-group">
                <label>Radius (km)</label>
                <input name="radius" placeholder="Approximate search by location text" disabled>
            </div>
            <button class="btn btn-primary" type="submit">Search</button>
        </form>
    </div>
    <div class="card">
        <h3>Results</h3>
        <?php if ($location === ''): ?>
            <p>Enter a location to find nearby blood banks.</p>
        <?php elseif (!$banks): ?>
            <p>No banks found for this location.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Bank</th>
                        <th>Location</th>
                        <th>Address</th>
                        <th>Operating Hours</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($banks as $bank): ?>
                        <tr>
                            <td><?php echo e($bank['bank_name'] ?? $bank['name']); ?></td>
                            <td><?php echo e($bank['location']); ?></td>
                            <td><?php echo e($bank['address']); ?></td>
                            <td><?php echo e($bank['operating_hours']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../views/partials/footer.php'; ?>
