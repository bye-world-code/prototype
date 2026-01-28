<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../middleware/csrf.php';
require_once __DIR__ . '/../controllers/SeekerController.php';
require_once __DIR__ . '/../config/db.php';

requireRole([ROLE_SEEKER]);
$user = currentUser();
$controller = new SeekerController();
$errors = [];
$location = trim($_GET['location'] ?? '');
$targetType = $_GET['target_type'] ?? 'donor';
$targets = [];

if ($location !== '') {
    $pdo = getPDO();
    if ($targetType === 'bloodbank') {
        $stmt = $pdo->prepare('SELECT u.user_id, u.name, u.location, b.bank_name FROM users u JOIN bloodbank_profile b ON u.user_id = b.bank_id WHERE u.role = :role AND u.location LIKE :location');
        $stmt->execute([
            ':role' => ROLE_BANK,
            ':location' => '%' . $location . '%',
        ]);
        $targets = $stmt->fetchAll();
    } else {
        $stmt = $pdo->prepare('SELECT u.user_id, u.name, u.location, d.blood_group FROM users u JOIN donor_profile d ON u.user_id = d.donor_id WHERE u.role = :role AND u.location LIKE :location');
        $stmt->execute([
            ':role' => ROLE_DONOR,
            ':location' => '%' . $location . '%',
        ]);
        $targets = $stmt->fetchAll();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        $targetId = (int) ($_POST['target_id'] ?? 0);
        $targetTypePost = $_POST['target_type'] ?? '';
        $bloodGroup = $_POST['blood_group'] ?? '';
        $units = (int) ($_POST['units_needed'] ?? 0);
        $urgency = $_POST['urgency'] ?? '';
        $message = trim($_POST['message'] ?? '');

        if ($targetId && in_array($targetTypePost, ['donor', 'bloodbank'], true) && $bloodGroup && $units > 0 && in_array($urgency, ['normal', 'urgent'], true)) {
            $controller->createRequest([
                'seeker_id' => $user['user_id'],
                'target_id' => $targetId,
                'target_type' => $targetTypePost,
                'blood_group' => $bloodGroup,
                'units_needed' => $units,
                'urgency' => $urgency,
                'message' => $message,
                'status' => 'pending',
            ]);
            setFlash('success', 'Request sent successfully.');
            header('Location: /seeker/track_requests.php');
            exit;
        }
        $errors[] = 'Please fill all required fields.';
    }
}

$success = getFlash('success');
$title = 'Send Request | ' . APP_NAME;
include __DIR__ . '/../views/partials/header.php';
?>
<?php include __DIR__ . '/../views/partials/sidebar_seeker.php'; ?>
<div class="content">
    <div class="card">
        <h2>Send Blood Request</h2>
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
        <form method="get" class="grid grid-2">
            <div class="form-group">
                <label>Target Type</label>
                <select name="target_type">
                    <option value="donor" <?php echo $targetType === 'donor' ? 'selected' : ''; ?>>Donor</option>
                    <option value="bloodbank" <?php echo $targetType === 'bloodbank' ? 'selected' : ''; ?>>Blood Bank</option>
                </select>
            </div>
            <div class="form-group">
                <label>City/Area</label>
                <input name="location" value="<?php echo e($location); ?>" placeholder="Search by location" required>
            </div>
            <button class="btn btn-outline" type="submit">Load Targets</button>
        </form>
        <form method="post" class="card">
            <?php echo csrfField(); ?>
            <div class="form-group">
                <label>Select Target</label>
                <select name="target_id" required>
                    <option value="">Choose</option>
                    <?php foreach ($targets as $target): ?>
                        <option value="<?php echo e($target['user_id']); ?>">
                            <?php if ($targetType === 'bloodbank'): ?>
                                <?php echo e($target['bank_name']); ?> (<?php echo e($target['location']); ?>)
                            <?php else: ?>
                                <?php echo e($target['name']); ?> - <?php echo e($target['blood_group']); ?> (<?php echo e($target['location']); ?>)
                            <?php endif; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <input type="hidden" name="target_type" value="<?php echo e($targetType); ?>">
            <div class="grid grid-2">
                <div class="form-group">
                    <label>Blood Group</label>
                    <select name="blood_group" required>
                        <?php
                        $groups = ['O-', 'O+', 'A-', 'A+', 'B-', 'B+', 'AB-', 'AB+'];
                        foreach ($groups as $group):
                        ?>
                            <option value="<?php echo e($group); ?>"><?php echo e($group); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Units Needed</label>
                    <input type="number" name="units_needed" min="1" data-required required>
                </div>
            </div>
            <div class="grid grid-2">
                <div class="form-group">
                    <label>Urgency</label>
                    <select name="urgency" required>
                        <option value="normal">Normal</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <input name="message" placeholder="Optional note">
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Send Request</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../views/partials/footer.php'; ?>
