<?php
require_once __DIR__ . '/functions.php';
require_admin();

$connection = db();
$id = (int) ($_GET['id'] ?? 0);

$stmt = $connection->prepare('SELECT id, full_name, age, gender, blood_group, contact_number, email, city, last_donation_date FROM donors WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$donor = $result->fetch_assoc();
$stmt->close();

if (!$donor) {
    set_flash('Donor not found.', 'error');
    header('Location: admin_view.php');
    exit();
}

$errors = [];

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
        $check = $connection->prepare('SELECT id FROM donors WHERE email = ? AND id != ? LIMIT 1');
        $check->bind_param('si', $values['email'], $id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $errors[] = 'A donor with this email already exists.';
        }
        $check->close();
    }

    if (!$errors) {
        $stmt = $connection->prepare('UPDATE donors SET full_name = ?, age = ?, gender = ?, blood_group = ?, contact_number = ?, email = ?, city = ?, last_donation_date = ? WHERE id = ?');
        $age = (int) $values['age'];
        $stmt->bind_param(
            'sissssssi',
            $values['full_name'],
            $age,
            $values['gender'],
            $values['blood_group'],
            $values['contact_number'],
            $values['email'],
            $values['city'],
            $values['last_donation_date'],
            $id
        );
        $stmt->execute();
        $stmt->close();

        set_flash('Donor updated successfully.');
        header('Location: admin_view.php');
        exit();
    }

    $donor = array_merge($donor, $values);
}

include __DIR__ . '/partials/header.php';
?>
<section class="card">
    <h2>Edit Donor</h2>
    <p class="helper-text">Update donor information and keep records accurate.</p>

    <?php if ($errors): ?>
        <div class="alert error">
            <?= e($errors[0]) ?>
        </div>
    <?php endif; ?>

    <form id="admin-edit-form" method="post">
        <div class="grid grid-2">
            <div class="form-row">
                <label for="full_name">Full Name</label>
                <input type="text" name="full_name" id="full_name" value="<?= e($donor['full_name']) ?>" required>
            </div>
            <div class="form-row">
                <label for="age">Age</label>
                <input type="number" name="age" id="age" min="18" value="<?= e((string) $donor['age']) ?>" required>
            </div>
            <div class="form-row">
                <label for="gender">Gender</label>
                <select name="gender" id="gender" required>
                    <option value="">Select gender</option>
                    <?php foreach (donor_genders() as $gender): ?>
                        <option value="<?= e($gender) ?>" <?= $donor['gender'] === $gender ? 'selected' : '' ?>><?= e($gender) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <label for="blood_group">Blood Group</label>
                <select name="blood_group" id="blood_group" required>
                    <option value="">Select group</option>
                    <?php foreach (donor_blood_groups() as $group): ?>
                        <option value="<?= e($group) ?>" <?= $donor['blood_group'] === $group ? 'selected' : '' ?>><?= e($group) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <label for="contact_number">Contact Number</label>
                <input type="tel" name="contact_number" id="contact_number" value="<?= e($donor['contact_number']) ?>" required>
            </div>
            <div class="form-row">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" value="<?= e($donor['email']) ?>" required>
            </div>
            <div class="form-row">
                <label for="city">City</label>
                <input type="text" name="city" id="city" value="<?= e($donor['city']) ?>" required>
            </div>
            <div class="form-row">
                <label for="last_donation_date">Last Donation Date</label>
                <input type="date" name="last_donation_date" id="last_donation_date" value="<?= e($donor['last_donation_date']) ?>" required>
            </div>
        </div>
        <button type="submit">Save Changes</button>
    </form>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
