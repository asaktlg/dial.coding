<?php
include("config.php");
$message = "";

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $new_password = trim($_POST["new_password"]);
        $confirm_password = trim($_POST["confirm_password"]);

        if ($new_password !== $confirm_password) {
            $message = "❌ Passwords do not match!";
        } else {
            $stmt = $conn->prepare("SELECT * FROM users WHERE reset_token = ?");
            $stmt->bind_param("s", $token);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $update = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL WHERE reset_token = ?");
                $update->bind_param("ss", $hashed, $token);
                $update->execute();

                $message = "Password successfully reset! You can now <a href='login.php'>log in</a>.";
            } else {
                $message = "Invalid or expired token!";
            }
        }
    }
} else {
    $message = "No token provided!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #eef1f4;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .container {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.15);
        width: 350px;
    }
    h2 { text-align: center; margin-bottom: 20px; }
    input {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    button {
        width: 100%;
        background-color: #007bff;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
    }
    button:hover { background-color: #0056b3; }
    .msg {
        text-align: center;
        margin-bottom: 15px;
        color: red;
    }
</style>
</head>
<body>

<div class="container">
    <h2>Reset Password</h2>
    <?php if ($message): ?>
        <div class="msg"><?= $message ?></div>
    <?php endif; ?>

    <?php if (isset($token) && empty($message)): ?>
    <form method="POST">
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Update Password</button>
    </form>
    <?php endif; ?>
</div>

</body>
</html>
