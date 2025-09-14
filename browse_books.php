<?php
require_once 'auth.php';

if (!isLoggedIn()) {
    header("location: login.php");
    exit;
}

if ($_SESSION['role'] !== 'patron' && $_SESSION['role'] !== 'librarian') {
    header("location: index.php");
    exit;
}

// Handle search query
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Prepare SQL with search
if (!empty($search)) {
    $search_param = "%{$search}%";
    $stmt = $conn->prepare("SELECT id, title, author, isbn, publisher, publication_year, genre, total_copies, available_copies FROM books WHERE title LIKE ? OR author LIKE ? OR genre LIKE ? ORDER BY added_at DESC");
    $stmt->bind_param("sss", $search_param, $search_param, $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT id, title, author, isbn, publisher, publication_year, genre, total_copies, available_copies FROM books ORDER BY added_at DESC";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Browse Books - Library System</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <?php
        $dashboard_page = ($_SESSION['role'] === 'librarian') ? 'librarian_dashboard.php' : 'patron_dashboard.php';
        ?>
        <a href="<?php echo $dashboard_page; ?>" class="btn btn-secondary" style="margin-bottom:15px;">
            &larr; Back
        </a>


        <h1>Browse Books</h1>

        <?php displayMessage(); ?>

        <!-- Search Form -->
        <form method="get" style="margin-bottom: 20px;">
            <input type="text" name="search" placeholder="Search by title, author, or genre" value="<?php echo htmlspecialchars($search); ?>" style="padding: 8px; width: 250px;">
            <input type="submit" value="Search" class="btn btn-primary" style="padding: 8px 12px;">
            <?php if (!empty($search)): ?>
                <a href="browse_books.php" class="btn btn-secondary" style="padding: 8px 12px;">Reset</a>
            <?php endif; ?>
        </form>

        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Publisher</th>
                    <th>Year</th>
                    <th>Genre</th>
                    <th>Total Copies</th>
                    <th>Available Copies</th>
                    <?php if ($_SESSION['role'] === 'patron') { ?>
                        <th>Action</th>
                    <?php } ?>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['author']); ?></td>
                            <td><?php echo htmlspecialchars($row['isbn']); ?></td>
                            <td><?php echo htmlspecialchars($row['publisher']); ?></td>
                            <td><?php echo htmlspecialchars($row['publication_year']); ?></td>
                            <td><?php echo htmlspecialchars($row['genre']); ?></td>
                            <td><?php echo $row['total_copies']; ?></td>
                            <td><?php echo $row['available_copies']; ?></td>
                            <?php if ($_SESSION['role'] === 'patron') { ?>
                                <td>
                                    <?php if ($row['available_copies'] > 0): ?>
                                        <form action="borrow_book.php" method="post" style="display:inline;">
                                            <input type="hidden" name="book_id" value="<?php echo $row['id']; ?>">
                                            <input type="submit" value="Borrow" class="btn btn-primary">
                                        </form>
                                    <?php else: ?>
                                        Out of stock
                                    <?php endif; ?>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="9">No books found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if ($_SESSION['role'] === 'librarian') { ?>
            <p><a href="add_book.php" class="btn btn-primary">Add New Book</a></p>
        <?php } ?>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>

<?php
if (isset($stmt)) {
    $stmt->close();
}
$conn->close();
?>
