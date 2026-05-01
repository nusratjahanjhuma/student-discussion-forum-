<?php
// actions/like.php
// This file handles AJAX requests, so it returns JSON.
header('Content-Type: application/json');
session_start();
require_once '../config/db.php';
require_once '../functions/helpers.php';

$response = ['success' => false, 'message' => 'An error occurred'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Invalid request method.';
    echo json_encode($response); exit;
}

if (!isLoggedIn()) {
    $response['message'] = 'You must be logged in to vote.';
    echo json_encode($response); exit;
}

try {
    validateCsrfToken($_POST['csrf_token'] ?? '');
} catch (Exception $e) {
    $response['message'] = 'Security token invalid. Please refresh.';
    echo json_encode($response); exit;
}

$post_id = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);
// vote_type must be 1 (like) or -1 (dislike)
$vote_type = filter_input(INPUT_POST, 'vote_type', FILTER_VALIDATE_INT);

if (!$post_id || ($vote_type !== 1 && $vote_type !== -1)) {
    $response['message'] = 'Invalid input data.';
    echo json_encode($response); exit;
}

$user_id = $_SESSION['user_id'];

// 1. Check if vote exists
$stmt = $pdo->prepare("SELECT vote_type FROM votes WHERE post_id = ? AND user_id = ?");
$stmt->execute([$post_id, $user_id]);
$existing_vote = $stmt->fetch();

$final_user_vote = 0;

if ($existing_vote) {
    if ($existing_vote['vote_type'] == $vote_type) {
        // User clicked the same vote button again -> remove vote (toggle off)
        $pdo->prepare("DELETE FROM votes WHERE post_id = ? AND user_id = ?")->execute([$post_id, $user_id]);
        $final_user_vote = 0;
    } else {
        // User changed vote (e.g., from like to dislike) -> update
        $pdo->prepare("UPDATE votes SET vote_type = ? WHERE post_id = ? AND user_id = ?")->execute([$vote_type, $post_id, $user_id]);
        $final_user_vote = $vote_type;
    }
} else {
    // New vote -> insert
    $pdo->prepare("INSERT INTO votes (post_id, user_id, vote_type) VALUES (?, ?, ?)")->execute([$post_id, $user_id, $vote_type]);
    $final_user_vote = $vote_type;
}

// 2. Calculate new total score
$stmt_score = $pdo->prepare("SELECT COALESCE(SUM(vote_type), 0) as new_score FROM votes WHERE post_id = ?");
$stmt_score->execute([$post_id]);
$new_score = $stmt_score->fetch()['new_score'];

$response['success'] = true;
$response['new_score'] = $new_score;
$response['user_vote'] = $final_user_vote; // Send back current state so JS can update UI classes
$response['message'] = 'Vote updated.';

echo json_encode($response);
?>