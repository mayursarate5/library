<?php
require_once 'auth.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'patron') {
    header("location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_id'])) {
    $book_id = intval($_POST['book_id']);
    $user_id = $_SESSION['user_id'];

    // Check if book has available copies
    $sql = "SELECT available_copies FROM books WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $book_id);
        $stmt->execute();
        $stmt->bind_result($available_copies);
        if ($stmt->fetch() && $available_copies > 0) {
            $stmt->close();

            // Start transaction
            $conn->begin_transaction();

            try {
                // Decrease available copies
                $stmt = $conn->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE id = ?");
                $stmt->bind_param("i", $book_id);
                $stmt->execute();
                $stmt->close();

                // Insert into loans
                $issue_date = date("Y-m-d");
                $due_date = date("Y-m-d", strtotime("+14 days"));
                $stmt = $conn->prepare("INSERT INTO loans (book_id, user_id, issue_date, due_date) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iiss", $book_id, $user_id, $issue_date, $due_date);
                $stmt->execute();
                $stmt->close();

                $conn->commit();

                $_SESSION['message'] = "Book borrowed successfully!";
                $_SESSION['msg_type'] = "success";
            } catch (Exception $e) {
                $conn->rollback();
                $_SESSION['message'] = "Failed to borrow book.";
                $_SESSION['msg_type'] = "error";
            }
        } else {
            $_SESSION['message'] = "Book is not available.";
            $_SESSION['msg_type'] = "error";
        }
    }
    header("location: browse_books.php");
    exit;
}
?>
