<?php
session_start();
require_once 'db.php';

// ✅ Use $mysqli (not $conn)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'coordinator') {
    header("Location: login.php");
    exit;
}

$coordinator_id = $_SESSION['user_id'];

// ✅ Fetch coordinator's department
$deptQuery = $mysqli->prepare("SELECT department, name FROM users WHERE id = ?");
$deptQuery->bind_param("i", $coordinator_id);
$deptQuery->execute();
$deptResult = $deptQuery->get_result();
$deptRow = $deptResult->fetch_assoc();
$department = $deptRow['department'];
$_SESSION['department'] = $department;
$_SESSION['name'] = $deptRow['name'];

// ✅ Fetch pending requests for this coordinator's department
$query = "
SELECT 
    g.id, 
    u.prn_no, 
    u.name AS student_name, 
    u.class, 
    u.department, 
    g.reason, 
    g.request_date, 
    g.coordinator_status, 
    g.hod_status
FROM gatepass_requests g
JOIN users u ON g.student_id = u.id
WHERE g.coordinator_status = 'Pending'
  AND u.department = ?
ORDER BY g.created_at DESC
";

$stmt = $mysqli->prepare($query);
$stmt->bind_param("s", $department);
$stmt->execute();
$requests = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coordinator Dashboard</title>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #0c0b01ff, #0f0e01ff); /* soft yellow tones */
            margin: 0;
            padding: 0;
        }

        .container {
            width: 95%;
            max-width: 1200px;
            margin: 40px auto;
            background: #fffef5;
            padding: 25px 30px;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.1);
        }

        h2 {
            color: #c79500;
            margin-bottom: 10px;
        }

        p {
            font-size: 16px;
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #f1e38a;
        }

        th {
            background: #f8b409ff;
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background: #fff8b5;
        }

        button {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin: 2px;
            font-weight: 600;
            transition: 0.3s;
        }

        .approve {
            background: #28a745;
            color: white;
        }

        .approve:hover {
            background: #218838;
        }

        .reject {
            background: #dc3545;
            color: white;
        }

        .reject:hover {
            background: #c82333;
        }

        .logout {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #f05454;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }

        .logout:hover {
            background: #d94343;
        }

        @media screen and (max-width: 768px) {
            table, th, td { font-size: 13px; }
            button { padding: 5px 8px; font-size: 13px; }
        }
    </style>
</head>
<script type="module">
  // Import the functions you need from the SDKs you need
  import { initializeApp } from "https://www.gstatic.com/firebasejs/12.5.0/firebase-app.js";
  import { getAnalytics } from "https://www.gstatic.com/firebasejs/12.5.0/firebase-analytics.js";
  // TODO: Add SDKs for Firebase products that you want to use
  // https://firebase.google.com/docs/web/setup#available-libraries

  // Your web app's Firebase configuration
  // For Firebase JS SDK v7.20.0 and later, measurementId is optional
  const firebaseConfig = {
    apiKey: "AIzaSyAKyzkm0fkMLxYbhZO1JzPLYCsuSk6fwvE",
    authDomain: "gatepass-2a655.firebaseapp.com",
    projectId: "gatepass-2a655",
    storageBucket: "gatepass-2a655.firebasestorage.app",
    messagingSenderId: "126837315412",
    appId: "1:126837315412:web:8c14e40ea34b2a0acedac1",
    measurementId: "G-T4WZ2F1PVX"
  };

  // Initialize Firebase
  const app = initializeApp(firebaseConfig);
  const analytics = getAnalytics(app);
</script>
<body>
<div class="container">
    <h2>Coordinator Dashboard</h2>
    <p>Welcome, <?= htmlspecialchars($_SESSION['name']); ?> (Department: <?= htmlspecialchars($_SESSION['department']); ?>)</p>

    <table>
        <tr>
            <th>ID</th>
            <th>PRN</th>
            <th>Student</th>
            <th>Class</th>
            <th>Department</th>
            <th>Reason</th>
            <th>Request Date</th>
            <th>Coordinator Status</th>
            <th>HOD Status</th>
            <th>Action</th>
        </tr>

        <?php if ($requests->num_rows > 0): ?>
            <?php while ($row = $requests->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['prn_no']; ?></td>
                    <td><?= $row['student_name']; ?></td>
                    <td><?= $row['class']; ?></td>
                    <td><?= $row['department']; ?></td>
                    <td><?= $row['reason']; ?></td>
                    <td><?= $row['request_date']; ?></td>
                    <td><?= $row['coordinator_status']; ?></td>
                    <td><?= $row['hod_status']; ?></td>
                    <td>
                        <a href="update_status.php?id=<?= $row['id']; ?>&role=coordinator&action=approve">
                            <button class="approve">Approve</button>
                        </a>
                        <a href="update_status.php?id=<?= $row['id']; ?>&role=coordinator&action=reject">
                            <button class="reject">Reject</button>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="10">No pending requests.</td></tr>
        <?php endif; ?>
    </table>

    <a href="logout.php" class="logout">Logout</a>
</div>
</body>
</html>
