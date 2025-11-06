<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = in_array($_POST['role'] ?? 'investigator', ['investigator','admin']) ? $_POST['role'] : 'investigator';

    if ($username === '' || $password === '') {
        $error = "Provide username and password.";
    } else {
        // check exists
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) { $error = "Username exists."; }
        else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt2 = $mysqli->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt2->bind_param("sss", $username, $hash, $role);
            if ($stmt2->execute()) {
                header("Location: login.php?registered=1");
                exit;
            } else $error = "DB error.";
            $stmt2->close();
        }
        $stmt->close();
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Register</title><link rel="stylesheet" href="assets/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<h2>Register</h2>
<?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post">
  Username: <input name="username" required><br>
  Password: <input name="password" type="password" required><br>
  Role:
  <select name="role">
    <option value="investigator">Investigator</option>
    <option value="admin">Admin</option>
  </select><br>
  <button type="submit">Register</button>
</form>
<p><a href="login.php">Login</a></p>
</body></html>
