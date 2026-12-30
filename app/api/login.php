<?php

require_once(__DIR__ . "/../resources/env.php");

session_set_cookie_params([
  'lifetime' => 0,
  'path'     => '/',
  'secure'   => $env['environment'] !== 'dev',
  'httponly' => true,
  'samesite' => 'Lax'
]);

session_start();
if(isset($_SESSION['active']) && $_SESSION['active'] == true) {
  header('Location: /go/dashboard.php');
  exit;
}

require_once __DIR__ . '/../resources/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: /go/login.php');
  exit;
}
csrf_verify();

require_once(__DIR__ . "/../resources/db.php");

function authenticate_user($row) {
  if (password_verify($_POST['password'], $row[0]['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['active'] = true;
    $_SESSION['user'] = $row[0]['username'];
    $_SESSION['first_name'] = $row[0]['first_name'];
    $_SESSION['last_name'] = $row[0]['last_name'];
    $_SESSION['is_admin'] = $row[0]['is_admin'];
    header('Location: /go/dashboard.php?status=login_success');
    exit;
  } else {
    header('Location: /go/login.php?status=incorrect_login');
    exit;
  }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $stmt_string = "SELECT id, username, password_hash, first_name, last_name, email, is_admin FROM users WHERE username = ? LIMIT 1;";
  $stmt = $mysqli->prepare($stmt_string);
  $stmt->bind_param("s", $_POST['username']);
  $stmt->execute();
  $result = $stmt->get_result();
  $row = $result->fetch_all(MYSQLI_ASSOC);
  $stmt->close();
  $mysqli->close();
  authenticate_user($row);
} else {
  header("Location: /go/login.php?status=login_error");
  exit;
}

?>