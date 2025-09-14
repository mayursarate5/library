<?php
require_once 'auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Fetch borrowing history
$sql_history = "SELECT b.title, b.author, l.issue_date, l.due_date, l.return_date
                FROM loans l JOIN books b ON l.book_id = b.id
                WHERE l.user_id = ? ORDER BY l.issue_date DESC";
$stmt_history = $conn->prepare($sql_history);
$stmt_history->bind_param("i", $user_id);
$stmt_history->execute();
$result_history = $stmt_history->get_result();
$borrowing_history = $result_history->fetch_all(MYSQLI_ASSOC);
$stmt_history->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Borrowing History</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h1>Your Borrowing History</h1>
        <?php displayMessage(); ?>

        <?php if (empty($borrowing_history)): ?>
            <p>You have no borrowing history.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($borrowing_history as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['title']); ?></td>
                            <td><?php echo htmlspecialchars($item['author']); ?></td>
                            <td><?php echo htmlspecialchars($item['issue_date']); ?></td>
                            <td><?php echo htmlspecialchars($item['due_date']); ?></td>
                            <td><?php echo $item['return_date'] ? htmlspecialchars($item['return_date']) : 'Not returned'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <p><a href="patron_dashboard.php" class="btn btn-secondary">Back to Dashboard</a></p>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
<?php $conn->close(); ?>
