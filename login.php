
<?php include 'includes/header.php'; ?>

<?php
require 'config/db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $dbh->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        header("Location: index.php");
        exit();
    } else {
        $error_message = "Invalid email or password.";
    }
}
?>
<div class="auth-container">
    <h2>Welcome Back</h2>
    
    <?php if (isset($error_message)): ?>
        <div class="error-message">
            <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required 
                placeholder="Enter your email">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required 
                placeholder="Enter your password">
        </div>

        <button type="submit" class="btn">Log In</button>

        <div class="auth-links">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
            <p>Are you an administrator? <a href="admin/login.php">Admin Login</a></p>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
