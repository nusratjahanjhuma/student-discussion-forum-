<?php
// actions/add_comment.php
session_start();
require_once '../config/db.php';
require_once '../functions/helpers.php';

// Ensure request is POST and user is logged in
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isLoggedIn()) {
    redirect('index.php');
}

// Validate CSRF Token
validateCsrfToken($_POST['csrf_token'] ?? '');

// Get and sanitize inputs
$post_id = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);
$content = trim($_POST['content']);
$user_id = $_SESSION['user_id'];

// Basic Validation
if (!$post_id || empty($content)) {
    // If post_id exists, redirect back to post
    if($post_id) {
         // UPDATED to post.php
         redirect("post.php?id=$post_id");
    } else {
         redirect("index.php");
    }
} else {
    // Insert Comment
    $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)");
    if ($stmt->execute([$post_id, $user_id, $content])) {
        // Success: redirect back to the post and anchor to the comment section
        // UPDATED to post.php
        redirect("post.php?id=$post_id#comment-section");
    } else {
        // Database error: redirect back to post
        // UPDATED to post.php
        redirect("post.php?id=$post_id");
    }
}
?>