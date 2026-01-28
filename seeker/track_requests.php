<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../controllers/SeekerController.php';

requireRole([ROLE_SEEKER]);
$user = currentUser();
$controller = new SeekerController();
$requests = $controller->listRequests($user['user_id']);
$title = 'Track Requests | ' . APP_NAME;
include __DIR__ . '/../views/partials/header.php';
?>
<?php include __DIR__ . '/../views/partials/sidebar_seeker.php'; ?>
<div class="content">
    <div class="card">
        <h2>Track Requests</h2>
        <?php if (!$requests): ?>
            <p>You have not sent any requests yet.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Target</th>
                        <th>Type</th>
                        <th>Blood Group</th>
                        <th>Units</th>
                        <th>Status</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $request): ?>
                        <tr>
                            <td><?php echo e($request['target_name']); ?></td>
                            <td><?php echo e($request['target_type']); ?></td>
                            <td><?php echo e($request['blood_group']); ?></td>
                            <td><?php echo e($request['units_needed']); ?></td>
                            <td><?php echo e($request['status']); ?></td>
                            <td><?php echo e($request['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../views/partials/footer.php'; ?>
