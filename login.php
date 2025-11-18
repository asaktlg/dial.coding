<?php
session_start();
include("config.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password']) || $password === $user['password']) {

            $_SESSION["username"] = $user['username'];

            $login_time = date("Y-m-d H:i:s");
            $update_stmt = $conn->prepare("UPDATE users SET last_login = ? WHERE username = ?");
            $update_stmt->bind_param("ss", $login_time, $username);
            $update_stmt->execute();
            $update_stmt->close();

            header("Location: admin.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Username not found!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>

    <style>
    body {
    margin: 0;
    padding: 0;
    background: #1b1b1b;
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    color: white;
}
.login-card {
    background: #2c2c2c;
    width: 380px;
    padding: 35px 30px 30px 30px;
    border-radius: 22px;
    text-align: center;
    box-shadow: 0 4px 25px rgba(0,0,0,0.5);
    display: flex;
    flex-direction: column;
    align-items: center;
}
.login-card img {
    border-radius: 50%;
    width: 85px;
    margin-bottom: 12px;
}
.login-card h2 {
    font-size: 23px;
    font-weight: bold;
    margin-bottom: 22px;
}
.login-card .error {
    color: #ff4d4d;
    font-size: 14px;
    margin-bottom: 12px;
    font-weight: bold;
}
.login-card input {
    width: 100%;
    padding: 13px;
    border-radius: 10px;
    border: none;
    margin: 12px 0;  
    background: #3a3a3a;
    color: white;
    font-size: 15px;
    box-sizing: border-box;  
}

.login-card input::placeholder {
    color: #bbbbbb;
}
.login-card button {
    width: 100%;
    padding: 13px;
    background: #FFCC00;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
    font-weight: bold;
    margin: 12px 0; 
    box-sizing: border-box;  
}

.login-card button:hover {
    background: #e6b800;
}

.login-card a {
    color: #FFCC00;
    text-decoration: none;
    margin-top: 12px;
    font-size: 14px;
}

.footer {
    margin-top: 15px;
    font-size: 12px;
    color: #aaaaaa;
}


    </style>
</head>
<body>

<div class="login-card">
    <img src="palanginan_logo.jpg" alt="Logo">

    <h2>Admin Login</h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Log In</button>
    </form>

    <a href="forgot_password.php">Forgot Password?</a>

    <div class="footer">© 2025 Barangay Palanginan</div>
</div>

</body>
</html>
