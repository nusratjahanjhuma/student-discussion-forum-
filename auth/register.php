<?php
// auth/register.php
require_once '../includes/header.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrfToken($_POST['csrf_token'] ?? '');

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Basic validation
    if (empty($username) || empty($password)) {
        $errors[] = "Username and password are required.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // Check if username exists
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $errors[] = "Username already taken.";
        }
    }

    // Create user
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        if ($stmt->execute([$username, $hashed_password])) {
            // Auto login after registration
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['username'] = $username;
            redirect('index.php');
        } else {
            $errors[] = "Registration failed. Please try again.";
        }
    }
}
?>

<div class="auth-container">
    <div class="glass-card auth-box">
        <h2 style="text-align: center; margin-bottom: 25px;">Join the Community</h2>
        
        <?php if (!empty($errors)): ?>
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                <?php foreach ($errors as $error) echo "<p class='fa-solid fa-circle-exclamation'> " . $error . "</p><br>"; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <div class="form-group">
                <input type="text" name="username" class="form-input" placeholder="Choose a username" required value="<?php echo isset($_POST['username']) ? sanitize($_POST['username']) : ''; ?>">
            </div>
            <div class="form-group">
                <input type="password" name="password" class="form-input" placeholder="Password (6+ chars)" required>
            </div>
            <div class="form-group">
                <input type="password" name="confirm_password" class="form-input" placeholder="Confirm password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Create Account</button>
        </form>
        <p style="text-align: center; margin-top: 20px; color: var(--text-secondary);">
            Already have an account? <a href="login.php" style="color: var(--primary); font-weight: 600;">Login here</a>
        </p>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>