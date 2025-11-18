<?php
include("config.php");
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input = trim($_POST["email"]);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
    $stmt->bind_param("ss", $input, $input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        $token = bin2hex(random_bytes(50));
        $update = $conn->prepare("UPDATE users SET reset_token = ? WHERE id = ?");
        $update->bind_param("si", $token, $user['id']);
        $update->execute();

        $reset_link = "http://localhost/THESIS/reset_password.php?token=" . $token;

        echo "<div style='font-family: Arial; margin: 50px; text-align:center;'>
                <h3>🔗 Password Reset Link (Demo Mode)</h3>
                <p>Click the link below to reset your password:</p>
                <a href='$reset_link'>$reset_link</a>
                <br><br>
                <a href='login.php'>Back to Login</a>
              </div>";
        exit;
    } else {
        $message = "No account found with that email or username.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #1f1f1f;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .card {
        background: #2b2b2b;
        width: 420px;
        padding: 40px 35px;
        border-radius: 20px;
        text-align: center;
        color: white;
        box-shadow: 0 0 25px rgba(0,0,0,0.4);
    }

    .card h2 {
        margin-bottom: 25px;
        font-size: 26px;
        font-weight: bold;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border: none;
        background: #404040;
        border-radius: 8px;
        color: #fff;
        font-size: 15px;
    }

    input::placeholder {
        color: #bbbbbb;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #ffcc00;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        margin-top: 5px;
    }

    button:hover {
        background: #e6b800;
    }

    .msg {
        color: #ff6b6b;
        margin-bottom: 15px;
        font-size: 14px;
    }

    a {
        color: #ffcc00;
        font-size: 14px;
        text-decoration: none;
        display: block;
        margin-top: 15px;
    }

    a:hover {
        text-decoration: underline;
    }

    .footer {
        margin-top: 25px;
        color: #bbb;
        font-size: 12px;
    }
</style>

</head>
<body>

<div class="card">

    <img src="palanginan_logo.jpg" alt="Barangay Logo" style="border-radius: 50%;width: 90px; margin-bottom: 10px;">

    <h2>Forgot Password</h2>

    <?php if ($message): ?>
        <div class="msg"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="email" placeholder="Enter your email or username" required>
        <button type="submit">Send Reset Link</button>
    </form>

    <a href="login.php">Back to Login</a>

    <div class="footer">© 2025 Barangay Palanginan</div>
</div>

</body>
</html>
