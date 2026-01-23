<?php
require_once __DIR__ . '/functions.php';
require_login();

include __DIR__ . '/partials/header.php';
?>
<section class="card">
    <h2>Search Donors</h2>
    <p class="helper-text">Filter donors by blood group and city to find a match fast.</p>

    <form id="search-form" class="card">
        <div class="grid grid-2">
            <div class="form-row">
                <label for="blood_group">Blood Group</label>
                <select name="blood_group" id="blood_group">
                    <option value="">Any</option>
                    <?php foreach (donor_blood_groups() as $group): ?>
                        <option value="<?= e($group) ?>"><?= e($group) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <label for="city">City</label>
                <input type="text" name="city" id="city" placeholder="Enter city">
            </div>
        </div>
        <button type="submit">Search</button>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Blood Group</th>
                    <th>Contact</th>
                    <th>City</th>
                </tr>
            </thead>
            <tbody id="search-results">
                <tr>
                    <td colspan="6">Use the form above to search for donors.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
