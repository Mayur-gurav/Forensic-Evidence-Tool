<?php
require 'config.php';
require_login();
if ($_SESSION['role'] !== 'admin') { echo "Admins only."; exit; }
$stmt = $mysqli->prepare("SELECT l.id, l.action, l.details, l.created_at, u.username FROM logs l LEFT JOIN users u ON l.user_id=u.id ORDER BY l.created_at DESC LIMIT 500");
$stmt->execute();
$res = $stmt->get_result();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Logs</title><link rel="stylesheet" href="assets/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<h2>Audit Logs</h2>
<table border="1" cellpadding="6">
<tr><th>Time</th><th>User</th><th>Action</th><th>Details</th></tr>
<?php while($row = $res->fetch_assoc()): ?>
<tr>
  <td><?=htmlspecialchars($row['created_at'])?></td>
  <td><?=htmlspecialchars($row['username'] ?: 'SYSTEM')?></td>
  <td><?=htmlspecialchars($row['action'])?></td>
  <td><?=htmlspecialchars($row['details'])?></td>
</tr>
<?php endwhile; ?>
</table>
<p><a href="dashboard.php">Back</a></p>
</body></html>
<?php $stmt->close(); ?>
