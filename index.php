<?php
// Add this at the very top of the file
define('BASE_URL', rtrim(dirname($_SERVER['PHP_SELF']), '/'));
include 'includes/header.php';
?>

<div class="hero-section card">
    <div class="container">
        <h1 class="hero-title">Give Blood, Save Lives</h1>
        <p class="hero-text">Your donation can save up to three lives. Join our community of life-savers today.</p>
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

<div class="features-section">
    <div class="container">
        <div class="features-grid">
            <div class="feature-card card">
                <i class="fas fa-tint"></i>
                <h3>Blood Donation</h3>
                <p>Safe and easy process that takes less than an hour of your time</p>
            </div>
            <div class="feature-card card">
                <i class="fas fa-hospital"></i>
                <h3>Multiple Locations</h3>
                <p>Convenient donation centers across the city</p>
            </div>
            <div class="feature-card card">
                <i class="fas fa-calendar-check"></i>
                <h3>Easy Scheduling</h3>
                <p>Book your appointment online in just a few clicks</p>
            </div>
            <div class="feature-card card">
                <i class="fas fa-heart"></i>
                <h3>Save Lives</h3>
                <p>Help patients in critical need of blood transfusions</p>
            </div>
        </div>
    </div>
</div>

<div class="info-section card">
    <div class="container">
        <div class="info-grid">
            <div class="info-content">
                <h2>Why Donate Blood?</h2>
                <ul class="info-list">
                    <li>Blood is needed every two seconds</li>
                    <li>One donation can save up to three lives</li>
                    <li>Safe and simple process</li>
                    <li>Helps patients of all ages</li>
                    <li>Regular donation helps maintain good health</li>
                </ul>
                <a href="learn_more.php" class="btn btn-secondary">Learn More</a>
            </div>
            <div class="info-stats">
                <div class="stat-item card">
                    <h3>4.5M</h3>
                    <p>Lives saved each year through blood donations</p>
                </div>
                <div class="stat-item card">
                    <h3>38K</h3>
                    <p>Blood donations needed daily</p>
                </div>
                <div class="stat-item card">
                    <h3>1 Hour</h3>
                    <p>Average donation time</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="emergency-section card">
    <div class="container">
        <div class="emergency-content">
            <h2>Emergency Blood Need?</h2>
            <p>Contact our 24/7 emergency hotline for immediate assistance</p>
            <div class="emergency-contact">
                <i class="fas fa-phone"></i>
                <a href="tel:1800BLOOD" class="phone-number">1-800-BLOOD</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
