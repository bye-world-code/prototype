<?php
require 'config.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT id, full_name, age, gender, blood_group, contact, email, city FROM donors WHERE id = ?');
$stmt->execute([$id]);
$donor = $stmt->fetch();

if (!$donor) {
    header('Location: admin_view.php');
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $blood_group = trim($_POST['blood_group'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $city = trim($_POST['city'] ?? '');

    if ($full_name === '' || $age === '' || $gender === '' || $blood_group === '' || $contact === '' || $email === '' || $city === '') {
        $errors[] = 'All fields are required.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please provide a valid email address.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM donors WHERE email = ? AND id != ?');
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            $errors[] = 'Another donor already uses this email.';
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE donors SET full_name = ?, age = ?, gender = ?, blood_group = ?, contact = ?, email = ?, city = ? WHERE id = ?');
        $stmt->execute([
            $full_name,
            (int)$age,
            $gender,
            $blood_group,
            $contact,
            $email,
            $city,
            $id
        ]);
        $success = 'Donor updated successfully.';
        $donor = array_merge($donor, [
            'full_name' => $full_name,
            'age' => $age,
            'gender' => $gender,
            'blood_group' => $blood_group,
            'contact' => $contact,
            'email' => $email,
            'city' => $city,
        ]);
    }
}

include 'partials/header.php';
?>
<section class="form-card">
    <h2>Edit donor</h2>
    <p>Update donor information below.</p>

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
            <input id="full_name" name="full_name" type="text" data-required="true" value="<?php echo htmlspecialchars($donor['full_name']); ?>">
            <small class="field-error"></small>
        </div>
        <div class="form-row">
            <div>
                <label for="age">Age</label>
                <input id="age" name="age" type="number" min="18" data-required="true" value="<?php echo htmlspecialchars($donor['age']); ?>">
                <small class="field-error"></small>
            </div>
            <div>
                <label for="gender">Gender</label>
                <select id="gender" name="gender" data-required="true">
                    <?php foreach (['Male', 'Female', 'Other'] as $option): ?>
                        <option value="<?php echo $option; ?>" <?php echo ($donor['gender'] === $option) ? 'selected' : ''; ?>><?php echo $option; ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="field-error"></small>
            </div>
            <div>
                <label for="blood_group">Blood group</label>
                <select id="blood_group" name="blood_group" data-required="true">
                    <?php
                    $groups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                    foreach ($groups as $group):
                    ?>
                        <option value="<?php echo $group; ?>" <?php echo ($donor['blood_group'] === $group) ? 'selected' : ''; ?>><?php echo $group; ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="field-error"></small>
            </div>
        </div>
        <div class="form-row">
            <div>
                <label for="contact">Contact</label>
                <input id="contact" name="contact" type="text" data-required="true" value="<?php echo htmlspecialchars($donor['contact']); ?>">
                <small class="field-error"></small>
            </div>
            <div>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" data-required="true" value="<?php echo htmlspecialchars($donor['email']); ?>">
                <small class="field-error"></small>
            </div>
        </div>
        <div>
            <label for="city">City</label>
            <input id="city" name="city" type="text" data-required="true" value="<?php echo htmlspecialchars($donor['city']); ?>">
            <small class="field-error"></small>
        </div>
        <button class="btn" type="submit">Save changes</button>
    </form>
</section>
<?php include 'partials/footer.php'; ?>
