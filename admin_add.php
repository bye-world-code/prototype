<?php
require_once __DIR__ . '/functions.php';
require_admin();

$errors = [];
$values = [
    'full_name' => '',
    'age' => '',
    'gender' => '',
    'blood_group' => '',
    'contact_number' => '',
    'email' => '',
    'city' => '',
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
    ];

    foreach ($values as $value) {
        if ($value === '') {
            $errors[] = 'Please fill in all required fields.';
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

    if (!$errors) {
        $connection = db();
        $check = $connection->prepare('SELECT id FROM donors WHERE email = ? LIMIT 1');
        $check->bind_param('s', $values['email']);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $errors[] = 'A donor with this email already exists.';
        }
        $check->close();
    }

    if (!$errors) {
        $connection = db();
        $stmt = $connection->prepare('INSERT INTO donors (full_name, age, gender, blood_group, contact_number, email, city, last_donation_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $age = (int) $values['age'];
        $lastDonationDate = date('Y-m-d');
        $stmt->bind_param(
            'sissssss',
            $values['full_name'],
            $age,
            $values['gender'],
            $values['blood_group'],
            $values['contact_number'],
            $values['email'],
            $values['city'],
            $lastDonationDate
        );
        $stmt->execute();
        $stmt->close();

        set_flash('Donor added successfully.');
        header('Location: admin_view.php');
        exit();
    }
}

include __DIR__ . '/partials/header.php';
?>
<section class="card">
    <h2>Add Donor</h2>
    <p class="helper-text">Admin can add donors without creating a login account.</p>

    <?php if ($errors): ?>
        <div class="alert error">
            <?= e($errors[0]) ?>
        </div>
    <?php endif; ?>

    <form id="admin-add-form" method="post">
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
                <label for="city">City</label>
                <input type="text" name="city" id="city" value="<?= e($values['city']) ?>" required>
            </div>
        </div>
        <button type="submit">Add Donor</button>
    </form>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
