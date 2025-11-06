<?php
require 'config.php';
require_login();
$case_id = intval($_GET['id'] ?? 0);
if (!$case_id) { header('Location: list_cases.php'); exit; }

// load case info
$stmt = $mysqli->prepare("SELECT c.case_code, c.title, c.description, u.username FROM cases c JOIN users u ON c.created_by = u.id WHERE c.id = ?");
$stmt->bind_param("i", $case_id);
$stmt->execute();
$stmt->bind_result($case_code, $title, $description, $creator);
if (!$stmt->fetch()) { header('Location: list_cases.php'); exit; }
$stmt->close();

// handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['evidence'])) {
    $file = $_FILES['evidence'];
    $notes = trim($_POST['notes'] ?? '');
    if ($file['error'] !== UPLOAD_ERR_OK) $up_error = "Upload error code: " . $file['error'];
    else {
        // basic checks
        $allowed = ['image/png','image/jpeg','image/jpg','application/pdf','text/plain','application/zip','application/x-download'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        // restrict size (e.g., 50MB)
        if ($file['size'] > 50*1024*1024) $up_error = "File too large (max 50MB).";
        elseif (!in_array($mime, $allowed)) $up_error = "MIME type not allowed: $mime";
        else {
            // create unique stored filename
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $stored = bin2hex(random_bytes(12)) . '.' . $ext;
            $dest = __DIR__ . '/uploads/' . $stored;
            if (!move_uploaded_file($file['tmp_name'], $dest)) $up_error = "Move failed.";
            else {
                $sha = hash_file('sha256', $dest);
                $stmt2 = $mysqli->prepare("INSERT INTO evidence (case_id, filename, stored_filename, uploader_id, sha256_hash, file_size, mime_type, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $uid = $_SESSION['user_id'];
                $filesize = filesize($dest);
                $stmt2->bind_param("issisiss", $case_id, $file['name'], $stored, $uid, $sha, $filesize, $mime, $notes);
                if ($stmt2->execute()) {
                    log_action($mysqli, $uid, 'upload_evidence', "Uploaded evidence {$file['name']} for case {$case_code}");
                    header("Location: view_case.php?id={$case_id}&uploaded=1");
                    exit;
                } else $up_error = "DB insert failed.";
                $stmt2->close();
            }
        }
    }
}

// fetch evidence list
$stmt3 = $mysqli->prepare("SELECT e.id, e.filename, e.stored_filename, e.uploader_id, u.username, e.uploaded_at, e.sha256_hash, e.file_size FROM evidence e JOIN users u ON e.uploader_id = u.id WHERE case_id = ? ORDER BY uploaded_at DESC");
$stmt3->bind_param("i", $case_id);
$stmt3->execute();
$res = $stmt3->get_result();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Case <?=$case_code?></title><link rel="stylesheet" href="assets/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<h2>Case <?=$case_code?> - <?=htmlspecialchars($title)?></h2>
<p><?=nl2br(htmlspecialchars($description))?></p>
<?php if(!empty($up_error)) echo "<p style='color:red;'>$up_error</p>"; 
if(isset($_GET['uploaded'])) echo "<p style='color:green;'>Uploaded.</p>";
?>
<h3>Upload Evidence</h3>
<form method="post" enctype="multipart/form-data">
  File: <input type="file" name="evidence" required><br>
  Notes: <input name="notes"><br>
  <button type="submit">Upload</button>
</form>

<h3>Evidence List</h3>
<table border="1" cellpadding="6">
<tr><th>Filename</th><th>Uploader</th><th>Uploaded At</th><th>Size (bytes)</th><th>SHA256</th><th>Actions</th></tr>
<?php while($r = $res->fetch_assoc()): ?>
<tr>
  <td><?=htmlspecialchars($r['filename'])?></td>
  <td><?=htmlspecialchars($r['username'])?></td>
  <td><?=htmlspecialchars($r['uploaded_at'])?></td>
  <td><?=number_format($r['file_size'])?></td>
  <td><code><?=htmlspecialchars($r['sha256_hash'])?></code></td>
  <td>
    <a href="download.php?id=<?=$r['id']?>">Download</a> |
    <a href="verify.php?id=<?=$r['id']?>">Verify</a>
  </td>
</tr>
<?php endwhile; ?>
</table>

<p><a href="list_cases.php">Back to cases</a></p>
</body></html>
<?php $stmt3->close(); ?>
