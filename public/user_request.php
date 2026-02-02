<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? "")!="user"){
  header("Location:login.php");
  exit;
}

/* CSRF TOKEN */
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = "";
$success = "";

/* Preserve values */
$title  = "";
$author = "";
$genre  = "";
$year   = "";

if(isset($_POST['request'])){

  /* CSRF CHECK */
  if(
    !isset($_POST['csrf_token']) ||
    $_POST['csrf_token'] !== $_SESSION['csrf_token']
  ){
    $error = "Invalid request. Please refresh and try again.";
  } else {

    $title  = trim($_POST['title'] ?? "");
    $author = trim($_POST['author'] ?? "");
    $genre  = trim($_POST['genre'] ?? "");
    $year   = trim($_POST['year'] ?? "");

    if($title===""){
      $error = "Book title is required.";
    } elseif($author===""){
      $error = "Author name is required.";
    } elseif($genre===""){
      $error = "Genre is required.";
    } elseif($year===""){
      $error = "Published year is required.";
    } elseif(!ctype_digit($year)){
      $error = "Published year must be a valid number.";
      $year = "";
    } else {

      $year_i = (int)$year;

      $stmt = $conn->prepare("
        INSERT INTO book_requests
        (user_id, title, author, genre, year)
        VALUES (?, ?, ?, ?, ?)
      ");

      if(!$stmt){
        $error = "Database error. Please try again.";
      } else {
        $uid = (int)$_SESSION['user']['id'];
        $stmt->bind_param("isssi", $uid, $title, $author, $genre, $year_i);
        $stmt->execute();
        $stmt->close();

        /* SUCCESS */
        $success = "Book request submitted successfully.";

        /* Clear form only on success */
        $title = "";
        $author = "";
        $genre = "";
        $year = "";
      }
    }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Request New Book</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">
  <div class="logo">Samvid's Library</div>
  <div class="menu">
    <a href="user_dashboard.php">Books</a>
    <a href="user_request.php">Request Book</a>
    <a href="search.php">Search</a>
    <a href="logout.php">Logout</a>
    <span class="logged-user">Logged in: <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
  </div>
</div>

<div class="container">
  <h2>Request a New Book</h2>

  <div class="form-box">

    <?php if($error!=""): ?>
      <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <?php if($success!=""): ?>
      <p class="success"><?= $success ?></p>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

      <input name="title"
             placeholder="Book Title"
             value="<?= htmlspecialchars($title) ?>"
             required>

      <input name="author"
             placeholder="Author"
             value="<?= htmlspecialchars($author) ?>"
             required>

      <input name="genre"
             placeholder="Genre / Category"
             value="<?= htmlspecialchars($genre) ?>"
             required>

      <input name="year"
             placeholder="Published Year"
             value="<?= htmlspecialchars($year) ?>"
             required>

      <button name="request">Submit Request</button>
    </form>

    <a href="user_dashboard.php" class="link-btn">← Back to Books</a>
  </div>
</div>

</body>
</html>