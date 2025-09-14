<?php
require_once 'auth.php';
requireLibrarian(); // Only librarians can access this page

// Handle return action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['return_id'])) {
    $return_id = intval($_POST['return_id']);

    // Begin transaction
    $conn->begin_transaction();

    try {
        // 1. Update the loan's return_date
        $stmt = $conn->prepare("UPDATE loans SET return_date = CURDATE() WHERE id = ? AND return_date IS NULL");
        $stmt->bind_param("i", $return_id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            // 2. Get the book_id for this loan
            $stmt->close();
            $stmt = $conn->prepare("SELECT book_id FROM loans WHERE id = ?");
            $stmt->bind_param("i", $return_id);
            $stmt->execute();
            $stmt->bind_result($book_id);
            $stmt->fetch();
            $stmt->close();

            // 3. Increase the available_copies in books table
            $stmt = $conn->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id = ?");
            $stmt->bind_param("i", $book_id);
            $stmt->execute();
            $stmt->close();

            // Commit transaction
            $conn->commit();

            $_SESSION['message'] = "Loan marked as returned and available copies updated.";
            $_SESSION['msg_type'] = "success";
        } else {
            $conn->rollback();
            $_SESSION['message'] = "Loan already returned or invalid.";
            $_SESSION['msg_type'] = "error";
        }
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['message'] = "Error updating loan: " . $e->getMessage();
        $_SESSION['msg_type'] = "error";
    }

    header("location: manage_loans.php");
    exit;
}

// Search functionality
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Fetch loans with optional search
if (!empty($search)) {
    $stmt = $conn->prepare("
        SELECT loans.id AS loan_id, books.title AS book_title, users.username AS user_name, loans.issue_date, loans.due_date, loans.return_date
        FROM loans
        JOIN books ON loans.book_id = books.id
        JOIN users ON loans.user_id = users.id
        WHERE books.title LIKE ? OR users.username LIKE ?
        ORDER BY loans.issue_date DESC
    ");
    $like_search = "%$search%";
    $stmt->bind_param("ss", $like_search, $like_search);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    $sql = "SELECT loans.id AS loan_id, books.title AS book_title, users.username AS user_name, loans.issue_date, loans.due_date, loans.return_date
            FROM loans
            JOIN books ON loans.book_id = books.id
            JOIN users ON loans.user_id = users.id
            ORDER BY loans.issue_date DESC";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Manage Loans</title>
    <link rel="stylesheet" href="css/style.css" />
    <style>
        .search-form input.form-control {
            padding: 8px 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .search-form button {
            padding: 8px 15px;
            border-radius: 5px;
            border: none;
            margin-left: 5px;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <button onclick="window.history.back();" class="btn btn-secondary" style="margin-bottom:15px;">
            &larr; Back
        </button>
        
        <h1>Manage Loans</h1>
        <?php displayMessage(); ?>

        <!-- Search Form -->
        <form method="get" class="search-form" style="margin-bottom: 20px;">
            <input type="text" name="search" placeholder="Search by book title or patron username" value="<?php echo htmlspecialchars($search); ?>" class="form-control" style="width:300px; display:inline-block;">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="manage_loans.php" class="btn btn-secondary">Reset</a>
        </form>

        <table class="table">
            <thead>
                <tr>
                    <th>Loan ID</th>
                    <th>Book Title</th>
                    <th>Patron</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($loan = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $loan['loan_id']; ?></td>
                            <td><?php echo htmlspecialchars($loan['book_title']); ?></td>
                            <td><?php echo htmlspecialchars($loan['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($loan['issue_date']); ?></td>
                            <td><?php echo htmlspecialchars($loan['due_date']); ?></td>
                            <td><?php echo htmlspecialchars($loan['return_date'] ?? 'Not returned'); ?></td>
                            <td>
                                <?php if (empty($loan['return_date'])): ?>
                                    <form method="post" style="display:inline-block;" onsubmit="return confirm('Mark this book as returned?');">
                                        <input type="hidden" name="return_id" value="<?php echo $loan['loan_id']; ?>">
                                        <button type="submit" class="btn btn-primary">Mark Returned</button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-secondary" disabled>Returned</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7">No loan records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>

<?php
$conn->close();
?>
