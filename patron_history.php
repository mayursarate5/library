<?php
require_once 'auth.php';
requireLibrarian(); // Only librarians can access this page

if (!isset($_GET['user_id'])) {
    die("User ID not specified.");
}

$selected_user_id = intval($_GET['user_id']);

// Handle "Mark as Returned" action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['loan_id'])) {
    $loan_id = intval($_POST['loan_id']);

    // Update the return_date to current date if not already returned
    $stmt = $conn->prepare("UPDATE loans SET return_date = NOW() WHERE id = ? AND return_date IS NULL");
    $stmt->bind_param("i", $loan_id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Book marked as returned.";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['message'] = "Failed to mark as returned.";
        $_SESSION['msg_type'] = "error";
    }
    $stmt->close();
    header("Location: patron_history.php?user_id=" . $selected_user_id);
    exit;
}

// Fetch loans for selected user
$stmt = $conn->prepare("SELECT loans.id AS loan_id, books.title AS book_title, loans.issue_date, loans.due_date, loans.return_date
                        FROM loans
                        JOIN books ON loans.book_id = books.id
                        WHERE loans.user_id = ?
                        ORDER BY loans.issue_date DESC");
$stmt->bind_param("i", $selected_user_id);
$stmt->execute();
$result = $stmt->get_result();
$loans = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Fetch username
$stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
$stmt->bind_param("i", $selected_user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Loan History - <?php echo htmlspecialchars($user['username']); ?></title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
    <h1>Loan History for <?php echo htmlspecialchars($user['username']); ?></h1>

    <?php displayMessage(); ?>

    <?php if (count($loans) > 0): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($loans as $loan): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($loan['book_title']); ?></td>
                        <td><?php echo htmlspecialchars($loan['issue_date']); ?></td>
                        <td><?php echo htmlspecialchars($loan['due_date']); ?></td>
                        <td>
                            <?php if ($loan['return_date']): ?>
                                <?php echo htmlspecialchars($loan['return_date']); ?>
                            <?php else: ?>
                                <span style="color:red;">Not returned</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!$loan['return_date']): ?>
                                <form method="post" style="display:inline-block;">
                                    <input type="hidden" name="loan_id" value="<?php echo $loan['loan_id']; ?>">
                                    <button type="submit" class="btn btn-success" onclick="return confirm('Mark this book as returned?');">
                                        Mark as Returned
                                    </button>
                                </form>
                            <?php else: ?>
                                <span style="color:green;">Returned</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No loan history found for this user.</p>
    <?php endif; ?>

    <a href="manage_users.php" class="btn btn-secondary">Back to Patrons</a>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
<?php
$conn->close();
?>
