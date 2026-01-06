<?php
session_start();
require_once 'db.php';

// ✅ Only HOD can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    header("Location: login.php");
    exit;
}

$hod_department = $_SESSION['department'] ?? '';

// ✅ Fetch requests approved by coordinator and pending for HOD
$stmt = $mysqli->prepare("
    SELECT g.id, u.prn_no, u.name AS student_name, u.class, u.department,
           g.reason, g.request_date, g.coordinator_status, g.hod_status
    FROM gatepass_requests g
    JOIN users u ON g.student_id = u.id
    WHERE g.coordinator_status = 'Approved'
      AND (g.hod_status = 'Pending' OR g.hod_status IS NULL)
      AND u.department = ?
    ORDER BY g.created_at DESC
");
$stmt->bind_param("s", $hod_department);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>HOD Dashboard</title>
<style>
body {
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #0a0a0aff, #0a0a0aff);
    margin: 0;
    padding: 0;
}

.container {
    width: 95%;
    max-width: 1200px;
    margin: 40px auto;
    background: #fffef5;
    padding: 30px 40px;
    border-radius: 18px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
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
    margin-top: 20px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

th, td {
    padding: 14px;
    text-align: center;
    border-bottom: 1px solid #f1e38a;
    font-size: 15px;
}

th {
    background: #f8b409;
    color: white;
    font-weight: 600;
}

tr:hover {
    background: #fff8b5;
    transform: scale(1.02);
    transition: 0.2s;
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
    margin-top: 25px;
    padding: 10px 20px;
    background: #f05454;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
    font-weight: 600;
}

.logout:hover {
    background: #d94343;
}

.message {
    background: #1e3a8a;
    color: #fff;
    padding: 10px;
    border-radius: 5px;
    width: fit-content;
    margin: 10px auto;
}

@media screen and (max-width: 768px) {
    table, th, td { font-size: 13px; padding: 10px; }
    button { padding: 5px 8px; font-size: 13px; }
}
</style>
</head>
<body>
<div class="container">
    <h2>HOD Dashboard</h2>
    <p>Welcome, <b><?= htmlspecialchars($_SESSION['name']) ?></b> (Department: <?= htmlspecialchars($hod_department) ?>)</p>

    <?php if (isset($_SESSION['msg'])): ?>
        <div class="message"><?= htmlspecialchars($_SESSION['msg']); unset($_SESSION['msg']); ?></div>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>PRN</th>
            <th>Student</th>
            <th>Class</th>
            <th>Department</th>
            <th>Reason</th>
            <th>Date</th>
            <th>Coordinator Status</th>
            <th>HOD Status</th>
            <th>Action</th>
        </tr>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr id="row<?= $row['id'] ?>">
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['prn_no']) ?></td>
                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                    <td><?= htmlspecialchars($row['class']) ?></td>
                    <td><?= htmlspecialchars($row['department']) ?></td>
                    <td><?= htmlspecialchars($row['reason']) ?></td>
                    <td><?= htmlspecialchars($row['request_date']) ?></td>
                    <td><?= ucfirst(htmlspecialchars($row['coordinator_status'])) ?></td>
                    <td><?= ucfirst(htmlspecialchars($row['hod_status'] ?? 'Pending')) ?></td>
                    <td>
                        <button class="approve" onclick="updateStatus(<?= $row['id'] ?>, 'approve')">Approve</button>
                        <button class="reject" onclick="updateStatus(<?= $row['id'] ?>, 'reject')">Reject</button>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="10">No requests approved by coordinator yet.</td></tr>
        <?php endif; ?>
    </table>

    <a href="logout.php" class="logout">Logout</a>
</div>

<script>
function updateStatus(id, action) {
    if (!confirm("Are you sure you want to " + action + " this request?")) return;

    fetch('update_status.php?id=' + id + '&role=hod&action=' + action)
    .then(res => res.text())
    .then(data => {
        if (data.includes("success") || data.includes("✅")) {
            alert("Request " + action + "ed successfully!");
            document.getElementById('row' + id).remove();
        } else {
            alert(data);
        }
    })
    .catch(err => alert('Error: ' + err));
}
</script>
</body>
</html>
