<?php
require 'config.php';
require_admin();

$stmt = $pdo->query('SELECT id, full_name, age, gender, blood_group, contact, email, city FROM donors ORDER BY created_at DESC');
$donors = $stmt->fetchAll();

include 'partials/header.php';
?>
<section class="section">
    <div class="container">
        <h2>All donors</h2>
        <p>Manage donor records from this table.</p>
        <div class="actions" style="margin-top:16px;">
            <a class="btn" href="admin_add.php">Add donor</a>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Blood group</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>City</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$donors): ?>
                    <tr>
                        <td colspan="8">No donors available.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($donors as $donor): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($donor['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($donor['age']); ?></td>
                            <td><?php echo htmlspecialchars($donor['gender']); ?></td>
                            <td><span class="badge"><?php echo htmlspecialchars($donor['blood_group']); ?></span></td>
                            <td><?php echo htmlspecialchars($donor['contact']); ?></td>
                            <td><?php echo htmlspecialchars($donor['email']); ?></td>
                            <td><?php echo htmlspecialchars($donor['city']); ?></td>
                            <td>
                                <div class="actions">
                                    <a href="admin_edit.php?id=<?php echo $donor['id']; ?>">Edit</a>
                                    <a href="admin_delete.php?id=<?php echo $donor['id']; ?>" onclick="return confirm('Delete this donor?');">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include 'partials/footer.php'; ?>
