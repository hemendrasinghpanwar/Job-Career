<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Determine redirect target
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index';
$role = isset($_GET['role']) ? $_GET['role'] : '';

// Clear all session variables
$_SESSION = array();

// Destroy session cookie if any
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Redirect based on parameter
if ($redirect == 'register' && $role) {
    header("Location: register.php?role=" . urlencode($role));
} elseif ($redirect == 'admin') {
    header("Location: admin_login.php");
} elseif ($redirect == 'admin_phone') {
    header("Location: setup_admin_phone.php");
} else {
    header("Location: index.php");
}
exit;
?>