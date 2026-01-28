<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../middleware/csrf.php';
require_once __DIR__ . '/../models/UserModel.php';

requireRole([ROLE_DONOR]);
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
        $bloodGroup = trim($_POST['blood_group'] ?? '');
        $lastDonation = $_POST['last_donation_date'] ?? null;

        if ($name && $contact && $location && $bloodGroup) {
            $userModel->updateBasics($user['user_id'], [
                'name' => $name,
                'contact' => $contact,
                'location' => $location,
            ]);
            $userModel->upsertDonorProfile($user['user_id'], [
                'blood_group' => $bloodGroup,
                'last_donation_date' => $lastDonation ?: null,
            ]);
            setFlash('success', 'Profile updated.');
            header('Location: /donor/profile.php');
            exit;
        }
        $errors[] = 'Please fill required fields.';
    }
}

$profile = $userModel->getDonorProfile($user['user_id']) ?? [];
$success = getFlash('success');
$title = 'Donor Profile | ' . APP_NAME;
include __DIR__ . '/../views/partials/header.php';
?>
<?php include __DIR__ . '/../views/partials/sidebar_donor.php'; ?>
<div class="content">
    <div class="card">
        <h2>Donor Profile</h2>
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
                    <label>Blood Group</label>
                    <select name="blood_group" required>
                        <?php
                        $groups = ['O-', 'O+', 'A-', 'A+', 'B-', 'B+', 'AB-', 'AB+'];
                        foreach ($groups as $group):
                            $selected = ($profile['blood_group'] ?? '') === $group ? 'selected' : '';
                        ?>
                            <option value="<?php echo e($group); ?>" <?php echo $selected; ?>><?php echo e($group); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Last Donation Date</label>
                <input type="date" name="last_donation_date" value="<?php echo e($profile['last_donation_date'] ?? ''); ?>">
            </div>
            <button class="btn btn-primary" type="submit">Save Profile</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../views/partials/footer.php'; ?>
