<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../middleware/csrf.php';
require_once __DIR__ . '/../controllers/DonorController.php';
require_once __DIR__ . '/../models/RequestModel.php';
require_once __DIR__ . '/../models/NotificationModel.php';

requireRole([ROLE_DONOR]);
$user = currentUser();
$controller = new DonorController();
$requestModel = new RequestModel();
$notificationModel = new NotificationModel();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        $requestId = (int) ($_POST['request_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        if ($requestId && in_array($status, ['accepted', 'rejected'], true)) {
            $controller->updateRequestStatus($requestId, $status);
            $request = $requestModel->findById($requestId);
            if ($request) {
                $notificationModel->create([
                    'sender_id' => $user['user_id'],
                    'receiver_id' => $request['seeker_id'],
                    'type' => 'request_update',
                    'message' => 'Your request was ' . $status . ' by the donor.',
                    'request_id' => $requestId,
                ]);
            }
            setFlash('success', 'Request updated.');
            header('Location: /donor/requests.php');
            exit;
        }
        $errors[] = 'Invalid request action.';
    }
}

$requests = $controller->listRequests($user['user_id']);
$success = getFlash('success');
$title = 'Requests | ' . APP_NAME;
include __DIR__ . '/../views/partials/header.php';
?>
<?php include __DIR__ . '/../views/partials/sidebar_donor.php'; ?>
<div class="content">
    <div class="card">
        <h2>Donation Requests</h2>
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
        <table class="table">
            <thead>
                <tr>
                    <th>Seeker</th>
                    <th>Blood Group</th>
                    <th>Units</th>
                    <th>Urgency</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $request): ?>
                <tr>
                    <td><?php echo e($request['seeker_name']); ?></td>
                    <td><?php echo e($request['blood_group']); ?></td>
                    <td><?php echo e($request['units_needed']); ?></td>
                    <td><?php echo e($request['urgency']); ?></td>
                    <td><?php echo e($request['status']); ?></td>
                    <td>
                        <?php if ($request['status'] === 'pending'): ?>
                            <form method="post" style="display:inline-block;">
                                <?php echo csrfField(); ?>
                                <input type="hidden" name="request_id" value="<?php echo e($request['request_id']); ?>">
                                <input type="hidden" name="status" value="accepted">
                                <button class="btn btn-success" type="submit">Accept</button>
                            </form>
                            <form method="post" style="display:inline-block;">
                                <?php echo csrfField(); ?>
                                <input type="hidden" name="request_id" value="<?php echo e($request['request_id']); ?>">
                                <input type="hidden" name="status" value="rejected">
                                <button class="btn btn-danger" type="submit">Reject</button>
                            </form>
                        <?php else: ?>
                            <span>Action completed</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../views/partials/footer.php'; ?>
