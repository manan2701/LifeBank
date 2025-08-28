<?php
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

// Fetch user's blood requests
$stmt = $dbh->prepare("
    SELECT * FROM blood_requests 
    WHERE user_id = ? 
    ORDER BY requested_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$blood_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div id="requests" class="profile-section">
    <h3><i class="fas fa-hand-holding-medical"></i> Blood Requests</h3>
    <div class="section-header">
        <div class="section-actions">
            <a href="request_blood.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> New Blood Request
            </a>
        </div>
    </div>

    <?php if (!empty($blood_requests)): ?>
        <table class="donation-table">
            <thead>
                <tr>
                    <th>Patient Name</th>
                    <th>Blood Group</th>
                    <th>Units</th>
                    <th>Status</th>
                    <th>Requested Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($blood_requests as $request): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($request['your_name']); ?></td>
                        <td><?php echo htmlspecialchars($request['blood_group']); ?></td>
                        <td><?php echo htmlspecialchars($request['units_needed']); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo strtolower($request['status']); ?>">
                                <?php echo ucfirst($request['status']); ?>
                            </span>
                            <?php if ($request['status'] === 'approved' && !$request['is_collected']): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                    <button type="submit" name="action" value="collect" class="collect-button">
                                        <i class="fas fa-hand-holding-medical"></i> Collect
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($request['requested_at'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state">
            <p class="empty-state-message">No blood requests found.</p>
            <p class="empty-state-description">Click the button above to make a new blood request.</p>
        </div>
    <?php endif; ?>
</div>