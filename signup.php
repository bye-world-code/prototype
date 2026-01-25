<?php
require 'config.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $blood_group = trim($_POST['blood_group'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $city = trim($_POST['city'] ?? '');
    $last_donation_date = trim($_POST['last_donation_date'] ?? '');

    if ($full_name === '' || $age === '' || $gender === '' || $blood_group === '' || $contact === '' || $email === '' || $password === '' || $city === '') {
        $errors[] = 'Please fill in all required fields.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please provide a valid email address.';
    }

    if (!empty($age) && (!is_numeric($age) || (int)$age < 18)) {
        $errors[] = 'Donors must be at least 18 years old.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM donors WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email already registered. Please login.';
        }
    }

    if (!$errors) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO donors (full_name, age, gender, blood_group, contact, email, password_hash, city, last_donation_date, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $full_name,
            (int)$age,
            $gender,
            $blood_group,
            $contact,
            $email,
            $password_hash,
            $city,
            $last_donation_date ?: null,
            'donor'
        ]);
        $success = 'Registration successful. Please login to continue.';
    }
}

include 'partials/header.php';
?>
<section class="form-card">
    <h2>Create your donor account</h2>
    <p>Complete the form to join Blood on Click.</p>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <div><?php echo htmlspecialchars($error); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" data-validate="true">
        <div>
            <label for="full_name">Full name</label>
            <input id="full_name" name="full_name" type="text" data-required="true" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
            <small class="field-error"></small>
        </div>
        <div class="form-row">
            <div>
                <label for="age">Age</label>
                <input id="age" name="age" type="number" min="18" data-required="true" value="<?php echo htmlspecialchars($_POST['age'] ?? ''); ?>">
                <small class="field-error"></small>
            </div>
            <div>
                <label for="gender">Gender</label>
                <select id="gender" name="gender" data-required="true">
                    <option value="">Select</option>
                    <?php foreach (['Male', 'Female', 'Other'] as $option): ?>
                        <option value="<?php echo $option; ?>" <?php echo (($_POST['gender'] ?? '') === $option) ? 'selected' : ''; ?>><?php echo $option; ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="field-error"></small>
            </div>
            <div>
                <label for="blood_group">Blood group</label>
                <select id="blood_group" name="blood_group" data-required="true">
                    <option value="">Select</option>
                    <?php
                    $groups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                    foreach ($groups as $group):
                    ?>
                        <option value="<?php echo $group; ?>" <?php echo (($_POST['blood_group'] ?? '') === $group) ? 'selected' : ''; ?>><?php echo $group; ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="field-error"></small>
            </div>
        </div>
        <div class="form-row">
            <div>
                <label for="contact">Contact number</label>
                <input id="contact" name="contact" type="text" data-required="true" value="<?php echo htmlspecialchars($_POST['contact'] ?? ''); ?>">
                <small class="field-error"></small>
            </div>
            <div>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" data-required="true" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                <small class="field-error"></small>
            </div>
        </div>
        <div class="form-row">
            <div>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" data-required="true">
                <small class="field-error"></small>
            </div>
            <div>
                <label for="city">City</label>
                <input id="city" name="city" type="text" data-required="true" value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>">
                <small class="field-error"></small>
            </div>
        </div>
        <div>
            <label for="last_donation_date">Last donation date (optional)</label>
            <input id="last_donation_date" name="last_donation_date" type="date" value="<?php echo htmlspecialchars($_POST['last_donation_date'] ?? ''); ?>">
        </div>
        <button class="btn" type="submit">Create account</button>
    </form>
</section>
<?php include 'partials/footer.php'; ?>
