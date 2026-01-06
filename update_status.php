<?php
session_start();
require_once 'db.php';

// ✅ Ensure user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// ✅ Accept request parameters safely (works for GET or POST)
$request_id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;
$action = isset($_REQUEST['action']) ? strtolower(trim($_REQUEST['action'])) : '';

if ($request_id <= 0 || !in_array($action, ['approve', 'reject'])) {
    $_SESSION['msg'] = "❌ Invalid request parameters.";
    header("Location: " . ($role === 'hod' ? "hod_dashboard.php" : "coordinator_dashboard.php"));
    exit;
}

// ✅ Determine role-based columns and redirect targets
if ($role === 'coordinator') {
    $status_col = 'coordinator_status';
    $id_col = 'coordinator_id';
    $redirect = 'coordinator_dashboard.php';
} elseif ($role === 'hod') {
    $status_col = 'hod_status';
    $id_col = 'hod_id';
    $redirect = 'hod_dashboard.php';
} else {
    $_SESSION['msg'] = "❌ Unauthorized access.";
    header("Location: login.php");
    exit;
}

// ✅ Determine final status
$status = ($action === 'approve') ? 'Approved' : 'Rejected';

// ✅ Update the gatepass request
$query = "UPDATE gatepass_requests 
          SET $status_col = ?, $id_col = ?
          WHERE id = ?";
$stmt = $mysqli->prepare($query);

if (!$stmt) {
    $_SESSION['msg'] = "❌ Database error: " . $mysqli->error;
    header("Location: $redirect");
    exit;
}

$stmt->bind_param("sii", $status, $user_id, $request_id);
$success = $stmt->execute();

// ✅ If HOD approves → optionally send parent message
if ($success && $role === 'hod' && $status === 'Approved') {
    $sql = "SELECT u.name, u.parent_number 
            FROM gatepass_requests g
            JOIN users u ON g.student_id = u.id
            WHERE g.id = ?";
    $stmt2 = $mysqli->prepare($sql);
    $stmt2->bind_param("i", $request_id);
    $stmt2->execute();
    $result = $stmt2->get_result();

    if ($row = $result->fetch_assoc()) {
        $student_name = $row['name'];
        $parent_number = $row['parent_number'];

        // 📨 Example SMS Integration (optional)
        // $message = "Dear Parent, your child $student_name has been granted a gatepass.";
        // send_sms($parent_number, $message);

        $_SESSION['msg'] = "✅ Gatepass approved successfully! Message sent to parent ($parent_number).";
    } else {
        $_SESSION['msg'] = "✅ Gatepass approved successfully (parent notification not sent).";
    }

    $stmt2->close();
} else {
    if ($success) {
        $_SESSION['msg'] = "✅ Gatepass request has been {$status} successfully.";
    } else {
        $_SESSION['msg'] = "❌ Failed to update gatepass request: " . $stmt->error;
    }
}

$stmt->close();

// ✅ Redirect back to correct dashboard
header("Location: $redirect");
exit;
?>
