<?php
require_once 'auth.php'; // database connection and session
require 'vendor/autoload.php'; // PHPMailer autoload

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Initialize variables
$email = "";
$email_err = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);

    if (empty($email)) {
        $email_err = "Please enter your email or username.";
    } else {
        // Check if user exists
        $stmt = $conn->prepare("SELECT id, email, username FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $email, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($user_id, $user_email, $username);
            $stmt->fetch();

            // Generate token
            $token = bin2hex(random_bytes(16));
            $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

            // Insert token into password_resets table
            $stmt_insert = $conn->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("iss", $user_id, $token, $expiry);
            $stmt_insert->execute();
            $stmt_insert->close();

            // Send email
            $mail = new PHPMailer(true);
            try {
                $mail->SMTPDebug = 2;
                $mail->Debugoutput = 'html';
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'anonymous223344551@gmail.com';
                $mail->Password   = 'ealcshjkennzrwmf';
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;

                $mail->setFrom('anonymous223344551@gmail.com', 'Mail');
                $mail->addAddress($user_email, $username);

                $mail->isHTML(true);
                $mail->Subject = 'Password Reset Request';
                $reset_link = "http://yourdomain.com/reset_password.php?token=$token";
                $mail->Body = "Hi $username,<br><br>Click the link below to reset your password:<br>
                            <a href='$reset_link'>$reset_link</a><br><br>
                            This link will expire in 1 hour.";

                $mail->send();
                $message = "If this account exists, a reset link has been sent to the email.";
            } catch (Exception $e) {
                $message = "Mailer Error: " . $mail->ErrorInfo;
            }


        } else {
            $message = "If this account exists, a reset link has been sent to the email.";
        }
        $stmt->close();
    }
    $conn->close();
}
?>


    

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Forgot Password - Library System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 400px;
        }
        .container h2 {
            text-align: center;
            color: #004080;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 15px;
        }
        .form-control:focus {
            border-color: #004080;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 64, 128, 0.5);
        }
        .btn {
            width: 100%;
            background-color: #007bff;
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .help-block {
            color: red;
            font-size: 13px;
            margin-top: 5px;
        }
        .text-center {
            text-align: center;
            margin-top: 15px;
        }
        .text-center a {
            color: #007bff;
            text-decoration: none;
        }
        .text-center a:hover {
            text-decoration: underline;
        }
        .message {
            text-align: center;
            color: green;
            font-size: 14px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Forgot Password</h2>
        <?php if (!empty($message)): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Email or Username</label>
                <input type="text" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" placeholder="Enter Email or Username">
                <span class="help-block"><?php echo $email_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn" value="Send Reset Link">
            </div>
            <div class="text-center">
                <a href="login.php">Back to Login</a>
            </div>
        </form>
    </div>
</body>
</html>
