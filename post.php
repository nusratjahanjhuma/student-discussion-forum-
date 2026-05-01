<?php
// post.php
require_once 'includes/header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('index.php');
}

$post_id = $_GET['id'];

// 1. Fetch Post Details & Vote Score
$stmt = $pdo->prepare("SELECT p.*, u.username, 
                       (SELECT COALESCE(SUM(vote_type), 0) FROM votes v WHERE v.post_id = p.id) as vote_score
                       FROM posts p 
                       JOIN users u ON p.user_id = u.id 
                       WHERE p.id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    echo "<div class='container glass-card' style='margin-top: 50px; text-align:center;'><h2>Post not found.</h2></div>";
    require_once 'includes/footer.php';
    exit;
}

// 2. Fetch Comments
$stmt_comments = $pdo->prepare("SELECT c.*, u.username FROM comments c JOIN users u ON c.user_id = u.id WHERE c.post_id = ? ORDER BY c.created_at ASC");
$stmt_comments->execute([$post_id]);
$comments = $stmt_comments->fetchAll();

// 3. Check user's current vote if logged in
$user_vote = 0;
if (isLoggedIn()) {
    $stmt_vote = $pdo->prepare("SELECT vote_type FROM votes WHERE post_id = ? AND user_id = ?");
    $stmt_vote->execute([$post_id, $_SESSION['user_id']]);
    $vote_result = $stmt_vote->fetch();
    if ($vote_result) {
        $user_vote = $vote_result['vote_type'];
    }
}
?>

<div class="thread-container">
    <!-- Main Post -->
    <div class="glass-card main-post">
        <div style="display: flex; gap: 20px;">
            <div class="vote-box">
                <button class="vote-btn upvote <?php echo ($user_vote == 1) ? 'active' : ''; ?>" data-post-id="<?php echo $post['id']; ?>" data-type="1">
                    <i class="fa-solid fa-caret-up"></i>
                </button>
                <span class="vote-count" id="post-score-<?php echo $post['id']; ?>"><?php echo $post['vote_score']; ?></span>
                <button class="vote-btn downvote <?php echo ($user_vote == -1) ? 'active' : ''; ?>" data-post-id="<?php echo $post['id']; ?>" data-type="-1">
                    <i class="fa-solid fa-caret-down"></i>
                </button>
            </div>
            <div style="flex-grow: 1;">
                <h1 style="font-size: 2rem; margin-bottom: 15px;"><?php echo sanitize($post['title']); ?></h1>
                <div class="post-meta" style="margin-bottom: 20px;">
                    <span class="meta-item author-name"><i class="fa-solid fa-user"></i> <?php echo sanitize($post['username']); ?></span>
                    <span class="meta-item"><i class="fa-regular fa-clock"></i> <?php echo time_elapsed_string($post['created_at'], true); ?></span>
                </div>
                <div style="font-size: 1.1rem; white-space: pre-wrap;"><?php echo sanitize($post['content']); ?></div>
            </div>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="comment-section">
        <h3><i class="fa-regular fa-comments"></i> <?php echo count($comments); ?> Comments</h3>
        <hr style="border: none; border-top: 1px solid rgba(0,0,0,0.1); margin: 20px 0;">

        <?php foreach ($comments as $comment): ?>
        <div class="glass-card comment-card">
            <div class="comment-header">
                <span class="author-name"><?php echo sanitize($comment['username']); ?></span>
                <span><?php echo time_elapsed_string($comment['created_at']); ?></span>
            </div>
            <div style="white-space: pre-wrap;"><?php echo sanitize($comment['content']); ?></div>
        </div>
        <?php endforeach; ?>

        <!-- Add Comment Form -->
        <div class="glass-card" style="margin-top: 30px;">
            <?php if (isLoggedIn()): ?>
                <h4 style="margin-bottom: 15px;">Add your response</h4>
                <form action="actions/add_comment.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                    <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                    <div class="form-group">
                        <textarea name="content" class="form-input" style="min-height: 100px;" placeholder="Write helpful comments here..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Post Comment</button>
                </form>
            <?php else: ?>
                <p style="text-align: center; color: var(--text-secondary);">
                    Please <a href="auth/login.php" style="color: var(--primary); font-weight: 600;">login</a> or <a href="auth/register.php" style="color: var(--primary); font-weight: 600;">register</a> to add a comment.
                </p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- AJAX script for voting -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const voteBtns = document.querySelectorAll('.vote-btn');

    voteBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            <?php if (!isLoggedIn()): ?>
                window.location.href = 'auth/login.php';
                return;
            <?php endif; ?>

            const postId = this.getAttribute('data-post-id');
            const voteType = this.getAttribute('data-type');
            const scoreDisplay = document.getElementById('post-score-' + postId);
            const upvoteBtn = document.querySelector(`.vote-btn.upvote[data-post-id="${postId}"]`);
            const downvoteBtn = document.querySelector(`.vote-btn.downvote[data-post-id="${postId}"]`);

            const formData = new FormData();
            formData.append('post_id', postId);
            formData.append('vote_type', voteType);
            formData.append('csrf_token', '<?php echo $_SESSION['csrf_token'] ?? ''; ?>');

            fetch('actions/like.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    scoreDisplay.textContent = data.new_score;
                    
                    // Reset classes
                    upvoteBtn.classList.remove('active');
                    downvoteBtn.classList.remove('active');

                    // Apply new active status based on server response
                    if (data.user_vote == 1) {
                        upvoteBtn.classList.add('active');
                    } else if (data.user_vote == -1) {
                        downvoteBtn.classList.add('active');
                    }
                } else {
                    alert(data.message || 'Error processing vote.');
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>