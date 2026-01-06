<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'db.php';
session_start();

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!$email || !$password) {
        $err = "❌ Please enter both email and password.";
    } else {
        $stmt = $mysqli->prepare("SELECT id, name, email, password, role, department FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['role'] = $row['role'];
                $_SESSION['department'] = $row['department'];

                switch ($row['role']) {
                    case 'student':
                        header("Location: student_dashboard.php");
                        break;
                    case 'coordinator':
                        header("Location: coordinator_dashboard.php");
                        break;
                    case 'hod':
                        header("Location: hod_dashboard.php");
                        break;
                    default:
                        header("Location: student_dashboard.php");
                        break;
                }
                exit;
            } else {
                $err = "❌ Invalid credentials.";
            }
        } else {
            $err = "❌ Invalid credentials.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gate Pass Portal - Login</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* { box-sizing: border-box; margin:0; padding:0; font-family: 'Roboto', sans-serif; }

body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #0f172a;
    color: #f8fafc;
    position: relative;
    overflow: hidden;
}

/* College-related floating artifacts */
.artifact {
    position: absolute;
    font-size: 50px;
    color: rgba(250, 248, 240, 0.98);
    text-shadow: 0 0 8px rgba(252, 247, 228, 0.5);
    animation: float 15s linear infinite;
    z-index: 4; /* higher than login container */
}


@keyframes float {
    0% { transform: translateY(0px) rotate(0deg); opacity:0.3; }
    50% { transform: translateY(-20px) rotate(180deg); opacity:0.5; }
    100% { transform: translateY(0px) rotate(360deg); opacity:0.3; }
}

.login-container {
    display: flex;
    width: 850px;
    height: 500px;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 35px rgba(0,0,0,0.4);
    position: relative;
    z-index: 2;
}

/* Left side image */
.login-image {
    flex: 1;
    background: url('images/yeloowgirl.jpg') center center no-repeat;
    background-size: cover;
}

/* Right side login form */
.login-card {
    flex: 1;
    background: #1e293b;
    padding: 50px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    border-radius: 0 20px 20px 0;
    position: relative;
    z-index: 3;
}

.login-card h2 {
    font-size: 40px;
    font-weight: 700;
    color: #faf8f2ff;
    margin-bottom: 30px;
    text-align: center;
}

.input-group {
    position: relative;
    margin-bottom: 25px;
}

.input-group input {
    width: 100%;
    padding: 14px 40px 14px 12px;
    border-radius: 10px;
    border: 1px solid #334155;
    background: #0f172a;
    color: #f8fafc;
    font-size: 15px;
    transition: 0.3s;
}

.input-group input:focus {
    outline: none;
    border-color: #fffabbff;
    box-shadow: 0 0 8px rgba(252, 237, 196, 0.5);
}

.input-group i {
    position: absolute;
    top: 50%;
    right: 12px;
    transform: translateY(-50%);
    color: #bdbcb8ff;
}

.login-card input[type="submit"] {
    width: 100%;
    padding: 14px;
    border-radius: 12px;
    border: none;
    background: #ec8b0bff;
    color: #1e293b;
    font-size: 17px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.login-card input[type="submit"]:hover {
    background: #eccba6ff;
    transform: translateY(-2px);
}

.register-link {
    margin-top: 15px;
    text-align: center;
}
.register-link a {
    color: #fdba6dff;
    text-decoration: none;
    font-weight: 600;
}
.register-link a:hover {
    text-decoration: underline;
}

.error {
    color: #ef4444;
    margin-top: 12px;
    font-weight: 600;
    text-align: center;
}
</style>
</head>
<body>

<!-- Floating College-related Artifacts -->
<!-- Floating College-related Artifacts (shifted right) -->
<!-- Floating College-related Artifacts (around the page) -->
<div class="artifact" style="top:10%; left:20%;"><i class="fa fa-university"></i></div>
<div class="artifact" style="top:40%; left:7%;"><i class="fa fa-book"></i></div>
<div class="artifact" style="top:20%; left:80%;"><i class="fa fa-graduation-cap"></i></div>
<div class="artifact" style="top:75%; left:75%;"><i class="fa fa-users"></i></div>
<div class="artifact" style="top:50%; left:85%;"><i class="fa fa-address-card"></i></div>



<div class="login-container">
    <div class="login-image"></div>

    <div class="login-card">
        <h2>Gate Pass Portal</h2>
        <?php if($err) echo "<p class='error'>$err</p>"; ?>

        <form method="POST" action="">
            <div class="input-group">
                <input type="email" name="email" placeholder="Email" required>
                <i class="fa fa-envelope"></i>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
                <i class="fa fa-lock"></i>
            </div>
            <input type="submit" value="Login">
        </form>

        <div class="register-link">
            <p>Don't have an account? <a href="register.php">Register</a></p>
        </div>
    </div>
</div>

</body>
</html>
