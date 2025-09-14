<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>College Portal</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Base Styles */
body, html {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f8f9fa;
}

/* Header */
.header {
    background-color: #ffffff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    padding: 10px 20px;
    position: sticky;
    top: 0;
    z-index: 1000;
}

.header-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    max-width: 1200px;
    margin: auto;
}

/* Logo Section */
.logo-section {
    display: flex;
    align-items: center;
    gap: 10px; /* Reduced from a larger gap to 10px */
}

.logo {
    width: 60px;
    height: 60px;
}

.college-text h1 {
    margin: 0;
    font-size: 20px;
    color: #004080;
}

.college-text p {
    margin: 2px 0 0;
    font-size: 14px;
    color: #666;
}


/* Navigation */
.nav-section ul {
    list-style: none;
    display: flex;
    gap: 20px;
    margin: 0;
    padding: 0;
}

.nav-section ul li a {
    text-decoration: none;
    color: #004080;
    font-weight: 500;
    transition: color 0.3s;
}

.nav-section ul li a:hover {
    color: #007bff;
}

/* User Section */
.user-section {
    display: flex;
    align-items: center;
    gap: 15px;
}

.user-section span {
    font-size: 14px;
    color: #333;
}

.btn-logout, .btn-login {
    text-decoration: none;
    padding: 8px 14px;
    border-radius: 4px;
    font-size: 14px;
    transition: background-color 0.3s;
}

.btn-logout {
    background-color: #dc3545;
    color: white;
}

.btn-logout:hover {
    background-color: #c82333;
}

.btn-login {
    background-color: #007bff;
    color: white;
}

.btn-login:hover {
    background-color: #0056b3;
}

/* Responsive Design */
@media (max-width: 768px) {
    .header-container {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    .nav-section ul {
        flex-direction: column;
        width: 100%;
    }
    .nav-section ul li {
        width: 100%;
    }
    .nav-section ul li a {
        width: 100%;
        padding: 10px;
    }
    .user-section {
        width: 100%;
        justify-content: flex-end;
    }
}

    </style>
</head>
<body>
<header class="header">
    <div class="header-container">
        <div class="logo-section">
            <img src="images/logo.png" alt="College Logo" class="logo">
            <div class="college-text">
                <h1>Government Polytechnic</h1>
                <p>Chhatrapati Sambhaji Nagar</p>
            </div>
        </div>
        <nav class="nav-section">
            <ul>
                <li><a href="librarian_dashboard.php">Home</a></li>   
                <?php if (isLoggedIn()): ?>
                <?php if ($_SESSION['role'] === 'librarian'): ?>
                    <li><a href="librarian_dashboard.php">Dashboard</a></li>
                    <li><a href="manage_books.php">Books</a></li>
                    <li><a href="manage_users.php">Patrons</a></li>
                    <li><a href="manage_loans.php">Loans</a></li>
                <?php elseif ($_SESSION['role'] === 'superadmin'): ?>
                    <li><a href="librarian_dashboard.php">Dashboard</a></li>
                    <li><a href="manage_books.php">Books</a></li>
                    <li><a href="manage_users.php">Patrons</a></li>
                    <li><a href="manage_librarians.php">Librarians</a></li>
                    <li><a href="manage_loans.php">Loans</a></li>
                <?php else: ?>
                    <li><a href="patron_dashboard.php">My Dashboard</a></li>
                    <li><a href="browse_books.php">Browse Books</a></li>
                <?php endif; ?>
            <?php endif; ?>

            </ul>
        </nav>
        <div class="user-section">
            <?php if (isLoggedIn()): ?>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Login</a>
                <a href="register.php" class="btn-login">Register</a>
            <?php endif; ?>
        </div>
    </div>
</header>
