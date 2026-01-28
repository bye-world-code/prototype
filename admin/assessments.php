<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../middleware/csrf.php';
require_once __DIR__ . '/../controllers/AdminController.php';
require_once __DIR__ . '/../models/UserModel.php';

requireRole([ROLE_ADMIN]);
$controller = new AdminController();
$userModel = new UserModel();
$errors = [];
$donorId = (int) ($_GET['donor_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        $donorId = (int) ($_POST['donor_id'] ?? 0);
        $assessmentDate = $_POST['assessment_date'] ?? '';
        $metrics = trim($_POST['health_metrics'] ?? '');
        $result = trim($_POST['result'] ?? '');

        if ($donorId && $assessmentDate && $metrics && $result) {
            $controller->addAssessment([
                'donor_id' => $donorId,
                'admin_id' => currentUser()['user_id'],
                'assessment_date' => $assessmentDate,
                'health_metrics' => $metrics,
                'result' => $result,
            ]);
            setFlash('success', 'Assessment saved.');
            header('Location: /admin/assessments.php?donor_id=' . $donorId);
            exit;
        }
        $errors[] = 'All fields are required.';
    }
}

$users = $userModel->listAll();
$donors = array_filter($users, fn($user) => $user['role'] === ROLE_DONOR);
$history = $donorId ? $controller->listAssessments($donorId) : [];
$success = getFlash('success');
$title = 'Donor Assessments | ' . APP_NAME;
include __DIR__ . '/../views/partials/header.php';
?>
<?php include __DIR__ . '/../views/partials/sidebar_admin.php'; ?>
<div class="content">
    <div class="card">
        <h2>Donor Assessments</h2>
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
        <form method="get" class="card">
            <div class="form-group">
                <label>Select Donor</label>
                <select name="donor_id" onchange="this.form.submit()">
                    <option value="">Choose donor</option>
                    <?php foreach ($donors as $donor): ?>
                        <option value="<?php echo e($donor['user_id']); ?>" <?php echo ($donorId === (int) $donor['user_id']) ? 'selected' : ''; ?>>
                            <?php echo e($donor['name']); ?> (<?php echo e($donor['email']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
        <form method="post" class="card">
            <?php echo csrfField(); ?>
            <input type="hidden" name="donor_id" value="<?php echo e($donorId); ?>">
            <div class="grid grid-2">
                <div class="form-group">
                    <label>Assessment Date</label>
                    <input type="date" name="assessment_date" required>
                </div>
                <div class="form-group">
                    <label>Result</label>
                    <input name="result" placeholder="Fit / Not fit" data-required required>
                </div>
            </div>
            <div class="form-group">
                <label>Health Metrics</label>
                <textarea name="health_metrics" data-required required></textarea>
            </div>
            <button class="btn btn-primary" type="submit">Save Assessment</button>
        </form>
    </div>
    <div class="card">
        <h3>Assessment History</h3>
        <?php if (!$donorId): ?>
            <p>Select a donor to view history.</p>
        <?php elseif (!$history): ?>
            <p>No assessments yet.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Admin</th>
                        <th>Metrics</th>
                        <th>Result</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $item): ?>
                        <tr>
                            <td><?php echo e($item['assessment_date']); ?></td>
                            <td><?php echo e($item['admin_name']); ?></td>
                            <td><?php echo e($item['health_metrics']); ?></td>
                            <td><?php echo e($item['result']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../views/partials/footer.php'; ?>
