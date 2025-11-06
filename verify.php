<?php
require 'config.php';
require_login();
$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: list_cases.php'); exit; }

$stmt = $mysqli->prepare("SELECT filename, stored_filename, sha256_hash FROM evidence WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
$stmt->bind_result($orig, $stored, $sha_stored);
if (!$stmt->fetch()) { die("Not found."); }
$stmt->close();

$path = __DIR__ . '/uploads/' . $stored;
if (!file_exists($path)) $msg = "Missing file on server.";
else {
    $sha_current = hash_file('sha256', $path);
    if ($sha_current === $sha_stored) $msg = "OK — hash matches (integrity preserved).";
    else $msg = "Mismatch! Stored: {$sha_stored} - Current: {$sha_current}";
    log_action($mysqli, $_SESSION['user_id'], 'verify_evidence', "Verified evidence $orig: " . ($sha_current === $sha_stored ? 'OK' : 'MISMATCH'));
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Verify</title><link rel="stylesheet" href="assets/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<h2>Verify Evidence: <?=htmlspecialchars($orig)?></h2>
<p><?=htmlspecialchars($msg)?></p>
<p><a href="view_case.php?id=<?=intval($_GET['case_id'] ?? 0)?:'list_cases.php'?>">Back</a></p>
</body></html>
