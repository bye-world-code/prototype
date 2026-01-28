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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'add_user') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $contact = trim($_POST['contact'] ?? '');
            $location = trim($_POST['location'] ?? '');
            $role = $_POST['role'] ?? '';
            if ($name === '' || $email === '' || $password === '' || $contact === '' || $location === '') {
                $errors[] = 'All fields are required.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Provide a valid email.';
            }
            if (!in_array($role, [ROLE_ADMIN, ROLE_DONOR, ROLE_SEEKER, ROLE_BANK], true)) {
                $errors[] = 'Select a valid role.';
            }
            if (!$errors) {
                try {
                    $controller->addUser([
                        'name' => $name,
                        'email' => $email,
                        'password' => $password,
                        'contact' => $contact,
                        'location' => $location,
                        'role' => $role,
                        'status' => 'active',
                    ]);
                    setFlash('success', 'User added successfully.');
                    header('Location: /admin/users.php');
                    exit;
                } catch (PDOException $e) {
                    $errors[] = 'Error creating user. Email may already exist.';
                }
            }
        }

        if ($action === 'update_user') {
            $userId = (int) ($_POST['user_id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $contact = trim($_POST['contact'] ?? '');
            $location = trim($_POST['location'] ?? '');
            if ($userId && $name !== '' && $contact !== '' && $location !== '') {
                $userModel->updateBasics($userId, [
                    'name' => $name,
                    'contact' => $contact,
                    'location' => $location,
                ]);
                setFlash('success', 'User updated successfully.');
                header('Location: /admin/users.php');
                exit;
            }
            $errors[] = 'Please provide valid values.';
        }

        if ($action === 'toggle_status') {
            $userId = (int) ($_POST['user_id'] ?? 0);
            $status = $_POST['status'] ?? '';
            if ($userId && in_array($status, ['active', 'deactivated'], true)) {
                if ($status === 'active') {
                    $controller->activateUser($userId);
                } else {
                    $controller->deactivateUser($userId);
                }
                setFlash('success', 'User status updated.');
                header('Location: /admin/users.php');
                exit;
            }
        }
    }
}

$users = $controller->listUsers();
$success = getFlash('success');
$title = 'Manage Users | ' . APP_NAME;
include __DIR__ . '/../views/partials/header.php';
?>
<?php include __DIR__ . '/../views/partials/sidebar_admin.php'; ?>
<div class="content">
    <div class="card">
        <h2>Manage Users</h2>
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
            <h3>Add New User</h3>
            <?php echo csrfField(); ?>
            <input type="hidden" name="action" value="add_user">
            <div class="grid grid-2">
                <div class="form-group">
                    <label>Name</label>
                    <input name="name" data-required required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input name="email" type="email" data-required required>
                </div>
            </div>
            <div class="grid grid-2">
                <div class="form-group">
                    <label>Contact</label>
                    <input name="contact" data-required required>
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input name="location" data-required required>
                </div>
            </div>
            <div class="grid grid-2">
                <div class="form-group">
                    <label>Role</label>
                    <select name="role" data-required required>
                        <option value="donor">Donor</option>
                        <option value="seeker">Seeker</option>
                        <option value="bloodbank">Blood Bank</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input name="password" type="password" data-required required>
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Add User</button>
        </form>
    </div>
    <div class="card">
        <h3>Users List</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Contact</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo e($user['name']); ?></td>
                    <td><?php echo e($user['email']); ?></td>
                    <td><?php echo e($user['role']); ?></td>
                    <td><?php echo e($user['contact']); ?></td>
                    <td><?php echo e($user['location']); ?></td>
                    <td><?php echo e($user['status']); ?></td>
                    <td>
                        <form method="post" style="margin-bottom:8px;">
                            <?php echo csrfField(); ?>
                            <input type="hidden" name="action" value="update_user">
                            <input type="hidden" name="user_id" value="<?php echo e($user['user_id']); ?>">
                            <input name="name" value="<?php echo e($user['name']); ?>" placeholder="Name">
                            <input name="contact" value="<?php echo e($user['contact']); ?>" placeholder="Contact">
                            <input name="location" value="<?php echo e($user['location']); ?>" placeholder="Location">
                            <button class="btn btn-outline" type="submit">Update</button>
                        </form>
                        <form method="post">
                            <?php echo csrfField(); ?>
                            <input type="hidden" name="action" value="toggle_status">
                            <input type="hidden" name="user_id" value="<?php echo e($user['user_id']); ?>">
                            <?php if ($user['status'] === 'active'): ?>
                                <input type="hidden" name="status" value="deactivated">
                                <button class="btn btn-danger" type="submit" data-confirm="Deactivate this user?">Deactivate</button>
                            <?php else: ?>
                                <input type="hidden" name="status" value="active">
                                <button class="btn btn-success" type="submit">Activate</button>
                            <?php endif; ?>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../views/partials/footer.php'; ?>
