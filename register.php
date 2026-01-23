<?php
require_once __DIR__ . '/functions.php';

$errors = [];
$values = [
    'full_name' => '',
    'age' => '',
    'gender' => '',
    'blood_group' => '',
    'contact_number' => '',
    'email' => '',
    'city' => '',
    'last_donation_date' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = [
        'full_name' => trim($_POST['full_name'] ?? ''),
        'age' => trim($_POST['age'] ?? ''),
        'gender' => trim($_POST['gender'] ?? ''),
        'blood_group' => trim($_POST['blood_group'] ?? ''),
        'contact_number' => trim($_POST['contact_number'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'city' => trim($_POST['city'] ?? ''),
        'last_donation_date' => trim($_POST['last_donation_date'] ?? ''),
    ];
    $password = $_POST['password'] ?? '';

    foreach ($values as $field => $value) {
        if ($value === '') {
            $errors[] = 'Please complete all required fields.';
            break;
        }
    }

    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (!in_array($values['gender'], donor_genders(), true)) {
        $errors[] = 'Please select a valid gender.';
    }

    if (!in_array($values['blood_group'], donor_blood_groups(), true)) {
        $errors[] = 'Please select a valid blood group.';
    }

    if (!is_numeric($values['age']) || (int) $values['age'] < 18) {
        $errors[] = 'Please enter a valid age (18+).';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if (!$errors) {
        $connection = db();
        $checkStmt = $connection->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $checkStmt->bind_param('s', $values['email']);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $errors[] = 'This email address is already registered.';
        }
        $checkStmt->close();
    }

    if (!$errors) {
        $donorCheck = $connection->prepare('SELECT id FROM donors WHERE email = ? LIMIT 1');
        $donorCheck->bind_param('s', $values['email']);
        $donorCheck->execute();
        $donorCheck->store_result();

        if ($donorCheck->num_rows > 0) {
            $errors[] = 'A donor with this email already exists.';
        }
        $donorCheck->close();
    }

    if (!$errors) {
        $connection->begin_transaction();
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $userStmt = $connection->prepare('INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)');
            $role = 'donor';
            $userStmt->bind_param('ssss', $values['full_name'], $values['email'], $hash, $role);
            $userStmt->execute();
            $userId = $userStmt->insert_id;
            $userStmt->close();

            $donorStmt = $connection->prepare('INSERT INTO donors (user_id, full_name, age, gender, blood_group, contact_number, email, city, last_donation_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $age = (int) $values['age'];
            $donorStmt->bind_param(
                'isissssss',
                $userId,
                $values['full_name'],
                $age,
                $values['gender'],
                $values['blood_group'],
                $values['contact_number'],
                $values['email'],
                $values['city'],
                $values['last_donation_date']
            );
            $donorStmt->execute();
            $donorStmt->close();

            $connection->commit();

            set_flash('Registration successful. You can now log in.');
            header('Location: login.php');
            exit();
        } catch (Throwable $e) {
            $connection->rollback();
            $errors[] = 'Unable to register at the moment. Please try again.';
        }
    }
}

include __DIR__ . '/partials/header.php';
?>
<section class="card">
    <h2>Create Donor Account</h2>
    <p class="helper-text">Register as a donor to access the Blood on Click dashboard.</p>

    <?php if ($errors): ?>
        <div class="alert error">
            <?= e($errors[0]) ?>
        </div>
    <?php endif; ?>

    <form id="register-form" method="post">
        <div class="grid grid-2">
            <div class="form-row">
                <label for="full_name">Full Name</label>
                <input type="text" name="full_name" id="full_name" value="<?= e($values['full_name']) ?>" required>
            </div>
            <div class="form-row">
                <label for="age">Age</label>
                <input type="number" name="age" id="age" min="18" value="<?= e($values['age']) ?>" required>
            </div>
            <div class="form-row">
                <label for="gender">Gender</label>
                <select name="gender" id="gender" required>
                    <option value="">Select gender</option>
                    <?php foreach (donor_genders() as $gender): ?>
                        <option value="<?= e($gender) ?>" <?= $values['gender'] === $gender ? 'selected' : '' ?>><?= e($gender) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <label for="blood_group">Blood Group</label>
                <select name="blood_group" id="blood_group" required>
                    <option value="">Select group</option>
                    <?php foreach (donor_blood_groups() as $group): ?>
                        <option value="<?= e($group) ?>" <?= $values['blood_group'] === $group ? 'selected' : '' ?>><?= e($group) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <label for="contact_number">Contact Number</label>
                <input type="tel" name="contact_number" id="contact_number" value="<?= e($values['contact_number']) ?>" required>
            </div>
            <div class="form-row">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" value="<?= e($values['email']) ?>" required>
            </div>
            <div class="form-row">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" minlength="6" required>
            </div>
            <div class="form-row">
                <label for="city">City</label>
                <input type="text" name="city" id="city" value="<?= e($values['city']) ?>" required>
            </div>
            <div class="form-row">
                <label for="last_donation_date">Last Donation Date</label>
                <input type="date" name="last_donation_date" id="last_donation_date" value="<?= e($values['last_donation_date']) ?>" required>
            </div>
        </div>
        <button type="submit">Create Account</button>
        <p class="helper-text">Already registered? <a href="login.php">Login here</a>.</p>
    </form>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
