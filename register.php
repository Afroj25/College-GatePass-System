<?php
session_start();
require_once 'db.php';

$err = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $prn_no = trim($_POST['prn_no']);
    $class = trim($_POST['class']);
    $department = trim($_POST['department']);

    if(!$name || !$email || !$password || !$role || !$department){
        $err = "All required fields must be filled.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $check = $mysqli->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();
        if($check->num_rows > 0){
            $err = "Email already exists.";
        } else {
            $photo_name = null;
            if(isset($_FILES['photo']) && $_FILES['photo']['error']==0){
                $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                $photo_name = time().'_photo.'.$ext;
                move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/photos/".$photo_name);
            }

            $sign_name = null;
            if(($role=='hod' || $role=='coordinator') && isset($_FILES['sign_photo']) && $_FILES['sign_photo']['error']==0){
                $ext = pathinfo($_FILES['sign_photo']['name'], PATHINFO_EXTENSION);
                $sign_name = time().'_sign.'.$ext;
                move_uploaded_file($_FILES['sign_photo']['tmp_name'], "uploads/signatures/".$sign_name);
            }

            $stmt = $mysqli->prepare("INSERT INTO users (name,email,password,role,prn_no,class,department,photo,sign_photo) VALUES (?,?,?,?,?,?,?,?,?)");
            $stmt->bind_param("sssssssss",$name,$email,$hashedPassword,$role,$prn_no,$class,$department,$photo_name,$sign_name);
            if($stmt->execute()){
                header("Location: login.php"); exit;
            } else $err="Something went wrong: ".$mysqli->error;
        }
        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Gate Pass</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
* { box-sizing: border-box; margin:0; padding:0; font-family: 'Roboto', sans-serif; }

body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #0f172a;
}

/* Main container */
.register-container {
    display: flex;
    width: 1200px;
    min-height: 550px;
    border-radius: 20px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.3);
    background: #fff;
    overflow: hidden;
}

.register-image {
    width: 60%;
    min-height: 40px; 
    background: url('images/vehicle-gate-pass.jpg') right center no-repeat;
    background-size: cover; /* cover full height */
    position: relative;
}

.register-image::after {
    content: '';
    position: absolute;
    top:0; left:0;
    width:100%; height:100%;
    background: rgba(0,0,0,0.1); /* lighter overlay */
}


/* Right side form */
.register-form {
    width: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f5f5f5;
    padding: 40px 35px;
}

.form-content {
    width: 100%;
}

.register-form h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #b57f00;
    font-size: 35px;
    font-weight: 800;
}

h3 {
    color: #b57f00;
    margin-bottom: 10px;
    margin-top: 20px;
    border-bottom: 1px solid #f0e68c;
    padding-bottom: 5px;
    font-weight: bold;
    text-align: left;
}

input, select, button {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #aaa;
    font-size: 14px;
    transition: 0.3s;
}

input:focus, select:focus { 
    border-color: #b57f00; 
    outline: none; 
    box-shadow: 0 0 6px rgba(181,127,0,0.3);
}

button {
    background: #b57f00;
    color: white;
    border: none;
    cursor: pointer;
    font-size: 16px;
    font-weight: 700;
    transition: 0.3s;
}
button:hover { 
    background: #996600; 
}

p.error { color:red; text-align:center; margin-bottom:10px; }
a { color:#b57f00; text-decoration:none; }
a:hover { text-decoration:underline; }
label { display:block; text-align:left; margin-bottom:5px; font-weight:bold; }

/* Responsive */
@media(max-width:950px){
    .register-container { flex-direction: column; width: 90%; }
    .register-image, .register-form { width: 100%; }
    .register-image { height: 250px; }
}
</style>
<script>
function toggleFields() {
    var role = document.getElementById('role').value;
    document.getElementById('studentFields').style.display = (role=='student') ? 'block' : 'none';
    document.getElementById('signField').style.display = (role=='hod' || role=='coordinator') ? 'block' : 'none';
}
</script>
</head>
<body>

<div class="register-container">
    <div class="register-image"></div>
    <div class="register-form">
        <div class="form-content">
            <h2>Register</h2>
            <?php if($err) echo "<p class='error'>$err</p>"; ?>
            <form method="POST" enctype="multipart/form-data">
                <h3>Account Details</h3>
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role" id="role" required onchange="toggleFields()">
                    <option value="">Select Role</option>
                    <option value="student">Student</option>
                    <option value="coordinator">Coordinator</option>
                    <option value="hod">HOD</option>
                </select>
                <input type="text" name="department" placeholder="Department" required>
                <label>Profile Photo:</label>
                <input type="file" name="photo" accept="image/*">

                <div id="studentFields" style="display:none;">
                    <h3>Student Details</h3>
                    <input type="text" name="prn_no" placeholder="PRN">
                    <input type="text" name="class" placeholder="Class (TYB CSE, etc.)">
                </div>

                <div id="signField" style="display:none;">
                    <h3>Signature Upload</h3>
                    <label>Upload Signature (will appear in PDF)</label>
                    <input type="file" name="sign_photo" accept="image/*">
                </div>

                <button type="submit">Register</button>
            </form>
            <p>Already have account? <a href="login.php">Login</a></p>
        </div>
    </div>
</div>

<script>toggleFields();</script>
</body>
</html>
