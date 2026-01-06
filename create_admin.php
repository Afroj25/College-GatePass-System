<?php
require_once 'db.php';



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!$name || !$email || !$password) {
        $msg = "All fields are required.";
    } else {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert admin into DB
        $stmt = $mysqli->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
        $stmt->bind_param("sss", $name, $email, $hashed_password);
        if ($stmt->execute()) {
            $msg = "✅ Admin created successfully!";
        } else {
            $msg = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Admin</title>
<style>
body { font-family: Arial, sans-serif; background:#f4f4f4; }
.container { max-width:400px; margin:50px auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.2);}
input { width:100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc;}
button { width:100%; padding:10px; background:#28a745; color:#fff; border:none; border-radius:5px; cursor:pointer;}
button:hover { background:#218838; }
.message { padding:10px; margin-bottom:10px; border-radius:5px; }
.success { background:#d4edda; color:#155724; }
.error { background:#f8d7da; color:#721c24; }
</style>
</head>
<body>
<div class="container">
<h2>Create Admin</h2>
<?php if(isset($msg)): ?>
    <div class="message <?= strpos($msg,'✅')!==false?'success':'error' ?>"><?= $msg ?></div>
<?php endif; ?>
<form method="POST">
    <input type="text" name="name" placeholder="Admin Name" required>
    <input type="email" name="email" placeholder="Admin Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Create Admin</button>
</form>
</div>
</body>
</html>
