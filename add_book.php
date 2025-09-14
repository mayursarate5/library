<?php
require_once 'auth.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'librarian') {
    header("location: login.php");
    exit;
}

$title = $author = $isbn = $publisher = $publication_year = $genre = $total_copies = "";
$title_err = $author_err = $isbn_err = $total_copies_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate title
    if (empty(trim($_POST["title"]))) {
        $title_err = "Please enter a title.";
    } else {
        $title = trim($_POST["title"]);
    }

    // Validate author
    if (empty(trim($_POST["author"]))) {
        $author_err = "Please enter an author.";
    } else {
        $author = trim($_POST["author"]);
    }

    // Validate ISBN
    if (empty(trim($_POST["isbn"]))) {
        $isbn_err = "Please enter ISBN.";
    } else {
        $isbn = trim($_POST["isbn"]);
    }

    // Validate total copies
    if (empty(trim($_POST["total_copies"])) || !is_numeric($_POST["total_copies"]) || intval($_POST["total_copies"]) < 1) {
        $total_copies_err = "Please enter a valid number of copies.";
    } else {
        $total_copies = intval($_POST["total_copies"]);
    }

    // Optional fields
    $publisher = trim($_POST["publisher"]);
    $publication_year = intval($_POST["publication_year"]);
    $genre = trim($_POST["genre"]);

    if (empty($title_err) && empty($author_err) && empty($isbn_err) && empty($total_copies_err)) {
        $sql = "INSERT INTO books (title, author, isbn, publisher, publication_year, genre, total_copies, available_copies) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sssssiii", $title, $author, $isbn, $publisher, $publication_year, $genre, $total_copies, $total_copies);
            if ($stmt->execute()) {
                $_SESSION['message'] = "Book added successfully!";
                $_SESSION['msg_type'] = "success";
                header("location: browse_books.php");
                exit;
            } else {
                echo "Something went wrong. Please try again.";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Book - Library System</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h1>Add New Book</h1>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

            <div class="form-group <?php echo (!empty($title_err)) ? 'has-error' : ''; ?>">
                <label>Title</label>
                <input type="text" name="title" class="form-control" value="<?php echo $title; ?>">
                <span class="help-block"><?php echo $title_err; ?></span>
            </div>

            <div class="form-group <?php echo (!empty($author_err)) ? 'has-error' : ''; ?>">
                <label>Author</label>
                <input type="text" name="author" class="form-control" value="<?php echo $author; ?>">
                <span class="help-block"><?php echo $author_err; ?></span>
            </div>

            <div class="form-group <?php echo (!empty($isbn_err)) ? 'has-error' : ''; ?>">
                <label>ISBN</label>
                <input type="text" name="isbn" class="form-control" value="<?php echo $isbn; ?>">
                <span class="help-block"><?php echo $isbn_err; ?></span>
            </div>

            <div class="form-group">
                <label>Publisher</label>
                <input type="text" name="publisher" class="form-control" value="<?php echo $publisher; ?>">
            </div>

            <div class="form-group">
                <label>Publication Year</label>
                <input type="number" name="publication_year" class="form-control" value="<?php echo $publication_year; ?>">
            </div>

            <div class="form-group">
                <label>Genre</label>
                <input type="text" name="genre" class="form-control" value="<?php echo $genre; ?>">
            </div>

            <div class="form-group <?php echo (!empty($total_copies_err)) ? 'has-error' : ''; ?>">
                <label>Total Copies</label>
                <input type="number" name="total_copies" class="form-control" value="<?php echo $total_copies; ?>">
                <span class="help-block"><?php echo $total_copies_err; ?></span>
            </div>

            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Add Book">
            </div>
        </form>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
