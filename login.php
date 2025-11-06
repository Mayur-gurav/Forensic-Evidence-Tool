<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $mysqli->prepare("SELECT id, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($id, $hash, $role);
    if ($stmt->fetch() && password_verify($password, $hash)) {
  $_SESSION['user_id'] = $id;
  $_SESSION['username'] = $username;
  $_SESSION['role'] = $role;

  // ✅ Close statement before next query
  $stmt->close();

  // Now safe to log the action
  log_action($mysqli, $id, 'login', 'User logged in');

  header("Location: dashboard.php");
  exit;
} else {
  $error = "Invalid username or password";
}
$stmt->close();

}
$registered = isset($_GET['registered']);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="assets/style.css"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head><body>
<h2>Login</h2>
<?php if(!empty($error)) echo "<p style='color:red;'>$error</p>";
if($registered) echo "<p style='color:green;'>Registered. Please login.</p>";
?>
<form method="post">
  Username: <input name="username" required><br>
  Password: <input name="password" type="password" required><br>
  <button type="submit">Login</button>
</form>
</body></html>
