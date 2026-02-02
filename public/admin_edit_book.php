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

if(!isset($_GET['id'])){
  header("Location:admin_dashboard.php");
  exit;
}

$id = (int)$_GET['id'];
$msg = "";

/* Fetch existing book */
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$book = $res->fetch_assoc();
$stmt->close();

if(!$book){
  header("Location:admin_dashboard.php");
  exit;
}

/* Preserve values */
$title     = $book['title'];
$author    = $book['author'];
$genre     = $book['genre'];
$year      = $book['year'];
$total     = $book['total_copies'];
$available = $book['available_copies'];

if(isset($_POST['update'])){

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

    if($title==="" || $author==="" || $genre==="" || $year==="" || $total==="" || $available===""){
      $msg = "All fields are required.";
    } elseif(!ctype_digit($year)){
      $msg = "Published year must be a valid number.";
      $year = "";
    } elseif(!ctype_digit($total) || (int)$total <= 0){
      $msg = "Total copies must be a positive number.";
      $total = "";
    } elseif(!ctype_digit($available) || (int)$available < 0){
      $msg = "Available copies must be a valid number.";
      $available = "";
    } elseif((int)$available > (int)$total){
      $msg = "Available copies cannot be greater than total copies.";
      $available = "";
    } else {

      $year_i      = (int)$year;
      $total_i     = (int)$total;
      $available_i = (int)$available;

      /* Duplicate check (exclude current) */
      $check = $conn->prepare("
        SELECT id FROM books
        WHERE title = ? AND author = ? AND genre = ? AND year = ? AND id != ?
        LIMIT 1
      ");
      $check->bind_param("sssii", $title, $author, $genre, $year_i, $id);
      $check->execute();
      $check->store_result();

      if($check->num_rows > 0){
        $msg = "Another book with the same details already exists.";
        $check->close();
      } else {
        $check->close();

        $stmt = $conn->prepare("
          UPDATE books
          SET title=?, author=?, genre=?, year=?, total_copies=?, available_copies=?
          WHERE id=?
        ");
        $stmt->bind_param("sssiiii", $title, $author, $genre, $year_i, $total_i, $available_i, $id);
        $stmt->execute();
        $stmt->close();

        header("Location:admin_dashboard.php");
        exit;
      }
    }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Book</title>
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
  <h2>Edit Book Details</h2>

  <div class="form-box">
    <?php if($msg!="") echo "<p class='error'>$msg</p>"; ?>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

      <label>Book Title</label>
      <input name="title" value="<?= htmlspecialchars($title) ?>" required>

      <label>Author</label>
      <input name="author" value="<?= htmlspecialchars($author) ?>" required>

      <label>Genre</label>
      <input name="genre" value="<?= htmlspecialchars($genre) ?>" required>

      <label>Published Year</label>
      <input name="year" value="<?= htmlspecialchars($year) ?>" required>

      <label>Total Copies</label>
      <input name="total" type="number" value="<?= htmlspecialchars($total) ?>" required>

      <label>Available Copies</label>
      <input name="available" type="number" value="<?= htmlspecialchars($available) ?>" required>

      <button name="update">Update Book</button>
    </form>

    <a href="admin_dashboard.php" class="link-btn">← Back to Dashboard</a>
  </div>
</div>

</body>
</html>