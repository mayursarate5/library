<?php
require_once 'auth.php'; // Includes session_start() and config.php

if (isLoggedIn()) {
    if ($_SESSION['role'] === 'librarian') {
        header("location: librarian_dashboard.php");
    } else {
        header("location: patron_dashboard.php");
    }
    exit;
} else {
    header("location: login.php");
    exit;
}
?>