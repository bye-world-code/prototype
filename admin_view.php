<?php
require_once __DIR__ . '/functions.php';
require_admin();

$connection = db();
$result = $connection->query('SELECT id, full_name, age, gender, blood_group, contact_number, email, city, last_donation_date FROM donors ORDER BY created_at DESC');
$donors = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

include __DIR__ . '/partials/header.php';
?>
<section class="card">
    <h2>Manage Donors</h2>
    <p class="helper-text">Edit or delete donor information as needed.</p>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Blood Group</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>City</th>
                    <th>Last Donation</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$donors): ?>
                    <tr>
                        <td colspan="9">No donors found yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($donors as $donor): ?>
                        <tr>
                            <td><?= e($donor['full_name']) ?></td>
                            <td><?= e((string) $donor['age']) ?></td>
                            <td><?= e($donor['gender']) ?></td>
                            <td><span class="badge"><?= e($donor['blood_group']) ?></span></td>
                            <td><?= e($donor['contact_number']) ?></td>
                            <td><?= e($donor['email']) ?></td>
                            <td><?= e($donor['city']) ?></td>
                            <td><?= e($donor['last_donation_date']) ?></td>
                            <td>
                                <div class="inline-actions">
                                    <a href="admin_edit.php?id=<?= e((string) $donor['id']) ?>" class="btn-link">Edit</a>
                                    <form method="post" action="admin_delete.php" onsubmit="return confirm('Delete this donor?');">
                                        <input type="hidden" name="id" value="<?= e((string) $donor['id']) ?>">
                                        <button type="submit" class="secondary">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
