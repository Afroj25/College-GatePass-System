<?php
session_start();
require_once 'db.php';

$msg = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email && $password) {
        $stmt = $mysqli->prepare("SELECT id, name, password FROM users WHERE email=? AND role='admin'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // ✅ Successful login
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = 'admin';
                header("Location: admin_dashboard.php");
                exit;
            } else {
                $msg = "❌ Invalid password.";
            }
        } else {
            $msg = "❌ Admin not found.";
        }
        $stmt->close();
    } else {
        $msg = "⚠️ Please fill all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #0f0f0f, #161615);
    margin: 0;
    padding: 0;
}
.container {
    width: 400px;
    margin: 80px auto;
    background: #fffef0;
    padding: 30px 40px;
    border-radius: 20px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.2);
    text-align: center;
}
h2 {
    color: #b57f00;
    margin-bottom: 25px;
}
input[type="email"], input[type="password"] {
    width: 100%;
    padding: 12px 15px;
    margin: 10px 0;
    border: 1px solid #e0c97d;
    border-radius: 8px;
    font-size: 15px;
}
input:focus {
    border-color: #fbc02d;
    outline: none;
    box-shadow: 0 0 6px rgba(251,192,45,0.3);
}
button {
    width: 100%;
    padding: 12px 0;
    background: #fbc02d;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 15px;
    transition: 0.3s;
}
button:hover {
    background: #fdd835;
}
.message {
    color: #388e3c;
    font-weight: 600;
    margin-bottom: 15px;
}
</style>
</head>
<body>
<div class="container">
    <h2>Admin Login</h2>
    <?php if($msg): ?>
        <div class="message"><?= htmlspecialchars($msg); ?></div>
    <?php endif; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
