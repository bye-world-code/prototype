<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/csrf.php';
require_once __DIR__ . '/../controllers/AuthController.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    }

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
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if (!in_array($role, [ROLE_DONOR, ROLE_SEEKER, ROLE_BANK, ROLE_ADMIN], true)) {
        $errors[] = 'Select a valid role.';
    }

    if (!$errors) {
        $controller = new AuthController();
        try {
            $controller->register([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'contact' => $contact,
                'location' => $location,
                'role' => $role,
                'status' => 'active',
            ]);
            setFlash('success', 'Registration successful. Please login.');
            header('Location: /auth/login.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Email already exists or database error.';
        }
    }
}

$title = 'Register | ' . APP_NAME;
include __DIR__ . '/../views/partials/header.php';
?>
<div class="content">
    <div class="card">
        <h2>Create Account</h2>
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
                    <label for="name">Full Name</label>
                    <input id="name" name="name" data-required value="<?php echo e($_POST['name'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" data-required value="<?php echo e($_POST['email'] ?? ''); ?>" required>
                </div>
            </div>
            <div class="grid grid-2">
                <div class="form-group">
                    <label for="contact">Contact</label>
                    <input id="contact" name="contact" data-required value="<?php echo e($_POST['contact'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="location">City/Area</label>
                    <input id="location" name="location" data-required value="<?php echo e($_POST['location'] ?? ''); ?>" required>
                </div>
            </div>
            <div class="grid grid-2">
                <div class="form-group">
                    <label for="role">Register As</label>
                    <select id="role" name="role" data-required required>
                        <option value="">Select role</option>
                        <option value="donor" <?php echo (($_POST['role'] ?? '') === 'donor') ? 'selected' : ''; ?>>Donor</option>
                        <option value="seeker" <?php echo (($_POST['role'] ?? '') === 'seeker') ? 'selected' : ''; ?>>Blood Seeker</option>
                        <option value="bloodbank" <?php echo (($_POST['role'] ?? '') === 'bloodbank') ? 'selected' : ''; ?>>Blood Bank</option>
                        <option value="admin" <?php echo (($_POST['role'] ?? '') === 'admin') ? 'selected' : ''; ?>>Admin (for demo)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" data-required required>
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Register</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../views/partials/footer.php'; ?>
