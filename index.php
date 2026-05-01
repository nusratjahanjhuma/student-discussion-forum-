<?php
// index.php
require_once 'includes/header.php';

// Fetch posts with user details, comment count, and total votes
// Using subqueries for accurate counts
$sql = "SELECT 
            p.*, 
            u.username,
            (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) as comment_count,
            (SELECT COALESCE(SUM(vote_type), 0) FROM votes v WHERE v.post_id = p.id) as vote_score
        FROM posts p
        JOIN users u ON p.user_id = u.id
        ORDER BY p.created_at DESC";
$stmt = $pdo->query($sql);
$posts = $stmt->fetchAll();
?>

<div class="hero-section">
    <h1 class="hero-title">Ask, <span class="text-gradient">Learn</span>, Grow Together</h1>
    <p class="hero-subtitle">The premium space for student discussions and knowledge sharing.</p>
    <?php if (!isLoggedIn()): ?>
    <a href="auth/register.php" class="btn btn-primary">Join the Discussion</a>
    <?php endif; ?>
</div>

<div style="max-width: 900px; margin: 0 auto;">
    <h2 style="margin-bottom: 25px;">Recent Discussions</h2>

    <?php if (count($posts) > 0): ?>
        <?php foreach ($posts as $post): ?>
        <a href="post.php?id=<?php echo $post['id']; ?>" class="glass-card post-card">
            <div class="vote-box">
                <span class="vote-count"><?php echo $post['vote_score']; ?></span>
                <span>votes</span>
            </div>
            <div class="post-content">
                <h3 class="post-title"><?php echo sanitize($post['title']); ?></h3>
                <p class="post-excerpt">
                    <?php 
                        $excerpt = substr(sanitize($post['content']), 0, 120);
                        echo strlen($post['content']) > 120 ? $excerpt . '...' : $excerpt; 
                    ?>
                </p>
                <div class="post-meta">
                    <span class="meta-item"><i class="fa-solid fa-user"></i> <?php echo sanitize($post['username']); ?></span>
                    <span class="meta-item"><i class="fa-regular fa-clock"></i> <?php echo time_elapsed_string($post['created_at']); ?></span>
                    <span class="meta-item"><i class="fa-regular fa-comment"></i> <?php echo $post['comment_count']; ?> comments</span>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="glass-card" style="text-align: center; padding: 40px;">
            <h3 style="color: var(--text-secondary);">No posts yet. Be the first!</h3>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>