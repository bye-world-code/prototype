<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../middleware/csrf.php';
require_once __DIR__ . '/../controllers/DonorController.php';

requireRole([ROLE_DONOR]);
$user = currentUser();
$controller = new DonorController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $notificationId = (int) ($_POST['notification_id'] ?? 0);
        if ($notificationId) {
            $controller->markNotificationRead($notificationId, $user['user_id']);
            setFlash('success', 'Notification marked as read.');
            header('Location: /donor/notifications.php');
            exit;
        }
    }
}

$notifications = $controller->listNotifications($user['user_id']);
$success = getFlash('success');
$title = 'Notifications | ' . APP_NAME;
include __DIR__ . '/../views/partials/header.php';
?>
<?php include __DIR__ . '/../views/partials/sidebar_donor.php'; ?>
<div class="content">
    <div class="card">
        <h2>Notifications</h2>
        <?php if ($success): ?>
            <div class="alert" style="background:#dcfce7;color:#166534;">
                <p><?php echo e($success); ?></p>
            </div>
        <?php endif; ?>
        <?php if (!$notifications): ?>
            <p>No notifications yet.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Message</th>
                        <th>From</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($notifications as $notification): ?>
                        <tr>
                            <td><?php echo e($notification['message']); ?></td>
                            <td><?php echo e($notification['sender_name'] ?? 'System'); ?></td>
                            <td><?php echo $notification['is_read'] ? 'Read' : 'Unread'; ?></td>
                            <td>
                                <?php if (!$notification['is_read']): ?>
                                    <form method="post">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="notification_id" value="<?php echo e($notification['notification_id']); ?>">
                                        <button class="btn btn-outline" type="submit">Mark Read</button>
                                    </form>
                                <?php else: ?>
                                    <span>-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../views/partials/footer.php'; ?>
