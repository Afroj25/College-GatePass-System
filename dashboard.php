<?php
session_start();
require_once 'db.php';

// Ensure only coordinator or HOD can access
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get current user info
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

// Fetch user info
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Only coordinator or HOD can access student list
if($user_role != 'coordinator' && $user_role != 'hod'){
    die("Access denied");
}

$department = $user['department'];

// Fetch all students from the same department
$studentQuery = $conn->prepare("SELECT * FROM users WHERE role = 'student' AND department = ?");
$studentQuery->bind_param("s", $department);
$studentQuery->execute();
$students = $studentQuery->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coordinator/HOD Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f7fa;
            padding: 40px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #0078D7;
            color: white;
        }
        .btn {
            padding: 6px 12px;
            background-color: #0078D7;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover {
            background-color: #005fa3;
        }
    </style>
</head>
<body>

<h2><?= ucfirst($user_role) ?> Dashboard - Students in <?= htmlspecialchars($department) ?></h2>

<table>
    <thead>
        <tr>
            <th>PRN</th>
            <th>Name</th>
            <th>Class</th>
            <th>Photo</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while($student = $students->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($student['prn_no']); ?></td>
            <td><?= htmlspecialchars($student['name']); ?></td>
            <td><?= htmlspecialchars($student['class']); ?></td>
            <td>
                <?php if(!empty($student['photo']) && file_exists('uploads/'.$student['photo'])): ?>
                    <img src="uploads/<?= htmlspecialchars($student['photo']); ?>" width="50" height="50" style="border-radius:5px;">
                <?php else: ?>
                    No photo
                <?php endif; ?>
            </td>
            <td>
                <a class="btn" href="generate_gatepass.php?student_id=<?= $student['id']; ?>" target="_blank">Generate Gate Pass</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
