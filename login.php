<?php
require_once __DIR__ . '/functions.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit();
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Please enter your email and password.';
    } else {
        $connection = db();
        $stmt = $connection->prepare('SELECT id, full_name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Invalid login credentials.';
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['user'] = [
                'id' => $user['id'],
                'full_name' => $user['full_name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ];

            header('Location: dashboard.php');
            exit();
        }
    }
}

include __DIR__ . '/partials/header.php';
?>
<section class="card">
    <h2>Login</h2>
    <p class="helper-text">Access your donor dashboard or admin tools.</p>

    <?php if ($errors): ?>
        <div class="alert error">
            <?= e($errors[0]) ?>
        </div>
    <?php endif; ?>

    <form id="login-form" method="post">
        <div class="form-row">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" value="<?= e($email) ?>" required>
        </div>
        <div class="form-row">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        <button type="submit">Login</button>
        <p class="helper-text">New donor? <a href="register.php">Create an account</a>.</p>
    </form>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
