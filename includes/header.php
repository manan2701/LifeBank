<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$current_page = basename($_SERVER['PHP_SELF']);

// Check if user is a donor
$is_donor = false;
if (isset($_SESSION['user_id'])) {
    $stmt = $dbh->prepare("SELECT donor_id FROM donors WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $is_donor = $stmt->rowCount() > 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LifeStream Blood Bank - Donate blood and save lives">
    <title>LifeStream Blood Bank</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- Core Styles -->
    <link rel="stylesheet" href="/styles/common.css">
    <link rel="stylesheet" href="/styles/header.css">
    <link rel="stylesheet" href="/styles/footer.css">
    
    <!-- Page Specific Styles -->
    <?php
    $current_page = basename($_SERVER['PHP_SELF'], '.php');
    switch ($current_page) {
        case 'profile':
            echo '<link rel="stylesheet" href="/styles/profile.css">';
            break;
        case 'donors':
            echo '<link rel="stylesheet" href="/styles/donors.css">';
            break;
        case 'login':
        case 'register':
        case 'become_donor':
        case 'request_blood':
            echo '<link rel="stylesheet" href="/styles/auth.css">';
            break;
    }
    ?>
</head>
<body>
    <header class="site-header">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <i class="fas fa-tint"></i>
                <span>LifeStream</span>
            </a>
            <!-- <input type="checkbox" id="menu-toggle"> -->
            <label for="menu-toggle" class="hamburger">
                <i class="fas fa-bars"></i>
            </label>
            <nav class="nav-bar">
                <a href="index.php" class="<?php echo $current_page === 'index' ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="donors.php" class="<?php echo $current_page === 'donors' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Donors
                </a>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="login.php" class="<?php echo $current_page === 'login' ? 'active' : ''; ?>">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                <?php else: ?>
                    <?php if ($is_donor): ?>
                        <a href="schedule_donation.php" class="<?php echo $current_page === 'schedule_donation' ? 'active' : ''; ?>">
                            <i class="fas fa-clock"></i> Schedule Donation
                        </a>
                    <?php else: ?>
                        <a href="become_donor.php" class="<?php echo $current_page === 'become_donor' ? 'active' : ''; ?>">
                            <i class="fas fa-hand-holding-medical"></i> Become a Donor
                        </a>
                    <?php endif; ?>
                    <a href="request_blood.php" class="<?php echo $current_page === 'request_blood' ? 'active' : ''; ?>">
                        <i class="fas fa-hand-holding-medical"></i> Request Blood
                    </a>
                    <a href="profile.php" class="<?php echo $current_page === 'profile' ? 'active' : ''; ?>">
                        <i class="fas fa-user"></i> Profile
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="content">