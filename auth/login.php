<?php
// auth/login.php
require_once '../includes/header.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrfToken($_POST['csrf_token'] ?? '');

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            redirect('index.php');
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>

<div class="auth-container">
    <div class="glass-card auth-box">
        <h2 style="text-align: center; margin-bottom: 25px;">Welcome Back!</h2>
        
        <?php if ($error): ?>
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                <p><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <div class="form-group">
                <input type="text" name="username" class="form-input" placeholder="Username" required value="<?php echo isset($_POST['username']) ? sanitize($_POST['username']) : ''; ?>">
            </div>
            <div class="form-group">
                <input type="password" name="password" class="form-input" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Login Now</button>
        </form>
        <p style="text-align: center; margin-top: 20px; color: var(--text-secondary);">
            New here? <a href="register.php" style="color: var(--primary); font-weight: 600;">Create an account</a>
        </p>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>