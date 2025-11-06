<?php
require 'config.php';
require_login();
$q = trim($_GET['q'] ?? '');
$results = [];
if ($q !== '') {
    // simple search across filename, case_code, title
    $like = "%{$q}%";
    $stmt = $mysqli->prepare("SELECT e.id, e.filename, c.case_code, c.title, u.username, e.uploaded_at FROM evidence e JOIN cases c ON e.case_id=c.id JOIN users u ON e.uploader_id=u.id WHERE e.filename LIKE ? OR c.case_code LIKE ? OR c.title LIKE ? ORDER BY e.uploaded_at DESC");
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $res = $stmt->get_result();
    while($r = $res->fetch_assoc()) $results[] = $r;
    $stmt->close();
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Search</title><link rel="stylesheet" href="assets/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<h2>Search Evidence</h2>
<form method="get">
  Query: <input name="q" value="<?=htmlspecialchars($q)?>">
  <button type="submit">Search</button>
</form>
<?php if($q !== ''): ?>
  <h3>Results (<?=count($rsesults)?>)</h3>
  <table border="1" cellpadding="6">
  <tr><th>Filename</th><th>Case</th><th>Title</th><th>Uploader</th><th>Uploaded At</th><th>Action</th></tr>
  <?php foreach($results as $r): ?>
  <tr>
    <td><?=htmlspecialchars($r['filename'])?></td>
    <td><?=htmlspecialchars($r['case_code'])?></td>
    <td><?=htmlspecialchars($r['title'])?></td>
    <td><?=htmlspecialchars($r['username'])?></td>
    <td><?=htmlspecialchars($r['uploaded_at'])?></td>
    <td><a href="download.php?id=<?=$r['id']?>">Download</a></td>
  </tr>
  <?php endforeach; ?>
  </table>
<?php endif; ?>
<p><a href="dashboard.php">Back</a></p>
</body></html>
