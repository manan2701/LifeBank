<?php 
include 'includes/header.php';
require 'config/db.php';

// Handle appointment cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cancel_appointment') {
    if (isset($_POST['appointment_id'])) {
        $stmt = $dbh->prepare("DELETE FROM donation_schedule WHERE id = ? AND user_id = ?");
        $result = $stmt->execute([$_POST['appointment_id'], $_SESSION['user_id']]);
        if ($result) {
            header('Location: ' . $_SERVER['PHP_SELF'] . '#scheduled');
            exit();
        }
    }
}

// Handle collect button action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'collect') {
    $request_id = $_POST['request_id'];
    $stmt = $dbh->prepare("UPDATE blood_requests SET is_collected = 1 WHERE id = ? AND user_id = ?");
    $stmt->execute([$request_id, $_SESSION['user_id']]);
    header('Location: ' . $_SERVER['PHP_SELF'] . '#requests');
    exit();
}

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user and donor details
$stmt = $dbh->prepare("
    SELECT u.*, d.blood_group, d.age, d.weight, d.last_donation_date, 
           d.health_issues, d.donation_status, d.donor_id
    FROM users u 
    LEFT JOIN donors d ON u.id = d.user_id 
    WHERE u.id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    $stmt = $dbh->prepare("UPDATE users SET full_name = ?, phone = ?, address = ? WHERE id = ?");
    $stmt->execute([$full_name, $phone, $address, $_SESSION['user_id']]);
    
    // Refresh user data after update
    header('Location: ' . $_SERVER['PHP_SELF'] . '#profile');
    exit();
}

// Fetch user's donations if they are a donor
$donations = [];
$total_units = 0;
if ($user['donor_id']) {
    $stmt = $dbh->prepare("
        SELECT donation_id as id, donation_date, blood_group, 
               quantity_ml as units, 'Completed' as status
        FROM donations 
        WHERE donor_id = ?
        ORDER BY donation_date DESC
    ");
    $stmt->execute([$user['donor_id']]);
    $donations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $total_units = array_sum(array_column($donations, 'units'));
}

// Fetch scheduled donations
$stmt = $dbh->prepare("
    SELECT * 
    FROM donation_schedule 
    WHERE user_id = ? AND status = 'scheduled'
    ORDER BY scheduled_date ASC
");
$stmt->execute([$_SESSION['user_id']]);
$scheduled_donations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="profile-container">
    <div class="profile-header">
        <div class="profile-header-content">
            <div class="avatar-circle">
                <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
            </div>
            <div class="profile-info">
                <h2><?php echo htmlspecialchars($user['full_name']); ?></h2>
                <div class="profile-details">
                    <?php if ($user['donor_id']): ?>
                        <span class="detail-item">
                            <i class="fas fa-tint"></i>
                            Blood Group: <?php echo htmlspecialchars($user['blood_group']); ?>
                        </span>
                        <span class="detail-item">
                            <i class="fas fa-user"></i>
                            Age: <?php echo htmlspecialchars($user['age']); ?>
                        </span>
                        <span class="detail-item">
                            <i class="fas fa-weight"></i>
                            Weight: <?php echo htmlspecialchars($user['weight']); ?> kg
                        </span>
                        <span class="detail-item donor-status">
                            <i class="fas fa-heartbeat"></i>
                            Status: <?php echo htmlspecialchars(ucfirst($user['donation_status'])); ?>
                        </span>
                    <?php endif; ?>
                    <span class="detail-item">
                        <i class="fas fa-phone"></i>
                        <?php echo htmlspecialchars($user['phone']); ?>
                    </span>
                    <span class="detail-item">
                        <i class="fas fa-envelope"></i>
                        <?php echo htmlspecialchars($user['email']); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-navigation">
        <nav class="profile-nav">
            <a href="#profile" class="nav-item active" data-section="profile">
                <i class="fas fa-user-circle"></i> My Profile
            </a>
            <a href="#edit" class="nav-item" data-section="edit">
                <i class="fas fa-edit"></i> Update Profile
            </a>
            <?php if ($user['donor_id']): ?>
            <a href="#donations" class="nav-item" data-section="donations">
                <i class="fas fa-tint"></i> My Donations
            </a>
            <a href="#scheduled" class="nav-item" data-section="scheduled">
                <i class="fas fa-calendar-check"></i> Schedule Donation
            </a>
            <?php endif; ?>
            <a href="#requests" class="nav-item" data-section="requests">
                <i class="fas fa-hand-holding-medical"></i> Blood Requests
            </a>
        </nav>
    </div>

    <div class="profile-sections">
        <!-- My Profile Section -->
        <?php include 'profile_sections/my_profile.php'; ?>

        <!-- Update Profile Section -->
        <?php include 'profile_sections/update_profile.php'; ?>

        <!-- Donations History Section -->
        <?php if ($user['donor_id']): ?>
            <?php include 'profile_sections/donations.php'; ?>
            <?php include 'profile_sections/schedule.php'; ?>
        <?php endif; ?>

        <!-- Blood Requests Section -->
        <?php include 'profile_sections/requests.php'; ?>
    </div>

    <div class="logout-section">
        <a href="logout.php" class="btn btn-danger">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const navItems = document.querySelectorAll('.nav-item[data-section]');
    const sections = document.querySelectorAll('.profile-section');
    
    // Function to show active section
    function showSection(sectionId) {
        // Hide all sections
        sections.forEach(section => {
            section.style.display = 'none';
            section.classList.remove('active');
        });
        
        // Remove active class from all nav items
        navItems.forEach(nav => nav.classList.remove('active'));
        
        // Show selected section and activate nav item
        const section = document.getElementById(sectionId);
        const navItem = document.querySelector(`.nav-item[data-section="${sectionId}"]`);
        
        if (section && navItem) {
            section.style.display = 'block';
            section.classList.add('active');
            navItem.classList.add('active');
            
            // Load dynamic content if needed
            if (sectionId === 'requests') {
                loadBloodRequests();
            }
        }
    }
    
    // Handle navigation clicks
    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const sectionId = this.getAttribute('data-section');
            history.pushState(null, '', `#${sectionId}`);
            showSection(sectionId);
        });
    });
    
    // Handle browser back/forward
    window.addEventListener('popstate', function() {
        const hash = window.location.hash.substring(1) || 'profile';
        showSection(hash);
    });
    
    // Handle initial load
    const initialSection = window.location.hash.substring(1) || 'profile';
    showSection(initialSection);
    
    // Handle appointment cancellation
    document.querySelectorAll('.cancel-appointment').forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm('Are you sure you want to cancel this appointment?')) {
                const appointmentId = this.getAttribute('data-id');
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="cancel_appointment">
                    <input type="hidden" name="appointment_id" value="${appointmentId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        });
    });

    // Handle view appointment details
    document.querySelectorAll('.view-appointment').forEach(btn => {
        btn.addEventListener('click', function() {
            const appointmentId = this.getAttribute('data-id');
            const row = this.closest('tr');
            const date = row.cells[0].textContent;
            const time = row.cells[1].textContent;
            const location = row.cells[2].textContent;
            
            alert(`Appointment Details:\nDate: ${date}\nTime: ${time}\nLocation: ${location}\n\nPlease arrive 15 minutes before your scheduled time.`);
        });
    });

    // Handle new blood request
    document.querySelector('.new-request-btn')?.addEventListener('click', function() {
        window.location.href = 'request_blood.php';
    });
});

function loadBloodRequests() {
    // Add AJAX call to load blood requests if needed
}
</script>

<?php include 'includes/footer.php'; ?>