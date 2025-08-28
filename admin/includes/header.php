<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LifeStream Blood Bank Admin Panel">
    <title>Admin Panel - LifeStream</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- Core Styles -->
    <link rel="stylesheet" href="../styles/common.css">
    <link rel="stylesheet" href="styles/admin.css">
</head>
<body>
    <?php if (isset($_SESSION['admin_id'])): ?>

    <div class="nav-horizontal">
    <div class="nav-brand">
                <a href="index.php" class="active">
                    <i class="fas fa-tint"></i>
                    <span>LifeStream</span>
                </a>
            </div>
            <div class="nav-profile">
                <div class="admin-info">
                    <span class="admin-role">Administrator</span>
                </div>
                <a href="logout.php" class="admin-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
    </div>    
    <button class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </button>
    <nav class="admin-nav" id="adminNav">
        <div class="nav-content">
            <ul class="nav-links">
                <li>
                    <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="users.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i> Users
                    </a>
                </li>
                <li>
                    <a href="donors.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'donors.php' ? 'active' : ''; ?>">
                        <i class="fas fa-user-shield"></i> Donors
                    </a>
                </li>
                <li>
                    <a href="blood_requests.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'blood_requests.php' ? 'active' : ''; ?>">
                        <i class="fas fa-hand-holding-medical"></i> Blood Requests
                    </a>
                </li>
                <li>
                <a href="scheduled_requests.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'scheduled_requests.php' ? 'active' : ''; ?>">
                        <i class="fas fa-calendar-check"></i> Scheduled Requests
                    </a>
                </li>
                <li>
                    <a href="inventory.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'inventory.php' ? 'active' : ''; ?>">
                        <i class="fas fa-warehouse"></i> Inventory
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    <?php endif; ?>
    <main class="admin-main">
</body>
</html>