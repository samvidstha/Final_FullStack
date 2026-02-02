<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? "")!="admin"){
  header("Location:login.php");
  exit;
}

/* CSRF TOKEN */
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$msg = "";

/* Preserve values */
$title = "";
$author = "";
$genre = "";
$year = "";
$total = "";
$available = "";

if(isset($_POST['add'])){

  /* CSRF CHECK */
  if(
    !isset($_POST['csrf_token']) ||
    $_POST['csrf_token'] !== $_SESSION['csrf_token']
  ){
    $msg = "Invalid request. Please refresh and try again.";
  } else {

    $title     = trim($_POST['title'] ?? "");
    $author    = trim($_POST['author'] ?? "");
    $genre     = trim($_POST['genre'] ?? "");
    $year      = trim($_POST['year'] ?? "");
    $total     = trim($_POST['total'] ?? "");
    $available = trim($_POST['available'] ?? "");

    if($title===""){
      $msg = "Book title is required.";
    } elseif($author===""){
      $msg = "Author name is required.";
    } elseif($genre===""){
      $msg = "Genre is required.";
    } elseif($year===""){
      $msg = "Published year is required.";
    } elseif(!ctype_digit($year)){
      $msg = "Published year must be a valid number.";
      $year = "";
    } elseif($total===""){
      $msg = "Total copies is required.";
    } elseif(!ctype_digit($total) || (int)$total <= 0){
      $msg = "Total copies must be a positive number.";
      $total = "";
    } elseif($available===""){
      $msg = "Available copies is required.";
    } elseif(!ctype_digit($available) || (int)$available < 0){
      $msg = "Available copies must be a valid number.";
      $available = "";
    } elseif((int)$available > (int)$total){
      $msg = "Available copies cannot be greater than total copies.";
      $available = "";
    } else {

      $year_i = (int)$year;
      $total_i = (int)$total;
      $available_i = (int)$available;

      $check = $conn->prepare("
        SELECT id FROM books
        WHERE title = ? AND author = ? AND genre = ? AND year = ?
        LIMIT 1
      ");
      $check->bind_param("sssi", $title, $author, $genre, $year_i);
      $check->execute();
      $check->store_result();

      if($check->num_rows > 0){
        $msg = "This book already exists in the library.";
        $check->close();
      } else {
        $check->close();

        $stmt = $conn->prepare("
          INSERT INTO books
          (title, author, genre, year, total_copies, available_copies)
          VALUES (?, ?, ?, ?, ?, ?)
        ");

        if(!$stmt){
          $msg = "Database error. Please try again.";
        } else {
          $stmt->bind_param("sssiii", $title, $author, $genre, $year_i, $total_i, $available_i);
          $stmt->execute();
          $stmt->close();

          header("Location:admin_dashboard.php");
          exit;
        }
      }
    }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Book</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">
  <div class="logo">Samvid's Library</div>
  <div class="menu">
    <a href="admin_dashboard.php">Books</a>
    <a href="add_book.php">Add Book</a>
    <a href="admin_requests.php">Requests</a>
    <a href="search.php">Search</a>
    <a href="logout.php">Logout</a>
    <span class="logged-user">Logged in: Admin</span>
  </div>
</div>

<div class="container">
  <h2>Add New Book</h2>

  <div class="form-box">
    <?php if($msg!="") echo "<p class='error'>$msg</p>"; ?>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

      <input name="title" placeholder="Book Title" value="<?= htmlspecialchars($title) ?>" required>
      <input name="author" placeholder="Author" value="<?= htmlspecialchars($author) ?>" required>
      <input name="genre" placeholder="Genre / Category" value="<?= htmlspecialchars($genre) ?>" required>
      <input name="year" placeholder="Published Year" value="<?= htmlspecialchars($year) ?>" required>
      <input name="total" type="number" placeholder="Total Copies" value="<?= htmlspecialchars($total) ?>" required>
      <input name="available" type="number" placeholder="Available Copies" value="<?= htmlspecialchars($available) ?>" required>

      <button name="add">Add Book</button>
    </form>

    <a href="admin_dashboard.php" class="link-btn">← Back to Dashboard</a>
  </div>
</div>

</body>
</html>