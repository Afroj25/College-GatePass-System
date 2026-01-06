<?php
require_once 'db.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='student') {
    header("Location: login.php"); exit;
}
$err = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reason = trim($_POST['reason']);
    $date_from = $_POST['date_from'];
    $time_from = $_POST['time_from'];
    $date_to = $_POST['date_to'] ?: null;
    $time_to = $_POST['time_to'] ?: null;
    if (!$reason || !$date_from || !$time_from) $err = "Fill required fields.";
    else {
        $stmt = $mysqli->prepare("INSERT INTO gatepasses (student_id,reason,date_from,time_from,date_to,time_to) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("isssss", $_SESSION['user_id'],$reason,$date_from,$time_from,$date_to,$time_to);
        if ($stmt->execute()) $success = "Gatepass requested successfully.";
        else $err = "DB error: " . $mysqli->error;
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Request Gatepass</title>
<link rel="stylesheet" href="styles.css">
<style>
/* Container */
.container{
    width: 450px;
    max-width: 95%;
    margin: 50px auto;
    background:#fff;
    padding: 30px;
    border-radius:12px;
    box-shadow:0 8px 25px rgba(0,0,0,0.1);
}

/* Headers */
h2{
    text-align:center;
    color:#21485a;
    margin-bottom:25px;
}

/* Form rows */
.form-row{
    margin-bottom:15px;
}
.form-row label{
    display:block;
    margin-bottom:5px;
    font-weight:600;
    color:#333;
}
.form-row input, .form-row textarea{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:14px;
    box-sizing:border-box;
}

/* Button */
button{
    width:100%;
    padding:12px;
    background:#28a745;
    color:#fff;
    border:none;
    border-radius:8px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}
button:hover{
    background:#218838;
}

/* Messages */
p{
    text-align:center;
    font-weight:600;
}

/* Navigation */
nav{
    width: 90%;
    max-width: 450px;
    margin: 20px auto;
    display:flex;
    justify-content: space-between;
    font-weight:600;
}
nav a{
    color:#21485a;
    text-decoration:none;
    transition:0.3s;
}
nav a:hover{
    color:#28a745;
}

/* Responsive */
@media screen and (max-width:500px){
    .container{
        padding:20px;
    }
    button{
        font-size:14px;
    }
}
</style>
</head>
<body>
<nav>
  <a href="student_dashboard.php">Back</a>
  <a href="logout.php">Logout</a>
</nav>
<div class="container">
  <h2>Request Gatepass</h2>
  <?php if($err) echo "<p style='color:red;'>$err</p>"; ?>
  <?php if($success) echo "<p style='color:green;'>$success</p>"; ?>
  <form method="post">
    <div class="form-row">
      <label>Reason</label>
      <textarea name="reason" required rows="4" placeholder="Enter reason for gatepass"></textarea>
    </div>
    <div class="form-row">
      <label>From Date</label>
      <input type="date" name="date_from" required>
    </div>
    <div class="form-row">
      <label>From Time</label>
      <input type="time" name="time_from" required>
    </div>
    <div class="form-row">
      <label>To Date (optional)</label>
      <input type="date" name="date_to">
    </div>
    <div class="form-row">
      <label>To Time (optional)</label>
      <input type="time" name="time_to">
    </div>
    <button type="submit">Submit Request</button>
  </form>
</div>
</body>
</html>
