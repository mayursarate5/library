<?php
require_once 'auth.php';
requireLibrarian(); // Only librarians can access this page

// Handle delete action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Book deleted successfully.";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['message'] = "Failed to delete book.";
        $_SESSION['msg_type'] = "error";
    }
    $stmt->close();
    header("location: manage_books.php");
    exit;
}

// Handle search
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

if (!empty($search)) {
    $stmt = $conn->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR genre LIKE ? ORDER BY added_at DESC");
    $like_search = "%$search%";
    $stmt->bind_param("sss", $like_search, $like_search, $like_search);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    // Fetch all books
    $result = $conn->query("SELECT * FROM books ORDER BY added_at DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Manage Books</title>
<link rel="stylesheet" href="css/style.css" />
<style>
/* Card layout styles */
.book-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, 220px); /* fixed width 220px */
    gap: 20px;
    justify-content: start; /* aligns cards to left */
    margin-top: 20px;
}

.book-card {
    width: 220px; /* fixed width */
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
    display: flex;
    flex-direction: column;
}

.book-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
}
.book-image img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}
.book-info {
    padding: 15px;
    flex-grow: 1;
}
.book-info h3 {
    margin: 0 0 10px;
    color: #004080;
    font-size: 18px;
}
.book-info p {
    margin: 4px 0;
    font-size: 14px;
    color: #555;
}
.book-actions {
    display: flex;
    justify-content: space-between;
    padding: 10px 15px;
    border-top: 1px solid #eee;
}
.btn-edit { background-color: #007bff; color: #fff; padding: 6px 12px; border-radius: 5px; text-decoration: none; font-size: 14px; }
.btn-edit:hover { background-color: #0056b3; }
.btn-delete { background-color: #dc3545; color: #fff; padding: 6px 12px; border-radius: 5px; border: none; cursor: pointer; font-size: 14px; }
.btn-delete:hover { background-color: #c82333; }
.btn-secondary { background-color: #6c757d; color: #fff; }
.btn-secondary:hover { background-color: #5a6268; }
.btn-primary { background-color: #007bff; color: #fff; }
.btn-primary:hover { background-color: #0056b3; }

@media(max-width: 768px) {
    .book-grid {
        grid-template-columns: repeat(auto-fill, 180px);
        justify-content: center;
    }
    .book-card {
        width: 180px;
    }
}

.search-form {
    margin-top: 15px;
}
.search-form input.form-control {
    padding: 8px 12px;
    border-radius: 5px;
    border: 1px solid #ccc;
    width: 250px;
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
    <button onclick="window.history.back();" class="btn btn-secondary">&larr; Back</button>
    <h1>Manage Books</h1>
    <?php displayMessage(); ?>
    <a href="add_book.php" class="btn btn-primary" style="margin-top:10px;">Add New Book</a>

    <!-- Search Form -->
    <form method="get" class="search-form">
        <input type="text" name="search" placeholder="Search by title, author, or genre" value="<?php echo htmlspecialchars($search); ?>" class="form-control">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="manage_books.php" class="btn btn-secondary">Reset</a>
    </form>

    <div class="book-grid">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($book = $result->fetch_assoc()): ?>
                <div class="book-card">
                    <div class="book-image">
                        <img src="images/book2.jpg" alt="<?php echo htmlspecialchars($book['title']); ?>">
                    </div>
                    <div class="book-info">
                        <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                        <p><strong>Author:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
                        <p><strong>Genre:</strong> <?php echo htmlspecialchars($book['genre']); ?></p>
                        <p><strong>Available:</strong> <?php echo $book['available_copies']; ?> / <?php echo $book['total_copies']; ?></p>
                    </div>
                    <div class="book-actions">
                        <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="btn btn-edit">Edit</a>
                        <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this book?');">
                            <input type="hidden" name="delete_id" value="<?php echo $book['id']; ?>">
                            <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No books found.</p>
        <?php endif; ?>
    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
<?php $conn->close(); ?>
