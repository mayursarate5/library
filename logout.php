<?php
session_start();

// Clear all session variables
$_SESSION = array();

// If there is a session cookie, delete it
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Start a new session just to store the logout message
session_start();
$_SESSION['message'] = "You have been logged out.";
$_SESSION['msg_type'] = "info";

// Redirect to login page
header("Location: login.php");
exit;
?>
