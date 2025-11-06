<?php
require 'config.php';
$user_id = $_SESSION['user_id'] ?? null;
if ($user_id) log_action($mysqli, $user_id, 'logout', 'User logged out');
session_unset();
session_destroy();
header('Location: login.php');
exit;
