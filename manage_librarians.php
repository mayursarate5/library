<?php
require_once 'auth.php';
requireSuperadmin(); // Only superadmin can access this page

// Handle delete action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);

    // Check if the librarian has any unreturned loans
    $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM loans WHERE user_id = ? AND return_date IS NULL");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if ($row['count'] > 0) {
        $_SESSION['message'] = "Cannot delete librarian. They have unreturned books.";
        $_SESSION['msg_type'] = "error";
    } else {
        // Safe to delete
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'librarian'");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Librarian deleted successfully.";
            $_SESSION['msg_type'] = "success";
        } else {
            $_SESSION['message'] = "Failed to delete librarian.";
            $_SESSION['msg_type'] = "error";
        }
        $stmt->close();
    }
    header("Location: manage_librarians.php");
    exit;
}

// Fetch all librarians
$result = $conn->query("SELECT id, username, full_name, email, status, created_at FROM users WHERE role = 'librarian' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Manage Librarians</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
    <?php displayMessage(); ?>

    <button onclick="window.history.back();" class="btn btn-secondary" style="margin-bottom:5px;">
        &larr; Back
    </button>

    <h1>Manage Librarians</h1>
    <a href="add_user.php?role=librarian" class="btn btn-primary" style="margin-bottom:15px;">Add New Librarian</a>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($user = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo ucfirst($user['status']); ?></td>
                        <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                        <td>
                            <a href="edit_user.php?id=<?php echo $user['id']; ?>&role=librarian" class="btn btn-secondary">Edit</a>
                            <form method="post" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this librarian?');">
                                <input type="hidden" name="delete_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7">No librarians found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include 'footer.php'; ?>
<script>
setTimeout(function(){
    const msg = document.querySelector('.container div[style]');
    if(msg) msg.style.display = 'none';
}, 5000); 
</script>
</body>
</html>

<?php
$conn->close();
?>
