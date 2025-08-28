<?php
session_start();
require_once '../config/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch summary statistics
$stats = [
    'total_donors' => $dbh->query("SELECT COUNT(*) FROM donors")->fetchColumn(),
    'total_users' => $dbh->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'active_donors' => $dbh->query("SELECT COUNT(*) FROM donors WHERE donation_status = 'active'")->fetchColumn(),
    'total_donations' => $dbh->query("SELECT COUNT(*) FROM donations")->fetchColumn(),
    'total_requests' => $dbh->query("SELECT COUNT(*) FROM blood_requests WHERE status = 'pending'")->fetchColumn(),
];

include 'includes/header.php';
?>
<div class="admin-dashboard">
    <h1><i class="fas fa-home"></i> Admin Dashboard</h1>
    
    <div class="stats-container">
        <a href="users.php">
        <div class="stat-card">
            <h3>Total Users</h3>
            <p class="stat-number"><?php echo $stats['total_users']; ?></p>
        </div>
        </a>
        <a href="donors.php">
        <div class="stat-card">
            <h3>Registered Donors</h3>
            <p class="stat-number"><?php echo $stats['total_donors']; ?></p>
        </div>
        </a>
        <a href="donors.php">
        <div class="stat-card">
            <h3>Active Donors</h3>
            <p class="stat-number"><?php echo $stats['active_donors']; ?></p>
        </div>
        </a>
        <a href="blood_requests.php">
        <div class="stat-card">
            <h3>Pending Requests</h3>
            <p class="stat-number"><?php echo $stats['total_requests']; ?></p>
        </div>
        </a>
        <a href="inventory.php">
        <div class="stat-card">
            <h3>Total Donations</h3>
            <p class="stat-number"><?php echo $stats['total_donations']; ?></p>
        </div>
        </a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>