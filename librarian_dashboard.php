<?php
require_once 'auth.php';

if (!isLibrarian() && !isSuperAdmin()) {
    header("Location: login.php");
    exit;
}


// Fetch summary data
$totalBooks = $conn->query("SELECT COUNT(*) FROM books")->fetch_row()[0];
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$activeLoans = $conn->query("SELECT COUNT(*) FROM loans WHERE return_date IS NULL")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Librarian Dashboard</title>
   <link rel="stylesheet" href="css/style.css?v=1">

   

</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h1 class="page-title">Librarian Dashboard</h1>
        <?php displayMessage(); ?>
        <div class="welcome-message">
            Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!
        </div>

        <!-- Stats -->
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Total Books</h3>
                <p><?php echo $totalBooks; ?></p>
            </div>
            <div class="stat-card">
                <h3>Registered Users</h3>
                <p><?php echo $totalUsers; ?></p>
            </div>
            <div class="stat-card">
                <h3>Active Loans</h3>
                <p><?php echo $activeLoans; ?></p>
            </div>
        </div>

        <!-- Actions -->
        <div class="dashboard-actions">
            <a href="manage_books.php" class="btn btn-primary">Manage Books</a>
            <a href="manage_users.php" class="btn btn-primary">Manage Patrons</a>
            <a href="manage_loans.php" class="btn btn-primary">Manage Loans</a>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
<?php $conn->close(); ?>
