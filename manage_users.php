<?php
require_once 'auth.php';
requireLibrarian(); // Only librarians or superadmins can access this page

// Handle delete action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);

    $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM loans WHERE user_id = ? AND return_date IS NULL");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $result_check = $stmt->get_result();
    $row = $result_check->fetch_assoc();
    $stmt->close();

    if ($row['count'] > 0) {
        $_SESSION['message'] = "Cannot delete patron. They have unreturned books.";
        $_SESSION['msg_type'] = "error";
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'patron'");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Patron deleted successfully.";
            $_SESSION['msg_type'] = "success";
        } else {
            $_SESSION['message'] = "Failed to delete patron.";
            $_SESSION['msg_type'] = "error";
        }
        $stmt->close();
    }
    header("Location: manage_users.php");
    exit;
}

// Search functionality
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Fetch patrons with optional search
if (!empty($search)) {
    $stmt = $conn->prepare("SELECT id, username, full_name, email, status 
                            FROM users 
                            WHERE role = 'patron' 
                              AND (username LIKE ? OR full_name LIKE ? OR email LIKE ?)
                            ORDER BY id DESC");
    $like_search = "%$search%";
    $stmt->bind_param("sss", $like_search, $like_search, $like_search);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    $result = $conn->query("SELECT id, username, full_name, email, status FROM users WHERE role = 'patron' ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Manage Patrons</title>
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
    <h1>Manage Patrons</h1>
    <?php displayMessage(); ?>

    <a href="add_user.php?role=patron" class="btn btn-primary" style="margin-bottom:15px;">+ Add Patron</a>

    <!-- Search Form -->
    <form method="get" class="search-form" style="margin-bottom: 20px;">
        <input type="text" name="search" placeholder="Search by username, name or email" value="<?php echo htmlspecialchars($search); ?>" class="form-control" style="width:300px; display:inline-block;">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="manage_users.php" class="btn btn-secondary">Reset</a>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($user = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['id']); ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['status']); ?></td>
                        <td>
                            <a href="edit_user.php?id=<?php echo $user['id']; ?>&role=patron" class="btn btn-secondary">Edit</a>
                            <a href="patron_history.php?user_id=<?php echo $user['id']; ?>" class="btn btn-info">View History</a>
                            <form method="post" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this patron?');">
                                <input type="hidden" name="delete_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No patrons found.</td></tr>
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
