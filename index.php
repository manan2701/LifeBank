<?php
// Base setup
define('BASE_URL', rtrim(dirname($_SERVER['PHP_SELF']), '/'));
include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="hero-section card gradient-bg">
    <div class="container">
        <h1 class="hero-title">Give Blood, Save Lives ❤️</h1>
        <p class="hero-text">Your small act of kindness can bring a big change. Join our community of life-savers today.</p>
        <div class="cta-buttons">
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="btn">Become a Donor</a>
                <a href="login.php" class="btn btn-outline">Sign In</a>
            <?php else: ?>
                <a href="profile.php" class="btn">View Profile</a>
                <a href="schedule_donation.php" class="btn btn-outline">Schedule Donation</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="features-section">
    <div class="container">
        <h2 class="section-title">Our Services</h2>
        <div class="features-grid">
            <div class="feature-card card">
                <i class="fas fa-tint icon red"></i>
                <h3>Blood Donation</h3>
                <p>Safe, simple, and life-changing — takes less than an hour.</p>
            </div>
            <div class="feature-card card">
                <i class="fas fa-hospital icon blue"></i>
                <h3>Multiple Locations</h3>
                <p>Find donation centers near you with ease and comfort.</p>
            </div>
            <div class="feature-card card">
                <i class="fas fa-calendar-check icon green"></i>
                <h3>Easy Scheduling</h3>
                <p>Book your appointment online — fast and convenient.</p>
            </div>
            <div class="feature-card card">
                <i class="fas fa-heart icon red"></i>
                <h3>Save Lives</h3>
                <p>Every drop counts — help someone in critical need.</p>
            </div>
        </div>
    </div>
</div>

<!-- Why Donate Section -->
<div class="info-section card">
    <div class="container info-grid">
        <div class="info-content">
            <h2>Why Donate Blood?</h2>
            <ul class="info-list">
                <li>🩸 Blood is needed every two seconds</li>
                <li>💉 One donation can save up to three lives</li>
                <li>❤️ Safe and simple process</li>
                <li>👶 Helps patients of all ages</li>
                <li>💪 Improves your own health</li>
            </ul>
        </div>
        <div class="info-stats">
            <div class="stat-item card">
                <h3>4.5M+</h3>
                <p>Lives saved each year through donations</p>
            </div>
            <div class="stat-item card">
                <h3>38K+</h3>
                <p>Blood donations needed every day</p>
            </div>
            <div class="stat-item card">
                <h3>1 Hour</h3>
                <p>Average time for one donation</p>
            </div>
        </div>
    </div>
</div>

<!-- Emergency Section -->
<div class="emergency-section card red-bg">
    <div class="container emergency-content">
        <h2>Emergency Blood Need?</h2>
        <p>Contact our 24/7 emergency hotline for immediate assistance.</p>
        <div class="emergency-contact">
            <i class="fas fa-phone"></i>
            <a href="tel:1800BLOOD" class="phone-number">1-800-BLOOD</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
