<?php
include 'includes/header.php';
require 'config/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if user is already a donor
$stmt = $dbh->prepare("SELECT donor_id FROM donors WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
if ($stmt->rowCount() > 0) {
    header('Location: profile.php');
    exit();
}

// Common health conditions that may affect donation eligibility
$commonHealthConditions = [
    'No Health Issues',
    'Diabetes',
    'High Blood Pressure',
    'Heart Disease',
    'HIV/AIDS',
    'Hepatitis',
    'Cancer',
    'Anemia',
    'Thyroid Problems',
    'Respiratory Conditions',
    'Blood Disorders'
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $blood_group = $_POST['blood_group'];
    $age = (int)$_POST['age'];
    $weight = (float)$_POST['weight'];
    $health_issues = [];
    if (!empty($_POST['health_conditions'])) {
        $health_issues = $_POST['health_conditions'];
    }
    if (!empty($_POST['other_health_issues'])) {
        $health_issues[] = $_POST['other_health_issues'];
    }
    $health_issues_text = !empty($health_issues) ? implode(", ", $health_issues) : "None";
    $last_donation_date = !empty($_POST['last_donation_date']) ? $_POST['last_donation_date'] : null;
    
    $errors = [];

    // Validate input
    if (!in_array($blood_group, ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])) {
        $errors[] = "Invalid blood group";
    }
    if ($age < 18 || $age > 65) {
        $errors[] = "Age must be between 18 and 65";
    }
    if ($weight < 45) {
        $errors[] = "Weight must be at least 45 kg";
    }
    if ($last_donation_date && strtotime($last_donation_date) > time()) {
        $errors[] = "Last donation date cannot be in the future";
    }
    
    if (empty($errors)) {
        try {
            // Start transaction
            $dbh->beginTransaction();
            
            // Check if donor is eligible based on last donation date
            $status = 'active';
            if ($last_donation_date) {
                $last_donation_timestamp = strtotime($last_donation_date);
                $three_months_ago = strtotime('-3 months');
                if ($last_donation_timestamp > $three_months_ago) {
                    $status = 'inactive';
                }
            }
            
            // Insert donor record
            $stmt = $dbh->prepare("INSERT INTO donors (user_id, blood_group, age, weight, health_issues, last_donation_date, donation_status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $blood_group, $age, $weight, $health_issues_text, $last_donation_date, $status]);
            
            // Update user as donor
            $stmt = $dbh->prepare("UPDATE users SET is_donor = 1 WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            
            $dbh->commit();
            
            // Redirect to profile page with success message
            $status_message = ($status === 'inactive') ? 'inactive' : 'success';
            header("Location: profile.php?donor={$status_message}");
            exit();
        } catch (PDOException $e) {
            $dbh->rollBack();
            $error_message = "An error occurred. Please try again.";
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
}
?>

<div class="auth-container" style="max-width: 800px;">
    <h2><i class="fas fa-hand-holding-medical"></i> Become a Blood Donor</h2>
    
    <div class="donor-info-banner">
        <div class="icon-box">
            <i class="fas fa-info-circle"></i>
        </div>
        <div class="info-content">
            <h3>Important Information</h3>
            <ul>
                <li>You must be between 18 and 65 years old</li>
                <li>You must weigh at least 45 kg</li>
                <li>You must be in good health</li>
                <li>You must not have donated blood in the last 3 months</li>
            </ul>
        </div>
    </div>
    
    <?php if (isset($error_message)): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" class="donor-form">
        <div class="form-grid">
            <div class="form-group">
                <label for="blood_group">
                    <i class="fas fa-tint"></i> Blood Group
                </label>
                <select id="blood_group" name="blood_group" required>
                    <option value="">Select Blood Group</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                </select>
            </div>

            <div class="form-group">
                <label for="age">
                    <i class="fas fa-user"></i> Age
                </label>
                <input type="number" id="age" name="age" required min="18" max="65" 
                    placeholder="Enter your age">
                <small>Must be between 18 and 65 years old</small>
            </div>

            <div class="form-group">
                <label for="weight">
                    <i class="fas fa-weight"></i> Weight (kg)
                </label>
                <input type="number" id="weight" name="weight" required min="45" step="0.1"
                    placeholder="Enter your weight in kilograms">
                <small>Must be at least 45 kg</small>
            </div>

            <div class="form-group">
                <label for="last_donation_date">
                    <i class="fas fa-calendar-alt"></i> Last Blood Donation Date (if any)
                </label>
                <input type="date" id="last_donation_date" name="last_donation_date" 
                    max="<?php echo date('Y-m-d'); ?>">
                <small>Leave empty if you have never donated before</small>
            </div>
        </div>

        <div class="form-group health-section">
            <label>
                <i class="fas fa-heartbeat"></i> Health Conditions
                <small>(Select all that apply)</small>
            </label>
            <div class="health-conditions-grid">
                <?php foreach ($commonHealthConditions as $condition): ?>
                    <div class="checkbox-item">
                        <input type="checkbox" name="health_conditions[]" 
                            id="condition_<?php echo str_replace(' ', '_', strtolower($condition)); ?>"
                            value="<?php echo htmlspecialchars($condition); ?>"
                            <?php echo $condition === 'No Health Issues' ? 'onclick="toggleOtherConditions(this)"' : ''; ?>>
                        <label for="condition_<?php echo str_replace(' ', '_', strtolower($condition)); ?>">
                            <?php echo htmlspecialchars($condition); ?>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-heart"></i> Register as Donor
        </button>
    </form>
</div>

<style>
.donor-info-banner {
    background: var(--light-green);
    border-radius: 0.75rem;
    padding: 1.5rem;
    margin-bottom: 2rem;
    display: flex;
    gap: 1.5rem;
    align-items: flex-start;
}

.icon-box {
    width: 50px;
    height: 50px;
    background: var(--white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: var(--primary-red);
    flex-shrink: 0;
}

.info-content h3 {
    color: var(--gray-800);
    margin-bottom: 1rem;
    font-size: 1.1rem;
}

.info-content ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.info-content ul li {
    margin-bottom: 0.5rem;
    color: var(--gray-700);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.info-content ul li::before {
    content: '\f058';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    color: var(--success);
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.health-section {
    margin-top: 1rem;
    padding-top: 1.5rem;
    border-top: 2px solid var(--gray-100);
}

.form-group label i {
    color: var(--primary-red);
    margin-right: 0.5rem;
}

@media (max-width: 640px) {
    .donor-info-banner {
        flex-direction: column;
        text-align: center;
        align-items: center;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
function toggleOtherConditions(checkbox) {
    const checkboxes = document.querySelectorAll('input[name="health_conditions[]"]');
    checkboxes.forEach(cb => {
        if (cb !== checkbox) {
            cb.disabled = checkbox.checked;
            if (checkbox.checked) {
                cb.checked = false;
            }
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>