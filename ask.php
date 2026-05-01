
<?php
// ask.php
require_once 'includes/header.php';
requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrfToken($_POST['csrf_token'] ?? '');

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {
        $error = "Please provide both a title and content.";
    } elseif (strlen($title) < 5) {
        $error = "Title should be at least 5 characters long.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
        if ($stmt->execute([$_SESSION['user_id'], $title, $content])) {
            redirect('index.php');
        } else {
            $error = "Failed to publish post. Please try again.";
        }
    }
}
?>

<div class="ask-container">
    <div class="glass-card">
        <h2 style="margin-bottom: 25px;"><i class="fa-solid fa-pen-to-square"></i> Ask a Public Question</h2>
        
        <?php if ($error): ?>
            <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 12px; margin-bottom: 25px;">
                <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <div class="form-group">
                <label style="font-weight: 600; margin-bottom: 8px; display: block;">Title</label>
                <input type="text" name="title" class="form-input" placeholder="e.g., How do I use Prepared Statements in PHP?" required value="<?php echo isset($_POST['title']) ? sanitize($_POST['title']) : ''; ?>">
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 5px;">Be specific and imagine you're asking a question to another person.</p>
            </div>
            <div class="form-group">
                 <label style="font-weight: 600; margin-bottom: 8px; display: block;">More Details</label>
                <textarea name="content" class="form-input" placeholder="Include all the information someone would need to answer your question..." required><?php echo isset($_POST['content']) ? sanitize($_POST['content']) : ''; ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 1.1rem;">Publish Question</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>