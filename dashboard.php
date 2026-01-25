<?php
require 'config.php';
require_login();

$searchResults = [];
$filters = [
    'blood_group' => trim($_GET['blood_group'] ?? ''),
    'city' => trim($_GET['city'] ?? ''),
];

if ($filters['blood_group'] !== '' || $filters['city'] !== '') {
    $query = 'SELECT full_name, age, gender, blood_group, contact, email, city, last_donation_date FROM donors WHERE 1=1';
    $params = [];

    if ($filters['blood_group'] !== '') {
        $query .= ' AND blood_group = ?';
        $params[] = $filters['blood_group'];
    }
    if ($filters['city'] !== '') {
        $query .= ' AND city LIKE ?';
        $params[] = '%' . $filters['city'] . '%';
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $searchResults = $stmt->fetchAll();
}

include 'partials/header.php';
?>
<section class="section">
    <div class="container">
        <h2>Hello, <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Donor'); ?>!</h2>
        <p>Search for donors or manage records if you are an admin.</p>

        <div class="form-card" style="margin-top:24px;">
            <h3>Find a donor</h3>
            <form method="GET">
                <div class="form-row">
                    <div>
                        <label for="blood_group">Blood group</label>
                        <select id="blood_group" name="blood_group">
                            <option value="">Any</option>
                            <?php
                            $groups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                            foreach ($groups as $group):
                            ?>
                                <option value="<?php echo $group; ?>" <?php echo ($filters['blood_group'] === $group) ? 'selected' : ''; ?>><?php echo $group; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="city">City</label>
                        <input id="city" name="city" type="text" placeholder="e.g. Nairobi" value="<?php echo htmlspecialchars($filters['city']); ?>">
                    </div>
                </div>
                <button class="btn" type="submit">Search</button>
            </form>
        </div>

        <?php if ($filters['blood_group'] !== '' || $filters['city'] !== ''): ?>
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
                        <th>Last donation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$searchResults): ?>
                        <tr>
                            <td colspan="8">No donors found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($searchResults as $donor): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($donor['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($donor['age']); ?></td>
                                <td><?php echo htmlspecialchars($donor['gender']); ?></td>
                                <td><span class="badge"><?php echo htmlspecialchars($donor['blood_group']); ?></span></td>
                                <td><?php echo htmlspecialchars($donor['contact']); ?></td>
                                <td><?php echo htmlspecialchars($donor['email']); ?></td>
                                <td><?php echo htmlspecialchars($donor['city']); ?></td>
                                <td><?php echo htmlspecialchars($donor['last_donation_date'] ?? 'N/A'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            <div class="section" style="padding-bottom:0;">
                <h3>Admin quick actions</h3>
                <div class="actions">
                    <a class="btn" href="admin_add.php">Add donor</a>
                    <a class="btn btn-outline" href="admin_view.php">View all donors</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php include 'partials/footer.php'; ?>
