<?php
require_once 'auth.php';
requireLogin(); // Ensures only logged-in users can access

// Fetch patron-specific data
$user_id = $_SESSION['user_id'];

// Currently borrowed books
$sql_borrowed = "SELECT b.title, b.author, l.issue_date, l.due_date
                 FROM loans l JOIN books b ON l.book_id = b.id
                 WHERE l.user_id = ? AND l.return_date IS NULL ORDER BY l.due_date ASC";
$stmt_borrowed = $conn->prepare($sql_borrowed);
$stmt_borrowed->bind_param("i", $user_id);
$stmt_borrowed->execute();
$result_borrowed = $stmt_borrowed->get_result();
$borrowed_books = $result_borrowed->fetch_all(MYSQLI_ASSOC);
$stmt_borrowed->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Patron Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h1>Patron Dashboard</h1>
        <?php displayMessage(); ?>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

        <h2>Your Current Loans</h2>
        <?php if (empty($borrowed_books)): ?>
            <p>You currently have no books borrowed.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($borrowed_books as $book): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($book['title']); ?></td>
                            <td><?php echo htmlspecialchars($book['author']); ?></td>
                            <td><?php echo htmlspecialchars($book['issue_date']); ?></td>
                            <td><?php echo htmlspecialchars($book['due_date']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div style="margin-top:20px;">
            <a href="browse_books.php" class="btn btn-primary">Browse Available Books</a>
            <a href="my_history.php" class="btn btn-secondary">View Borrowing History</a>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
<?php $conn->close(); ?>
