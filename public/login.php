<?php
session_start();
include "../config/db.php";

/* CSRF TOKEN */
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = "";

if(isset($_POST['login'])){

  if(
    !isset($_POST['csrf_token']) ||
    $_POST['csrf_token'] !== $_SESSION['csrf_token']
  ){
    $error = "Invalid request. Please refresh and try again.";
  } else {

    $email = trim($_POST['email'] ?? "");
    $pass  = trim($_POST['password'] ?? "");

    if($email === "" || $pass === ""){
      $error = "All fields are required.";
    } else {

      $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
      $stmt->bind_param("s", $email);
      $stmt->execute();
      $res = $stmt->get_result();
      $user = $res ? $res->fetch_assoc() : null;
      $stmt->close();

      if($user && password_verify($pass, $user['password'])){
        $_SESSION['user'] = $user;

        if($user['role'] === "admin"){
          header("Location:admin_dashboard.php");
        } else {
          header("Location:user_dashboard.php");
        }
        exit;
      } else {
        $error = "Invalid email or password.";
      }
    }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">

<!-- PUBLIC NAVBAR -->
<div class="navbar">
  <div class="logo">Samvid's Library</div>
  <div class="menu">
    <a href="index.php">Home</a>
    <a href="index.php#about">About</a>
    <a href="index.php#contact">Contact</a>
  </div>
</div>

<div class="container">
  <h2>Login</h2>

  <div class="form-box">

    <?php if($error!=""): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>

      <button name="login">Login</button>
    </form>

    <a href="index.php" class="btn-ghost">← Back to Home</a>
  </div>
</div>

</body>
</html>