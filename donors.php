<?php
require_once 'includes/header.php';

// Fetch all active donors with their user information
$stmt = $dbh->prepare("
    SELECT 
        u.full_name,
        u.email,
        u.phone,
        u.gender,
        u.address,
        TIMESTAMPDIFF(YEAR, u.dob, CURDATE()) as age,
        d.blood_group,
        d.weight,
        d.last_donation_date,
        d.donation_status,
        (SELECT COUNT(*) FROM donations WHERE donor_id = d.donor_id) as total_donations
    FROM donors d
    JOIN users u ON d.user_id = u.id
    WHERE d.donation_status = 'active'
    ORDER BY d.last_donation_date DESC
");
$stmt->execute();
$donors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="styles/donors.css">

<div class="container">
    <h2><i class="fas fa-users"></i> Active Blood Donors</h2>
    
    <?php if (empty($donors)): ?>
        <div class="no-donors">
            <i class="fas fa-user-times"></i>
            <p>No active donors registered yet.</p>
        </div>
    <?php else: ?>
        <div class="donors-container">
            <?php foreach ($donors as $donor): ?>
                <div class="donor-card">
                    <div class="avatar">
                        <i class="fas <?php echo $donor['gender'] === 'female' ? 'fa-female' : ($donor['gender'] === 'male' ? 'fa-male' : 'fa-user'); ?>"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($donor['full_name']); ?></h3>
                    <div class="donor-info">
                        <p class="blood-type">
                            <i class="fas fa-tint"></i>
                            Blood Group: <?php echo htmlspecialchars($donor['blood_group']); ?>
                        </p>
                        <p>
                            <i class="fas fa-birthday-cake"></i>
                            Age: <?php echo htmlspecialchars($donor['age']); ?> years
                        </p>
                        <p>
                            <i class="fas fa-weight"></i>
                            Weight: <?php echo htmlspecialchars($donor['weight']); ?> kg
                        </p>
                        <p>
                            <i class="fas fa-award"></i>
                            Donations: <?php echo htmlspecialchars($donor['total_donations']); ?>
                        </p>
                        <?php if ($donor['last_donation_date']): ?>
                            <p>
                                <i class="fas fa-calendar-alt"></i>
                                Last Donation: <?php echo date('M d, Y', strtotime($donor['last_donation_date'])); ?>
                            </p>
                        <?php endif; ?>
                        <?php if ($donor['phone']): ?>
                            <p>
                                <i class="fas fa-phone"></i>
                                <?php echo htmlspecialchars($donor['phone']); ?>
                            </p>
                        <?php endif; ?>
                        <?php if ($donor['address']): ?>
                            <p>
                                <i class="fas fa-map-marker-alt"></i>
                                <?php echo htmlspecialchars($donor['address']); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>