<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../config/db.php';

requireRole([ROLE_SEEKER]);
$location = trim($_GET['location'] ?? '');
$bloodGroup = trim($_GET['blood_group'] ?? '');
$donors = [];

if ($location !== '') {
    $pdo = getPDO();
    $query = 'SELECT u.user_id, u.name, u.location, d.blood_group, d.last_donation_date FROM users u JOIN donor_profile d ON u.user_id = d.donor_id WHERE u.role = :role AND u.location LIKE :location';
    $params = [
        ':role' => ROLE_DONOR,
        ':location' => '%' . $location . '%',
    ];
    if ($bloodGroup !== '') {
        $query .= ' AND d.blood_group = :blood_group';
        $params[':blood_group'] = $bloodGroup;
    }
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $donors = $stmt->fetchAll();
}

$title = 'Search Donors | ' . APP_NAME;
include __DIR__ . '/../views/partials/header.php';
?>
<?php include __DIR__ . '/../views/partials/sidebar_seeker.php'; ?>
<div class="content">
    <div class="card">
        <h2>Search Nearby Donors</h2>
        <form method="get" class="grid grid-2">
            <div class="form-group">
                <label>City/Area</label>
                <input name="location" value="<?php echo e($location); ?>" placeholder="e.g., Downtown" required>
            </div>
            <div class="form-group">
                <label>Blood Group (optional)</label>
                <select name="blood_group">
                    <option value="">Any</option>
                    <?php
                    $groups = ['O-', 'O+', 'A-', 'A+', 'B-', 'B+', 'AB-', 'AB+'];
                    foreach ($groups as $group):
                        $selected = ($bloodGroup === $group) ? 'selected' : '';
                    ?>
                        <option value="<?php echo e($group); ?>" <?php echo $selected; ?>><?php echo e($group); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Radius (km)</label>
                <input placeholder="Approximate search by location text" disabled>
            </div>
            <button class="btn btn-primary" type="submit">Search</button>
        </form>
    </div>
    <div class="card">
        <h3>Results</h3>
        <?php if ($location === ''): ?>
            <p>Enter a location to find donors.</p>
        <?php elseif (!$donors): ?>
            <p>No donors found for this location.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Donor</th>
                        <th>Blood Group</th>
                        <th>Location</th>
                        <th>Last Donation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($donors as $donor): ?>
                        <tr>
                            <td><?php echo e($donor['name']); ?></td>
                            <td><?php echo e($donor['blood_group']); ?></td>
                            <td><?php echo e($donor['location']); ?></td>
                            <td><?php echo e($donor['last_donation_date'] ?? 'N/A'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../views/partials/footer.php'; ?>
