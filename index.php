<?php
require 'config.php';
include 'partials/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div>
            <h1>Donate blood, save lives instantly.</h1>
            <p>Blood on Click connects donors, recipients, and hospitals so that every drop reaches the people who need it most. Join a community that believes in compassionate care and quick access to life-saving blood.</p>
            <div class="actions">
                <a class="btn" href="signup.php">Become a Donor</a>
                <a class="btn btn-outline" href="login.php">Login</a>
            </div>
        </div>
        <div class="hero-card">
            <h3>Why donate?</h3>
            <ul>
                <li>Every donation can save up to three lives.</li>
                <li>Quick searches help connect donors and recipients.</li>
                <li>Track your last donation and stay eligible.</li>
            </ul>
            <p class="badge" style="margin-top:16px;">Give blood. Give hope.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>How Blood on Click helps</h2>
        <div class="cards">
            <div class="card">
                <h3>Secure onboarding</h3>
                <p>Register once and manage your donor profile safely with verified access.</p>
            </div>
            <div class="card">
                <h3>Instant search</h3>
                <p>Search for donors by blood group and city to find the right match fast.</p>
            </div>
            <div class="card">
                <h3>Admin control</h3>
                <p>Admins keep donor data updated with easy add, edit, and delete tools.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="background:#fff;">
    <div class="container hero-grid">
        <div>
            <h2>Ready to make an impact?</h2>
            <p>Join the Blood on Click network and help hospitals respond to emergencies with confidence.</p>
        </div>
        <div>
            <a class="btn" href="signup.php">Sign up today</a>
        </div>
    </div>
</section>
<?php include 'partials/footer.php'; ?>
