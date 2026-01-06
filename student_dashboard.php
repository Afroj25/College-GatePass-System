<?php
session_start();
require_once 'db.php';

// Only students can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$msg = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reason = trim($_POST['reason']);
    $date = $_POST['date'];

    if ($reason && $date) {
        $stmt = $mysqli->prepare("INSERT INTO gatepass_requests (student_id, reason, request_date, coordinator_status, hod_status) VALUES (?, ?, ?, 'Pending', 'Pending')");
        $stmt->bind_param("iss", $_SESSION['user_id'], $reason, $date);
        if ($stmt->execute()) {
            $msg = "✅ Request submitted successfully!";
        } else {
            $msg = "❌ Failed to submit request.";
        }
        $stmt->close();
    } else {
        $msg = "⚠️ All fields are required.";
    }
}

// Fetch all requests for this student
$stmt = $mysqli->prepare("SELECT * FROM gatepass_requests WHERE student_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$requests = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
/* Global */
body {
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    margin: 0;
    padding: 0;
    min-height: 100vh;
}
.container {
    max-width: 1100px;
    margin: 50px auto;
    background: #fffef0;
    padding: 40px 50px;
    border-radius: 25px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.2);
}
h2, h3 {
    color: #b57f00;
    margin-bottom: 25px;
}
.message {
    color: #388e3c;
    font-weight: 600;
    margin-bottom: 20px;
    text-align: center;
    font-size: 16px;
}

/* Form styling */
form {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 40px;
    justify-content: space-between;
    background: #fff9e6;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
form input, form button {
    padding: 15px 18px;
    border-radius: 10px;
    border: 1px solid #e0c97d;
    font-size: 16px;
}
form input:focus {
    border-color: #fbc02d;
    outline: none;
    box-shadow: 0 0 8px rgba(251,192,45,0.3);
}
form input[type="text"], form input[type="date"] {
    flex: 1 1 45%;
}
form button {
    background: #fbc02d;
    color: #fff;
    border: none;
    cursor: pointer;
    transition: 0.3s;
    flex: 1 1 100%;
    font-weight: 600;
}
form button:hover {
    background: #fdd835;
    transform: translateY(-3px);
}

/* Table styling */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
th, td {
    padding: 18px 14px;
    text-align: center;
    border-bottom: 1px solid #f0e68c;
    font-size: 15px;
}
th {
    background: #fbc02d;
    color: #fff;
    font-weight: 600;
}
tr:hover {
    background: #fff9c4;
    transform: scale(1.02);
    transition: 0.2s;
}
.download-btn {
    padding: 8px 14px;
    background: #8bc34a;
    color: #fff;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
}
.download-btn:hover {
    background: #689f38;
}

/* Logout button */
.logout {
    display: inline-block;
    margin-top: 35px;
    padding: 12px 22px;
    background: #f05454;
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
    transition: 0.3s;
    font-weight: 600;
}
.logout:hover {
    background: #d94343;
}

/* Responsive */
@media screen and (max-width:768px){
    .container{width:95%;padding:30px;}
    form input, form button{font-size:14px;padding:12px;}
    table, th, td{font-size:14px;padding:12px;}
}
</style>
</head>
<body>
<div class="container">
    <h2>Student Dashboard</h2>
    <p>Welcome, <b><?= htmlspecialchars($_SESSION['name']); ?></b></p>

    <h3>Submit Gatepass Request</h3>
    <?php if($msg): ?>
        <p class="message"><?= $msg; ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="reason" placeholder="Reason" required>
        <input type="date" name="date" required>
        <button type="submit">Submit Request</button>
    </form>

    <h3>Your Requests</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Reason</th>
            <th>Date</th>
            <th>Coordinator Status</th>
            <th>HOD Status</th>
            <th>Action</th>
        </tr>
        <?php
        if ($requests->num_rows > 0) {
            while ($row = $requests->fetch_assoc()) {
                $hodStatus = ucfirst(strtolower($row['hod_status']));
                $downloadBtn = ($hodStatus === 'Approved') ? "<a href='generate_gatepass.php?request_id={$row['id']}' class='download-btn' target='_blank'>Download</a>" : '';
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>" . htmlspecialchars($row['reason']) . "</td>
                    <td>{$row['request_date']}</td>
                    <td>" . ucfirst(strtolower($row['coordinator_status'])) . "</td>
                    <td>{$hodStatus}</td>
                    <td>{$downloadBtn}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No requests submitted yet.</td></tr>";
        }
        ?>
    </table>

    <a href="logout.php" class="logout">Logout</a>
</div>
</body>
</html>
