<?php

require 'config.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $case_code = trim($_POST['case_code'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if ($case_code === '' || $title === '') $error = "Case code and title required.";
    else {
        $stmt = $mysqli->prepare("INSERT INTO cases (case_code, title, description, created_by) VALUES (?, ?, ?, ?)");
        $uid = $_SESSION['user_id'];
        $stmt->bind_param("sssi", $case_code, $title, $desc, $uid);
        if ($stmt->execute()) {
            log_action($mysqli, $uid, 'create_case', "Created case $case_code");
            header("Location: list_cases.php");
            exit;
        } else $error = "DB error or case code exists.";
        $stmt->close();
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Create Case</title><link rel="stylesheet" href="assets/style.css"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head><body>
<h2>Create Case</h2>
<?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post">
 Case Code: <input name="case_code" required><br>
 Title: <input name="title" required><br>
 Description: <br><textarea name="description"></textarea><br>
 <button type="submit">Create</button>
</form>
<p><a href="dashboard.php">Back</a></p>
</body></html>
