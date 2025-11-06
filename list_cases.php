<?php
require 'config.php';
require_login();
$stmt = $mysqli->prepare("SELECT c.id, c.case_code, c.title, c.created_at, u.username FROM cases c JOIN users u ON c.created_by = u.id ORDER BY c.created_at DESC");
$stmt->execute();
$res = $stmt->get_result();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Cases</title>
<link rel="stylesheet" href="assets/style.css"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head><body>
<h2>Cases</h2>
<table border="1" cellpadding="6">
<tr><th>Case Code</th><th>Title</th><th>Created By</th><th>Created At</th><th>Actions</th></tr>
<?php while($row = $res->fetch_assoc()): ?>
<tr>
  <td><?=htmlspecialchars($row['case_code'])?></td>
  <td><?=htmlspecialchars($row['title'])?></td>
  <td><?=htmlspecialchars($row['username'])?></td>
  <td><?=htmlspecialchars($row['created_at'])?></td>
  <td>
    <a href="view_case.php?id=<?=$row['id']?>">View</a>
  </td>
</tr>
<?php endwhile; ?>
</table>
<p><a href="dashboard.php">Back</a></p>
</body></html>
<?php $stmt->close(); ?>
