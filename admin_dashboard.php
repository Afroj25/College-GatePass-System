<?php
session_start();
require_once 'db.php';

// ✅ Only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

// Fetch all users
$usersQuery = $mysqli->query("SELECT * FROM users ORDER BY created_at DESC");

// Fetch all gatepass requests
$requestsQuery = $mysqli->query("
    SELECT g.id, u.name AS student_name, u.prn_no, u.department, u.class,
           g.reason, g.request_date, g.coordinator_status, g.hod_status
    FROM gatepass_requests g
    JOIN users u ON g.student_id = u.id
    ORDER BY g.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Roboto', sans-serif;
    background: #e5e7eb;
    margin: 0;
    padding: 0;
}

.container {
    max-width: 1300px;
    margin: 40px auto;
    padding: 30px 40px;
}

h2 {
    color: #1f2937;
    font-weight: 700;
    margin-bottom: 20px;
}

.logout {
    float: right;
    background: #ef4444;
    color: #fff;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
    font-weight: 600;
}
.logout:hover { background: #dc2626; }

.card {
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 40px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.card h3 {
    margin-top: 0;
    color: #2563eb;
    margin-bottom: 20px;
    font-weight: 700;
    border-bottom: 2px solid #93c5fd;
    padding-bottom: 8px;
}

table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 12px;
    text-align: center;
    font-size: 14px;
    border-bottom: 1px solid #e2e8f0;
}

th {
    background: #3b82f6;
    color: white;
    font-weight: 600;
}

tr:hover {
    background: #bfdbfe;
    transform: scale(1.01);
    transition: 0.2s;
}

.button {
    padding: 6px 12px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
}
.edit { background: #10b981; color: #fff; }
.edit:hover { background: #059669; }
.delete { background: #ef4444; color: #fff; }
.delete:hover { background: #dc2626; }

@media screen and (max-width: 1024px) {
    table, th, td { font-size: 13px; }
    .button { padding: 5px 10px; font-size: 13px; }
}
</style>
</head>
<body>
<div class="container">
    <a href="logout.php" class="logout">Logout</a>
    <h2>Welcome, <?= htmlspecialchars($_SESSION['name']); ?> (Admin)</h2>

    <div class="card">
        <h3>All Users</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>PRN No</th>
                <th>Class</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
            <?php if ($usersQuery->num_rows > 0): ?>
                <?php while ($user = $usersQuery->fetch_assoc()): ?>
                    <tr>
                        <td><?= $user['id']; ?></td>
                        <td><?= htmlspecialchars($user['name']); ?></td>
                        <td><?= htmlspecialchars($user['email']); ?></td>
                        <td><?= ucfirst($user['role']); ?></td>
                        <td><?= htmlspecialchars($user['prn_no']); ?></td>
                        <td><?= htmlspecialchars($user['class']); ?></td>
                        <td><?= htmlspecialchars($user['department']); ?></td>
                        <td>
                            <a href="edit_user.php?id=<?= $user['id']; ?>"><button class="button edit">Edit</button></a>
                            <a href="delete_user.php?id=<?= $user['id']; ?>" onclick="return confirm('Are you sure?');">
                                <button class="button delete">Delete</button>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8">No users found.</td></tr>
            <?php endif; ?>
        </table>
    </div>

    <div class="card">
        <h3>All Gatepass Requests</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>PRN</th>
                <th>Department</th>
                <th>Class</th>
                <th>Reason</th>
                <th>Date</th>
                <th>Coordinator Status</th>
                <th>HOD Status</th>
            </tr>
            <?php if ($requestsQuery->num_rows > 0): ?>
                <?php while ($req = $requestsQuery->fetch_assoc()): ?>
                    <tr>
                        <td><?= $req['id']; ?></td>
                        <td><?= htmlspecialchars($req['student_name']); ?></td>
                        <td><?= htmlspecialchars($req['prn_no']); ?></td>
                        <td><?= htmlspecialchars($req['department']); ?></td>
                        <td><?= htmlspecialchars($req['class']); ?></td>
                        <td><?= htmlspecialchars($req['reason']); ?></td>
                        <td><?= htmlspecialchars($req['request_date']); ?></td>
                        <td><?= ucfirst($req['coordinator_status']); ?></td>
                        <td><?= ucfirst($req['hod_status']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="9">No requests found.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>
</body>
</html>
