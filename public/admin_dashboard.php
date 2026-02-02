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

/* ===== TOTAL BOOK COUNT ===== */
$countRes = $conn->query("SELECT COUNT(*) AS total FROM books");
$countRow = $countRes->fetch_assoc();
$totalBooks = (int)$countRow['total'];

/* ===== PAGINATION ===== */
$limit = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1);
$offset = ($page - 1) * $limit;

$msg = "";

/* ===== DELETE BOOK ===== */
if(isset($_GET['delete'])){
  $id = (int)$_GET['delete'];
  $token = $_GET['csrf_token'] ?? "";

  if($token !== $_SESSION['csrf_token']){
    $msg = "Invalid request token.";
  } else {
    $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location:admin_dashboard.php?page=".$page);
    exit;
  }
}

/* ===== COUNT FOR PAGINATION ===== */
$totalPages = (int)ceil($totalBooks / $limit);

/* ===== FETCH BOOKS ===== */
$stmt = $conn->prepare("
  SELECT * FROM books
  ORDER BY id DESC
  LIMIT ? OFFSET ?
");
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$res = $stmt->get_result();

$t = urlencode($_SESSION['csrf_token']);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- ADMIN NAVBAR -->
<div class="navbar">
  <div class="logo">Samvid's Library</div>
  <div class="menu">
    <a href="admin_dashboard.php">Books</a>
    <a href="add_book.php">Add Book</a>
    <a href="admin_requests.php">Requests</a>
    <a href="register.php">Create Account</a>
    <a href="search.php">Search</a>
    <a href="logout.php">Logout</a>
    <span class="logged-user">Logged in: Admin</span>
  </div>
</div>

<div class="container">
  <h2>Available Books</h2>

  <!-- TOTAL BOOK COUNT CARD -->
  <div class="stats-card">
    <div class="stats-label">Total Books Available</div>
    <div class="stats-number"><?= $totalBooks ?></div>
  </div>

  <?php if($msg!=""): ?>
    <p class="error"><?= htmlspecialchars($msg) ?></p>
  <?php endif; ?>

  <div class="card">
    <table>
      <tr>
        <th>Title</th>
        <th>Author</th>
        <th>Genre</th>
        <th>Year</th>
        <th>Total</th>
        <th>Available</th>
        <th>Actions</th>
      </tr>

      <?php while($b = $res->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($b['title']) ?></td>
          <td><?= htmlspecialchars($b['author']) ?></td>
          <td><?= htmlspecialchars($b['genre']) ?></td>
          <td style="text-align:center;"><?= (int)$b['year'] ?></td>
          <td style="text-align:center;"><?= (int)$b['total_copies'] ?></td>
          <td style="text-align:center;"><?= (int)$b['available_copies'] ?></td>
          <td>
            <a href="admin_edit_book.php?id=<?= (int)$b['id'] ?>" class="link-btn">Edit</a>
            <a href="admin_dashboard.php?delete=<?= (int)$b['id'] ?>&page=<?= $page ?>&csrf_token=<?= $t ?>"
               class="link-btn"
               onclick="return confirm('Delete this book?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>

    <div class="pagination" style="margin-top:18px;">
      <?php if($page > 1): ?>
        <a href="?page=<?= $page-1 ?>" class="link-btn">Previous</a>
      <?php endif; ?>

      <?php for($i=1; $i<=$totalPages; $i++): ?>
        <a href="?page=<?= $i ?>" class="link-btn"><?= $i ?></a>
      <?php endfor; ?>

      <?php if($page < $totalPages): ?>
        <a href="?page=<?= $page+1 ?>" class="link-btn">Next</a>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>

<?php $stmt->close(); ?>