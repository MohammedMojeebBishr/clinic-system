<?php
// Flash Messages
function setFlash($name, $message, $class = 'alert alert-success') {
    $_SESSION[$name] = $message;
    $_SESSION[$name . '_class'] = $class;
}

function displayFlash($name) {
    if (isset($_SESSION[$name])) {
        $class = isset($_SESSION[$name . '_class']) ? $_SESSION[$name . '_class'] : 'alert alert-success';
        echo '<div class="' . $class . ' alert-dismissible fade show" role="alert">' 
             . $_SESSION[$name] . 
             '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        unset($_SESSION[$name]);
        unset($_SESSION[$name . '_class']);
    }
}

// Redirect
function redirect($page) {
    header('location: ' . BASE_URL . $page);
    exit();
}

// Check if logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// CSRF Protection
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
