<?php
include 'includes/header.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $your_name = trim($_POST['your_name']);
    $relation = $_POST['relation'];
    $blood_group = $_POST['blood_group'];
    $units_needed = (int)$_POST['units_needed'];
    $message = trim($_POST['message']);
    
    $errors = [];
    
    // Validation
    if (strlen($your_name) < 3) {
        $errors[] = "Patient name must be at least 3 characters long";
    }
    if (!in_array($relation, ['father', 'mother', 'brother', 'sister', 'other'])) {
        $errors[] = "Please select a valid relation";
    }
    if (!in_array($blood_group, ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])) {
        $errors[] = "Please select a valid blood group";
    }
    if ($units_needed < 1 || $units_needed > 10) {
        $errors[] = "Units needed must be between 1 and 10";
    }
    
    if (empty($errors)) {
        try {
            $stmt = $dbh->prepare("
                INSERT INTO blood_requests 
                (user_id, your_name, relation, blood_group, units_needed, message, status) 
                VALUES (?, ?, ?, ?, ?, ?, 'pending')
            ");
            
            $stmt->execute([
                $_SESSION['user_id'],
                $your_name,
                $relation,
                $blood_group,
                $units_needed,
                $message
            ]);
            
            $_SESSION['request_success'] = true;
            header('Location: profile.php?section=requests');
            exit();
        } catch (PDOException $e) {
            $error_message = "An error occurred. Please try again.";
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
}
?>

<div class="auth-container">
    <h2><i class="fas fa-hand-holding-medical"></i> Request Blood</h2>
    
    <?php if (isset($error_message)): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" class="request-form">
        <div class="form-group">
            <label for="your_name">Patient Name</label>
            <input type="text" id="your_name" name="your_name" required 
                value="<?php echo isset($_POST['your_name']) ? htmlspecialchars($_POST['your_name']) : ''; ?>"
                placeholder="Enter patient's full name">
        </div>

        <div class="form-group">
            <label for="relation">Relation with Patient</label>
            <select id="relation" name="relation" required>
                <option value="">Select relation</option>
                <option value="father">Father</option>
                <option value="mother">Mother</option>
                <option value="brother">Brother</option>
                <option value="sister">Sister</option>
                <option value="other">Other</option>
            </select>
        </div>

        <div class="form-group">
            <label for="blood_group">Required Blood Group</label>
            <select id="blood_group" name="blood_group" required>
                <option value="">Select blood group</option>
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
            <label for="units_needed">Units Required</label>
            <input type="number" id="units_needed" name="units_needed" required 
                min="1" max="10" step="1"
                value="<?php echo isset($_POST['units_needed']) ? htmlspecialchars($_POST['units_needed']) : '1'; ?>"
                placeholder="Enter number of units needed">
            <small>Maximum 10 units per request</small>
        </div>

        <div class="form-group">
            <label for="message">Additional Message</label>
            <textarea id="message" name="message" rows="4" 
                placeholder="Enter any additional details or requirements"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-paper-plane"></i> Submit Request
        </button>
    </form>
</div>

<style>
.auth-container {
    max-width: 600px;
    margin: 2rem auto;
    padding: 2rem;
    background: var(--white);
    border-radius: 0.75rem;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
}

.auth-container h2 {
    color: var(--text-color);
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.auth-container h2 i {
    color: var(--primary-color);
}

.request-form .form-group {
    margin-bottom: 1.5rem;
}

.request-form label {
    display: block;
    margin-bottom: 0.5rem;
    color: var(--gray-700);
    font-weight: 500;
}

.request-form input,
.request-form select,
.request-form textarea {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid var(--gray-300);
    border-radius: 0.375rem;
    font-size: 1rem;
    transition: all 0.2s;
}

.request-form textarea {
    resize: vertical;
    min-height: 100px;
}

.request-form input:focus,
.request-form select:focus,
.request-form textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.request-form small {
    display: block;
    margin-top: 0.5rem;
    color: var(--gray-700);
    font-size: 0.75rem;
}

.btn-primary {
    width: 100%;
    margin-top: 1rem;
}

@media (max-width: 640px) {
    .auth-container {
        margin: 1rem;
        padding: 1.5rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?>