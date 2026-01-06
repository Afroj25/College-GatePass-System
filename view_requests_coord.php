<?php
require_once 'db.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='coordinator') {
    header("Location: login.php"); exit;
}
// fetch pending or previously approved by coord (so HOD can see later)
$stmt = $mysqli->prepare("SELECT g.*, u.name as student_name, u.email FROM gatepasses g JOIN users u ON g.student_id=u.id WHERE g.status IN ('Pending') ORDER BY g.created_at ASC");
$stmt->execute(); $res = $stmt->get_result();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Requests - Coordinator</title><link rel="stylesheet" href="styles.css"></head>
<body>
<nav><a href="coordinator_dashboard.php">Back</a> | <a href="logout.php">Logout</a></nav>
<div class="container">
  <h2>Pending Gatepass Requests</h2>
  <table class="table">
    <tr><th>ID</th><th>Student</th><th>Reason</th><th>From</th><th>Created</th><th>Action</th></tr>
    <?php while($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?=$r['id']?></td>
        <td><?=htmlspecialchars($r['student_name'])?><br><span class="small"><?=$r['email']?></span></td>
        <td class="small"><?=nl2br(htmlspecialchars($r['reason']))?></td>
        <td><?=$r['date_from']?> <?=$r['time_from']?></td>
        <td><?=$r['created_at']?></td>
        <td>
          <form method="post" action="approve.php" style="display:inline;">
            <input type="hidden" name="id" value="<?=$r['id']?>">
            <input type="hidden" name="action" value="approve_coord">
            <input name="coord_comment" placeholder="Comment (optional)">
            <button type="submit">Approve → HOD</button>
          </form>
          <form method="post" action="approve.php" style="display:inline;margin-left:6px;">
            <input type="hidden" name="id" value="<?=$r['id']?>">
            <input type="hidden" name="action" value="reject_coord">
            <input name="coord_comment" placeholder="Reason (optional)">
            <button type="submit">Reject</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>
