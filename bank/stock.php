<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../middleware/csrf.php';
require_once __DIR__ . '/../controllers/BankController.php';

requireRole([ROLE_BANK]);
$controller = new BankController();
$errors = [];
$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        $group = $_POST['blood_group'] ?? '';
        $quantity = (int) ($_POST['quantity'] ?? 0);
        if ($group && $quantity >= 0) {
            $controller->updateStock($user['user_id'], $group, $quantity);
            setFlash('success', 'Stock updated.');
            header('Location: /bank/stock.php');
            exit;
        }
        $errors[] = 'Please provide valid blood group and quantity.';
    }
}

$stock = $controller->listStock($user['user_id']);
$success = getFlash('success');
$title = 'Blood Stock | ' . APP_NAME;
$badgeMap = [
    'O-' => 'badge-o-negative',
    'O+' => 'badge-o-positive',
    'A+' => 'badge-a-positive',
    'A-' => 'badge-a-negative',
    'B+' => 'badge-b-positive',
    'B-' => 'badge-b-negative',
    'AB+' => 'badge-ab-positive',
    'AB-' => 'badge-ab-negative',
];
include __DIR__ . '/../views/partials/header.php';
?>
<?php include __DIR__ . '/../views/partials/sidebar_bank.php'; ?>
<div class="content">
    <div class="card">
        <h2>Manage Blood Stock</h2>
        <?php if ($success): ?>
            <div class="alert" style="background:#dcfce7;color:#166534;">
                <p><?php echo e($success); ?></p>
            </div>
        <?php endif; ?>
        <?php if ($errors): ?>
            <div class="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo e($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form method="post" class="card">
            <?php echo csrfField(); ?>
            <div class="grid grid-2">
                <div class="form-group">
                    <label>Blood Group</label>
                    <select name="blood_group" required>
                        <option value="O-">O-</option>
                        <option value="O+">O+</option>
                        <option value="A-">A-</option>
                        <option value="A+">A+</option>
                        <option value="B-">B-</option>
                        <option value="B+">B+</option>
                        <option value="AB-">AB-</option>
                        <option value="AB+">AB+</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Quantity (units)</label>
                    <input type="number" name="quantity" min="0" data-required required>
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Save Stock</button>
        </form>
    </div>
    <div class="card">
        <h3>Current Stock</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Blood Group</th>
                    <th>Quantity</th>
                    <th>Last Updated</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stock as $item): ?>
                    <tr>
                        <td><span class="badge <?php echo e($badgeMap[$item['blood_group']] ?? ''); ?>"><?php echo e($item['blood_group']); ?></span></td>
                        <td><?php echo e($item['quantity']); ?></td>
                        <td><?php echo e($item['last_updated']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../views/partials/footer.php'; ?>
