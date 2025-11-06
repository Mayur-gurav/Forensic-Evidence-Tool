<?php
require 'config.php';
require_login();
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>
<!doctype html><html><head><meta charset="utf-8"><title>Dashboard</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">
</head><body>
<h2>Welcome, <?=htmlspecialchars($username)?> (<?=htmlspecialchars($role)?>)</h2>
<ul>
  <li><a href="create_case.php">Create Case</a></li>
  <li><a href="list_cases.php">List Cases</a></li>
  <li><a href="search.php">Search Evidence</a></li>
  <li><a href="logs.php">View Audit Logs</a></li>
  <li><a href="logout.php">Logout</a></li>
</ul>
</body></html>
