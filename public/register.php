<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? "") !== "admin"){
  header("Location:login.php");
  exit;
}

/* CSRF TOKEN */
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$msg = "";
$msg_type = ""; // error | success

$name = "";
$email = "";

if(isset($_POST['register'])){

  /* CSRF CHECK */
  if(
    !isset($_POST['csrf_token']) ||
    $_POST['csrf_token'] !== $_SESSION['csrf_token']
  ){
    $msg = "Invalid request. Please refresh and try again.";
    $msg_type = "error";
  } else {

    $name = trim($_POST['name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $password = trim($_POST['password'] ?? "");

    /* VALIDATION */
    if($name === "" || $email === "" || $password === ""){
      $msg = "All fields are required.";
      $msg_type = "error";
    } elseif(strlen($password) < 6){
      $msg = "Password must be at least 6 characters long.";
      $msg_type = "error";
    } else {

      $hash = password_hash($password, PASSWORD_DEFAULT);

      $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password, role)
         VALUES (?, ?, ?, 'user')"
      );

      if(!$stmt){
        $msg = "Database error. Please try again.";
        $msg_type = "error";
      } else {

        $stmt->bind_param("sss", $name, $email, $hash);

        try {
          $stmt->execute();

          $msg = "Account created successfully.";
          $msg_type = "success";

          // Clear form after success
          $name = "";
          $email = "";

        } catch (mysqli_sql_exception $e) {

          // Duplicate email error code
          if ($e->getCode() === 1062) {
            $msg = "Email already exists. Please use another email.";
            $msg_type = "error";
            $email = ""; // clear only email field
          } else {
            $msg = "Registration failed. Please try again.";
            $msg_type = "error";
          }
        }

        $stmt->close();
      }
    }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Create Account</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="register-page">

<div class="navbar">
  <div class="logo">Samvid's Library</div>
  <div class="menu">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="logout.php">Logout</a>
  </div>
</div>

<div class="container">
  <h2>Create New Account</h2>

  <div class="form-box">

    <?php if($msg!=""): ?>
      <p class="<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

      <input
        name="name"
        placeholder="Full Name"
        value="<?= htmlspecialchars($name) ?>"
        required
      >

      <input
        type="email"
        name="email"
        placeholder="Email"
        value="<?= htmlspecialchars($email) ?>"
        required
      >

      <input
        type="password"
        name="password"
        placeholder="Password (min 6 characters)"
        required
      >

      <button name="register">Create Account</button>
    </form>

    <a href="admin_dashboard.php" class="link-btn">← Back to Dashboard</a>
  </div>
</div>

<script src="/assets/js/app.js"></script>
</body>
</html>