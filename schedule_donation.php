<?php
include 'includes/header.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user's donor status and last donation date
$stmt = $dbh->prepare("
    SELECT d.*, u.full_name, u.phone
    FROM donors d
    JOIN users u ON d.user_id = u.id
    WHERE d.user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$donor = $stmt->fetch(PDO::FETCH_ASSOC);

// Redirect if not a donor
if (!$donor) {
    header('Location: become_donor.php');
    exit();
}

// Check eligibility (3 months since last donation)
$isEligible = true;
$nextEligibleDate = null;
if ($donor['last_donation_date']) {
    $lastDonation = strtotime($donor['last_donation_date']);
    $nextEligibleDate = date('Y-m-d', strtotime('+3 months', $lastDonation));
    $isEligible = strtotime($nextEligibleDate) <= time();
}

// Define locations with more details (no need for database table)
$locations = [
    'Main Blood Bank Center - 123 Main Street',
    'North Branch Center - 456 North Ave',
    'South Branch Center - 789 South Blvd',
    'East Branch Center - 321 East Road',
    'West Branch Center - 654 West Lane'
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $isEligible) {
    $scheduled_date = $_POST['scheduled_date'];
    $scheduled_time = $_POST['scheduled_time'];
    $location = $_POST['location'];
    
    $errors = [];
    
    // Validate date and time
    if (strtotime($scheduled_date) < strtotime('today')) {
        $errors[] = "Please select a future date";
    }
    
    if (empty($location) || !in_array($location, $locations)) {
        $errors[] = "Please select a valid donation location";
    }
    
    if (empty($errors)) {
        try {
            $stmt = $dbh->prepare("
                INSERT INTO donation_schedule 
                (user_id, scheduled_date, scheduled_time, location, status) 
                VALUES (?, ?, ?, ?, 'scheduled')
            ");
            
            $stmt->execute([
                $_SESSION['user_id'],
                $scheduled_date,
                $scheduled_time,
                $location
            ]);
            
            $_SESSION['schedule_success'] = true;
            header('Location: profile.php?schedule=success');
            exit();
        } catch (PDOException $e) {
            $error_message = "An error occurred. Please try again.";
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
}

// Define time slots
$timeSlots = [
    '09:00:00' => '9:00 AM',
    '10:00:00' => '10:00 AM',
    '11:00:00' => '11:00 AM',
    '12:00:00' => '12:00 PM',
    '14:00:00' => '2:00 PM',
    '15:00:00' => '3:00 PM',
    '16:00:00' => '4:00 PM'
];
?>

<link rel="stylesheet" href="styles/schedule.css">

<div class="schedule-container">
    <h2><i class="fas fa-calendar-plus"></i> Schedule Blood Donation</h2>
    
    <?php if (!$isEligible): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                <h4>Not Eligible to Donate</h4>
                <p>You need to wait until your next eligible donation date.</p>
                <p class="next-date">Next eligible date: <?php echo date('M d, Y', strtotime($nextEligibleDate)); ?></p>
            </div>
        </div>
    <?php else: ?>
        <div class="schedule-steps">
            <div class="step active" id="step1">
                <div class="step-number">1</div>
                <div class="step-label">Select Date</div>
            </div>
            <div class="step" id="step2">
                <div class="step-number">2</div>
                <div class="step-label">Choose Time</div>
            </div>
            <div class="step" id="step3">
                <div class="step-number">3</div>
                <div class="step-label">Pick Location</div>
            </div>
            <div class="step" id="step4">
                <div class="step-number">4</div>
                <div class="step-label">Confirm</div>
            </div>
        </div>

        <?php if (isset($error_message)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" id="scheduleForm">
            <div class="calendar-section">
                <h3><i class="fas fa-calendar-alt"></i> Select Donation Date</h3>
                <div class="form-group">
                    <input type="date" id="scheduled_date" name="scheduled_date" required
                        min="<?php echo date('Y-m-d'); ?>"
                        max="<?php echo date('Y-m-d', strtotime('+30 days')); ?>"
                        onchange="handleDateSelection()">
                    <small><i class="fas fa-info-circle"></i> Available dates: Next 30 days</small>
                </div>
            </div>

            <div class="form-section">
                <h3><i class="fas fa-clock"></i> Choose Time Slot</h3>
                <div class="time-slots">
                    <?php foreach ($timeSlots as $value => $label): ?>
                        <div class="time-slot" onclick="selectTimeSlot(this, '<?php echo $value; ?>')">
                            <i class="far fa-clock"></i>
                            <?php echo $label; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" name="scheduled_time" id="scheduled_time" required>
            </div>

            <div class="form-section">
                <h3><i class="fas fa-hospital"></i> Select Donation Center</h3>
                <div class="location-cards">
                    <?php foreach ($locations as $location): ?>
                        <div class="location-card" onclick="selectLocation(this, '<?php echo htmlspecialchars($location); ?>')">
                            <?php 
                            list($name, $address) = explode(' - ', $location);
                            ?>
                            <h4><i class="fas fa-hospital"></i> <?php echo htmlspecialchars($name); ?></h4>
                            <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($address); ?></p>
                            <p><i class="fas fa-clock"></i> 9:00 AM - 5:00 PM</p>
                            <p><i class="fas fa-phone"></i> Call Center: 1-800-BLOOD</p>
                        </div>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" name="location" id="location" required>
            </div>

            <div class="donor-info">
                <h3><i class="fas fa-user-check"></i> Confirm Your Details</h3>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($donor['full_name']); ?></p>
                <p><strong>Blood Group:</strong> <?php echo htmlspecialchars($donor['blood_group']); ?></p>
                <p><strong>Contact:</strong> <?php echo htmlspecialchars($donor['phone']); ?></p>
                <p><strong>Last Donation:</strong> 
                    <?php echo $donor['last_donation_date'] ? date('M d, Y', strtotime($donor['last_donation_date'])) : 'No previous donations'; ?>
                </p>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-calendar-check"></i> Schedule Donation
            </button>
        </form>

        <script>
            function handleDateSelection() {
                document.getElementById('step1').classList.remove('active');
                document.getElementById('step2').classList.add('active');
            }

            function selectTimeSlot(element, value) {
                document.querySelectorAll('.time-slot').forEach(slot => {
                    slot.classList.remove('selected');
                });
                element.classList.add('selected');
                document.getElementById('scheduled_time').value = value;
                
                document.getElementById('step2').classList.remove('active');
                document.getElementById('step3').classList.add('active');
            }

            function selectLocation(element, value) {
                document.querySelectorAll('.location-card').forEach(card => {
                    card.classList.remove('selected');
                });
                element.classList.add('selected');
                document.getElementById('location').value = value;
                
                document.getElementById('step3').classList.remove('active');
                document.getElementById('step4').classList.add('active');
            }

            // Form validation
            document.getElementById('scheduleForm').addEventListener('submit', function(e) {
                const date = document.getElementById('scheduled_date').value;
                const time = document.getElementById('scheduled_time').value;
                const location = document.getElementById('location').value;
                
                if (!date || !time || !location) {
                    e.preventDefault();
                    alert('Please complete all required fields');
                }
            });
        </script>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>