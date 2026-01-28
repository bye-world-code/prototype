<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../middleware/csrf.php';
require_once __DIR__ . '/../models/UserModel.php';

requireRole([ROLE_BANK]);
$user = currentUser();
$userModel = new UserModel();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $contact = trim($_POST['contact'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $bankName = trim($_POST['bank_name'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $operatingHours = trim($_POST['operating_hours'] ?? '');

        if ($name && $contact && $location && $bankName && $address) {
            $userModel->updateBasics($user['user_id'], [
                'name' => $name,
                'contact' => $contact,
                'location' => $location,
            ]);
            $userModel->upsertBankProfile($user['user_id'], [
                'bank_name' => $bankName,
                'address' => $address,
                'operating_hours' => $operatingHours,
            ]);
            setFlash('success', 'Profile updated.');
            header('Location: /bank/profile.php');
            exit;
        }
        $errors[] = 'Please fill required fields.';
    }
}

$profile = $userModel->getBankProfile($user['user_id']) ?? [];
$success = getFlash('success');
$title = 'Bank Profile | ' . APP_NAME;
include __DIR__ . '/../views/partials/header.php';
?>
<?php include __DIR__ . '/../views/partials/sidebar_bank.php'; ?>
<div class="content">
    <div class="card">
        <h2>Bank Profile</h2>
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
        <form method="post">
            <?php echo csrfField(); ?>
            <div class="grid grid-2">
                <div class="form-group">
                    <label>Name</label>
                    <input name="name" value="<?php echo e($user['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Contact</label>
                    <input name="contact" value="<?php echo e($user['contact']); ?>" required>
                </div>
            </div>
            <div class="grid grid-2">
                <div class="form-group">
                    <label>Location</label>
                    <input name="location" value="<?php echo e($user['location']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Bank Name</label>
                    <input name="bank_name" value="<?php echo e($profile['bank_name'] ?? ''); ?>" required>
                </div>
            </div>
            <div class="grid grid-2">
                <div class="form-group">
                    <label>Address</label>
                    <input name="address" value="<?php echo e($profile['address'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>Operating Hours</label>
                    <input name="operating_hours" value="<?php echo e($profile['operating_hours'] ?? ''); ?>">
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Save Profile</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../views/partials/footer.php'; ?>
