<?php
require_once 'auth.php';
requireLibrarian(); // Only librarians and superadmins can access this page

// Check if user ID is provided
if (!isset($_GET['id'])) {
    die("User ID not specified.");
}

$user_id = intval($_GET['id']);
$user = null;

// Fetch user details regardless of role
$stmt = $conn->prepare("SELECT id, username, full_name, email, status, role FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found.");
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $status = trim($_POST['status']);

    // Validate inputs
    if (empty($username) || empty($full_name) || empty($email) || empty($status)) {
        $_SESSION['message'] = "All fields are required.";
        $_SESSION['msg_type'] = "error";
    } else {
        // Update user in database
        $stmt = $conn->prepare("UPDATE users SET username = ?, full_name = ?, email = ?, status = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $username, $full_name, $email, $status, $user_id);

        if ($stmt->execute()) {
            $_SESSION['message'] = ucfirst($user['role']) . " updated successfully.";
            $_SESSION['msg_type'] = "success";
            header("Location: manage_users.php");
            exit;
        } else {
            $_SESSION['message'] = "Failed to update " . $user['role'] . ".";
            $_SESSION['msg_type'] = "error";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Edit User</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
    <h1>Edit <?php echo ucfirst($user['role']); ?></h1>
    <?php displayMessage(); ?>

    <form method="post">
        <div class="form-group">
            <label>Username:</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required />
        </div>

        <div class="form-group">
            <label>Full Name:</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required />
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required />
        </div>

        <div class="form-group">
            <label>Status:</label>
            <select name="status" required>
                <option value="active" <?php echo ($user['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo ($user['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Update <?php echo ucfirst($user['role']); ?></button>
            <a href="manage_users.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
<?php include 'footer.php'; ?>
</body>
</html>
<?php
$conn->close();
?>
