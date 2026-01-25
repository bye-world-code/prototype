<?php
require 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Please enter your email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT id, full_name, password_hash, role FROM donors WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !$user['password_hash'] || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Invalid credentials.';
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            header('Location: dashboard.php');
            exit;
        }
    }
}

include 'partials/header.php';
?>
<section class="form-card">
    <h2>Welcome back</h2>
    <p>Login to access your donor dashboard.</p>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <div><?php echo htmlspecialchars($error); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" data-validate="true">
        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" data-required="true" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            <small class="field-error"></small>
        </div>
        <div>
            <label for="password">Password</label>
            <input id="password" name="password" type="password" data-required="true">
            <small class="field-error"></small>
        </div>
        <button class="btn" type="submit">Login</button>
    </form>
</section>
<?php include 'partials/footer.php'; ?>
