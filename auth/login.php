<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/csrf.php';
require_once __DIR__ . '/../controllers/AuthController.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Email and password are required.';
    }

    if (!$errors) {
        $controller = new AuthController();
        $result = $controller->authenticate($email, $password);
        if (is_array($result) && isset($result['error']) && $result['error'] === 'deactivated') {
            $errors[] = 'Your account is deactivated. Contact admin.';
        } elseif (!$result) {
            $errors[] = 'Invalid credentials.';
        } else {
            $_SESSION['user'] = $result;
            header('Location: /dashboard.php');
            exit;
        }
    }
}

$success = getFlash('success');
$title = 'Login | ' . APP_NAME;
include __DIR__ . '/../views/partials/header.php';
?>
<div class="content">
    <div class="card">
        <h2>Login</h2>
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
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" data-required value="<?php echo e($_POST['email'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" data-required required>
            </div>
            <button class="btn btn-primary" type="submit">Login</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../views/partials/footer.php'; ?>
