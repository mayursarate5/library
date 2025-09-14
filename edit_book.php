<?php
require_once 'auth.php';
requireLibrarian(); // Only librarians can access this page

// Check if book ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['message'] = "Invalid book ID.";
    $_SESSION['msg_type'] = "error";
    header("location: manage_books.php");
    exit;
}

$book_id = intval($_GET['id']);

// Fetch book details
$stmt = $conn->prepare("SELECT title, author, isbn, publisher, publication_year, genre, total_copies, available_copies FROM books WHERE id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$stmt->bind_result($title, $author, $isbn, $publisher, $publication_year, $genre, $total_copies, $available_copies);
if (!$stmt->fetch()) {
    $stmt->close();
    $_SESSION['message'] = "Book not found.";
    $_SESSION['msg_type'] = "error";
    header("location: manage_books.php");
    exit;
}
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $isbn = trim($_POST['isbn']);
    $publisher = trim($_POST['publisher']);
    $publication_year = intval($_POST['publication_year']);
    $genre = trim($_POST['genre']);
    $new_total = intval($_POST['total_copies']);

    // Calculate difference for automatic available copies adjustment
    $diff = $new_total - $total_copies;

    if ($diff >= 0) {
        // Increase available copies automatically
        $new_available = $available_copies + $diff;
    } else {
        // Decrease only if not below borrowed copies
        if ($new_total >= ($total_copies - $available_copies)) {
            $new_available = $available_copies + $diff;
        } else {
            $_SESSION['message'] = "Cannot reduce total copies below borrowed copies!";
            $_SESSION['msg_type'] = "error";
            header("location: edit_book.php?id=$book_id");
            exit;
        }
    }

    // Update the book in database
    $stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, isbn = ?, publisher = ?, publication_year = ?, genre = ?, total_copies = ?, available_copies = ? WHERE id = ?");
    $stmt->bind_param("sssisiiii", $title, $author, $isbn, $publisher, $publication_year, $genre, $new_total, $new_available, $book_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Book updated successfully.";
        $_SESSION['msg_type'] = "success";
        header("location: manage_books.php");
        exit;
    } else {
        $_SESSION['message'] = "Failed to update book.";
        $_SESSION['msg_type'] = "error";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Edit Book</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h1>Edit Book</h1>
        <?php displayMessage(); ?>

        <form method="post">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>" required>
            </div>
            <div class="form-group">
                <label>Author</label>
                <input type="text" name="author" value="<?php echo htmlspecialchars($author); ?>" required>
            </div>
            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn" value="<?php echo htmlspecialchars($isbn); ?>" required>
            </div>
            <div class="form-group">
                <label>Publisher</label>
                <input type="text" name="publisher" value="<?php echo htmlspecialchars($publisher); ?>">
            </div>
            <div class="form-group">
                <label>Publication Year</label>
                <input type="number" name="publication_year" value="<?php echo htmlspecialchars($publication_year); ?>">
            </div>
            <div class="form-group">
                <label>Genre</label>
                <input type="text" name="genre" value="<?php echo htmlspecialchars($genre); ?>">
            </div>
            <div class="form-group">
                <label>Total Copies</label>
                <input type="number" name="total_copies" value="<?php echo htmlspecialchars($total_copies); ?>" min="0" required>
            </div>
            <div class="form-group">
                <label>Available Copies</label>
                <input type="number" value="<?php echo htmlspecialchars($available_copies); ?>" disabled id="available_copies">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Update Book</button>
                <a href="manage_books.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
    <?php include 'footer.php'; ?>

    <script>
    // Live update preview of available copies
    const totalInput = document.querySelector('input[name="total_copies"]');
    const availableInput = document.getElementById('available_copies');
    const currentAvailable = <?php echo $available_copies; ?>;
    const currentTotal = <?php echo $total_copies; ?>;

    totalInput.addEventListener('input', function() {
        let diff = parseInt(this.value) - currentTotal;
        availableInput.value = currentAvailable + diff;
        if (availableInput.value < 0) availableInput.value = 0;
    });
    </script>
</body>
</html>

<?php $conn->close(); ?>
