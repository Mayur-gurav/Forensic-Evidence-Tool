<?php
require 'config.php';
require_login();
$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: list_cases.php'); exit; }

$stmt = $mysqli->prepare("SELECT filename, stored_filename, sha256_hash FROM evidence WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
$stmt->bind_result($orig, $stored, $sha);
if (!$stmt->fetch()) { die("Not found."); }
$stmt->close();

$path = __DIR__ . '/uploads/' . $stored;
if (!file_exists($path)) die("File missing on server.");
// log download
log_action($mysqli, $_SESSION['user_id'], 'download_evidence', "Downloaded evidence $orig (id:$id)");

// stream file
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="'.basename($orig).'"');
header('Content-Length: ' . filesize($path));
readfile($path);
exit;
