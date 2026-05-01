
<?php
// functions/helpers.php

// Prevent XSS attacks
function sanitize($text) {
    return htmlspecialchars(trim($text), ENT_QUOTES, 'UTF-8');
}

// Check if user is logged in
function isLoggedIn() {
    // The error occurs because PHP hasn't read this part yet!
    return isset($_SESSION['user_id']);
}

// Require login to access a page
function requireLogin() {
    if (!isLoggedIn()) {
        // If not logged in, redirect to login page
        redirect('auth/login.php');
    }
}

// Redirect helper
function redirect($path) {
    // Check if we are in a subfolder to adjust path
    // NOTE: If your project folder is NOT named 'student_forum', change it here.
    $rootFolderName = 'student_forum'; 
    $currentDepth = substr_count($_SERVER['PHP_SELF'], '/');
    $rootDepth = substr_count('/' . $rootFolderName . '/index.php', '/');
    
    $prefix = '';
    if($currentDepth > $rootDepth) {
         $prefix = '../';
    }

    header("Location: " . $prefix . $path);
    exit;
}

// Generate CSRF token
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        // Generate a random token if one doesn't exist
        try {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } catch (Exception $e) {
            // Fallback for older PHP versions if random_bytes fails
            $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(32));
        }
    }
    return $_SESSION['csrf_token'];
}

// Validate CSRF token
function validateCsrfToken($token) {
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        die("CSRF Security Validation Failed. Please go back and refresh the page.");
    }
}

// Format date nicely (e.g., "2 hours ago")
function time_elapsed_string($datetime, $full = false) {
    // Set timezone to avoid warnings if your XAMPP isn't configured
    date_default_timezone_set('UTC'); 
    
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}
?>