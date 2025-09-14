<?php
session_start(); // Start session for all pages using sessions
require_once 'config.php';

// Function to check if a user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to check if the logged-in user is a librarian
function isLibrarian() {
    return isLoggedIn() && ($_SESSION['role'] === 'librarian' || $_SESSION['role'] === 'superadmin');
}

// Function to check if the logged-in user is a superadmin
function isSuperAdmin() {
    return isLoggedIn() && $_SESSION['role'] === 'superadmin';
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['message'] = "Please log in to access this page.";
        $_SESSION['msg_type'] = "danger";
        header("location: login.php");
        exit;
    }
}

// Redirect if not a librarian or superadmin
function requireLibrarian() {
    if (!isLibrarian()) {
        $_SESSION['message'] = "You do not have permission to access this page.";
        $_SESSION['msg_type'] = "danger";
        header("location: index.php"); // Or login.php if not logged in at all
        exit;
    }
}

// Redirect if not superadmin (only for superadmin-specific pages)
function requireSuperAdmin() {
    if (!isSuperAdmin()) {
        $_SESSION['message'] = "You do not have permission to access this page.";
        $_SESSION['msg_type'] = "danger";
        header("location: index.php");
        exit;
    }
}

// Display messages (can be improved with JavaScript for dynamic dismissal)
function displayMessage() {
    if (isset($_SESSION['message']) && $_SESSION['message'] != '') {
        $type = isset($_SESSION['msg_type']) ? $_SESSION['msg_type'] : 'success';
        echo '<div class="message ' . htmlspecialchars($type) . '">'
             . htmlspecialchars($_SESSION['message']) .
             '</div>';
        unset($_SESSION['message']);
        unset($_SESSION['msg_type']);
    }
}
?>
